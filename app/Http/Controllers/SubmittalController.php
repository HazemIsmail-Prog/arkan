<?php

namespace App\Http\Controllers;

use App\Services\AttachmentService;
use App\Services\TemplatePdfRenderer;
use App\Support\SubmittalPermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * CRUD, PDF generation and access control for every registered submittal type.
 *
 * The concrete route selects the type; all behaviour is driven by
 * config('submittals') and the type's template config.
 */
class SubmittalController extends Controller
{
    public function index(Request $request)
    {
        $definitions = config('submittals');

        if (! $request->wantsJson() && collect(array_keys($definitions))->contains(
            fn (string $type) => $request->routeIs($type . '.index')
        )) {
            return redirect()->route('submittals.index');
        }

        if ($request->wantsJson()) {
            $definition = $this->definition(
                $request,
                $definitions,
                $request->routeIs('submittals.index')
                    ? (is_string($request->query('type')) ? $request->query('type') : 'tr')
                    : null
            );

            abort_unless($this->canView($request), 403);

            $filters = $request->filters ?? [];
            $numberField = $definition['number_field'];

            $records = $definition['model']::query()
                ->when($filters[$numberField] ?? null, function ($query, $value) use ($numberField) {
                    $query->where($numberField, 'like', '%' . $value . '%');
                })
                ->when($filters['revision'] ?? null, function ($query, $value) {
                    $query->where('revision', 'like', '%' . $value . '%');
                })
                ->when($filters['date'] ?? null, function ($query, $value) {
                    $query->where('date', $value);
                })
                ->with($this->eagerLoadForResponse($definition))
                ->orderBy($filters['sort'] ?? 'id', $filters['sort_direction'] ?? 'desc')
                ->paginate($request->per_page ?? 100);

            $this->applyRevisionFlags($records->getCollection(), $definition);

            return $records;
        }

        abort_unless($this->canView($request), 403);

        $viewData = [];

        foreach ($definitions as $key => $def) {
            $viewData['next' . Str::studly($key) . 'Number'] = $def['model']::nextNumber();
        }

        return view('pages.tr', $viewData);
    }

    public function show(Request $request)
    {
        $definition = $this->definition($request);

        abort_unless($this->canView($request), 403);

        $record = $definition['model']::query()
            ->with($this->eagerLoadForResponse($definition))
            ->findOrFail($request->route('record'));

        return response()->json($record);
    }

    public function store(Request $request)
    {
        $type = $this->submittalType($request);
        $definition = $this->definition($request);

        abort_unless($request->user()->hasPermissionTo(SubmittalPermission::ENTRY), 403);

        $validated = $request->validate($this->rules($definition));
        $validated = $this->applyApprovalPolicy($request, $definition, $validated);
        $this->assertValidRevisionSource($request, $definition, $validated);
        $attributes = $definition['has_items'] ? Arr::except($validated, 'items') : $validated;
        $attributes['created_by'] = $request->user()->id;

        DB::beginTransaction();
        try {
            /** @var Model $record */
            $record = $definition['model']::create($attributes);

            if ($definition['has_items']) {
                $this->syncItems($record, $validated['items'] ?? []);
            }

            $this->generatePdf($type, $definition, $record);
            DB::commit();

            return response()->json(
                $record->load($this->eagerLoadForResponse($definition)),
                JsonResponse::HTTP_CREATED
            );
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(Request $request)
    {
        $definition = $this->definition($request);

        abort_unless($request->user()->hasPermissionTo(SubmittalPermission::ENTRY), 403);

        return $this->performUpdate($request, $definition, $this->rules($definition), false);
    }

    /**
     * Approver-only endpoint used by the separate "Take Action" form.
     */
    public function action(Request $request)
    {
        $definition = $this->definition($request);

        abort_unless($request->user()->hasPermissionTo(SubmittalPermission::ACTION), 403);

        return $this->performUpdate($request, $definition, $this->actionRules($definition), true);
    }

    /**
     * Shared write path for the data-entry and action forms.
     */
    private function performUpdate(Request $request, array $definition, array $rules, bool $actionOnly): JsonResponse
    {
        $type = $this->submittalType($request);
        $record = $definition['model']::query()->findOrFail($request->route('record'));

        if ($record->actioned_at) {
            abort(422, $actionOnly
                ? 'Actioned submittals cannot be actioned again.'
                : 'Actioned submittals cannot be edited.');
        }

        $validated = $request->validate($rules);

        if (! $actionOnly) {
            $validated = $this->applyApprovalPolicy($request, $definition, $validated, $record);
        }

        $attributes = $definition['has_items'] ? Arr::except($validated, 'items') : $validated;

        if ($this->wasActioned($request, $definition, $validated, $record)) {
            $attributes['actioned_by'] = $request->user()->id;
            $attributes['actioned_at'] = now();
        }

        DB::beginTransaction();
        try {
            $record->update($attributes);

            if ($actionOnly) {
                if (! empty($definition['action_item_enum_config'] ?? [])) {
                    $this->syncActionItems($record, $validated['items'] ?? [], $definition);
                }
            } elseif ($definition['has_items']) {
                $this->syncItems($record, $validated['items'] ?? []);
            }

            $this->generatePdf($type, $definition, $record);
            DB::commit();

            return response()->json($record->load($this->eagerLoadForResponse($definition)));
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            DB::rollBack();

            throw $e;
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(Request $request)
    {
        $definition = $this->definition($request);

        abort_unless($request->user()->hasPermissionTo(SubmittalPermission::DELETE), 403);

        $record = $definition['model']::query()->findOrFail($request->route('record'));

        DB::beginTransaction();
        try {
            foreach ($record->attachments()->get() as $attachment) {
                AttachmentService::deleteFromDisk($attachment->path);
                $attachment->delete();
            }
            $record->delete();
            DB::commit();

            return response()->json(null, JsonResponse::HTTP_NO_CONTENT);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json(['error' => $e->getMessage()], JsonResponse::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * The attachments list is rendered from the record JSON, so every API
     * response must include it. The trait's relation also hides confidential
     * attachments from users without that permission.
     */
    private function eagerLoadForResponse(array $definition): array
    {
        return array_values(array_unique(array_merge(
            $definition['eager_load'] ?? [],
            ['attachments', 'creator', 'actioner']
        )));
    }

    /**
     * Validation rules from the registry, with enum values derived from the
     * same template configs that define the PDF checkboxes/options.
     */
    /**
     * Revision creates send the source record so a superseded revision cannot
     * be used to create another one.
     */
    private function assertValidRevisionSource(Request $request, array $definition, array $validated): void
    {
        if (! $request->filled('revision_source_id')) {
            return;
        }

        $numberField = $definition['number_field'];
        $source = $definition['model']::query()->findOrFail($request->input('revision_source_id'));

        $expectedRevision = str_pad((string) ((int) $source->revision + 1), 2, '0', STR_PAD_LEFT);

        abort_unless(
            $source->can_revise
                && ($validated[$numberField] ?? null) === $source->{$numberField}
                && ($validated['revision'] ?? null) === $expectedRevision,
            422,
            'Only the latest revision can be revised.'
        );
    }

    /**
     * Only the latest revision of a document number may be revised again.
     */
    private function applyRevisionFlags(Collection $records, array $definition): void
    {
        $numberField = $definition['number_field'];

        $numbers = $records->pluck($numberField)
            ->filter(fn ($number) => ! is_null($number) && $number !== '')
            ->unique()
            ->values()
            ->all();

        $latestRevisions = $numbers
            ? $definition['model']::query()
                ->whereIn($numberField, $numbers)
                ->selectRaw("{$numberField}, MAX(revision) as latest_revision")
                ->groupBy($numberField)
                ->pluck('latest_revision', $numberField)
            : collect();

        $records->each(function ($record) use ($numberField, $latestRevisions) {
            $latest = $latestRevisions[$record->{$numberField}] ?? $record->revision;

            $record->setAttribute('can_revise', (int) $record->revision >= (int) $latest);
        });
    }

    private function rules(array $definition): array
    {
        $rules = $definition['rules'];

        foreach ($definition['enum_config'] ?? [] as $field => $configPath) {
            $rules[$field] = 'nullable|in:' . implode(',', array_keys(config($configPath, [])));
        }

        foreach ($definition['array_enum_config'] ?? [] as $field => $configPath) {
            $rules[$field] = 'nullable|array';
            $rules[$field . '.*'] = 'nullable|in:' . implode(',', array_keys(config($configPath, [])));
        }

        foreach ($definition['item_enum_config'] ?? [] as $field => $configPath) {
            $rules['items.*.' . $field] = 'nullable|in:' . implode(',', array_keys(config($configPath, [])));
        }

        return $rules;
    }

    /**
     * Only the fields owned by the "Take Action" form are validated on the
     * action endpoint; data-entry fields are left untouched.
     */
    private function actionRules(array $definition): array
    {
        $fields = $definition['action_fields'] ?? [];
        $rules = array_intersect_key($this->rules($definition), array_flip($fields));

        $itemFields = $definition['action_item_enum_config'] ?? [];

        if ($itemFields) {
            $rules['items'] = 'nullable|array|max:7';
            $rules['items.*.id'] = 'present|integer';

            foreach ($itemFields as $field => $configPath) {
                $rules['items.*.' . $field] = 'nullable|in:' . implode(',', array_keys(config($configPath, [])));
            }
        }

        return $rules;
    }

    /**
     * Non-approvers may never set (or change) the approval field.
     */
    private function applyApprovalPolicy(Request $request, array $definition, array $validated, ?Model $existing = null): array
    {
        $field = $definition['approval_field'] ?? null;

        if (! $field || $request->user()->hasPermissionTo(SubmittalPermission::ACTION)) {
            return $validated;
        }

        if ($existing) {
            $validated[$field] = $existing->{$field};
        } else {
            unset($validated[$field]);
        }

        return $validated;
    }

    /**
     * An approver "actions" a document by changing its approval decision
     * (IR/RFSSA/RFSA) or its approval comments (TR/MIR). Unchanged values and
     * non-approvers never update the actioned-by/actioned-at pair.
     */
    private function wasActioned(Request $request, array $definition, array $validated, Model $record): bool
    {
        if (! $request->user()->hasPermissionTo(SubmittalPermission::ACTION)) {
            return false;
        }

        $field = $definition['action_field'] ?? null;

        if ($field
            && array_key_exists($field, $validated)
            && (string) $validated[$field] !== (string) ($record->{$field} ?? '')) {
            return true;
        }

        return $this->itemActionsChanged($definition, $record, $validated);
    }

    /**
     * Row-level actions (currently TR only) are part of taking an action too.
     */
    private function itemActionsChanged(array $definition, Model $record, array $validated): bool
    {
        $fields = array_keys($definition['action_item_enum_config'] ?? []);
        $items = $validated['items'] ?? [];

        if (! $fields || ! $items) {
            return false;
        }

        $existing = $record->items()->get()->keyBy('id');

        foreach ($items as $item) {
            $current = $existing->get($item['id'] ?? null);

            if (! $current) {
                continue;
            }

            foreach ($fields as $field) {
                if (array_key_exists($field, $item)
                    && (string) ($item[$field] ?? '') !== (string) ($current->{$field} ?? '')) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Update only approver-owned columns on saved rows; data-entry fields stay
     * exactly as submitted by the contractor.
     */
    private function syncActionItems(Model $record, array $items, array $definition): void
    {
        if (! $items) {
            return;
        }

        $fields = array_keys($definition['action_item_enum_config'] ?? []);
        $ids = collect($items)->pluck('id')->all();
        $allowed = $record->items()->whereIn('id', $ids)->pluck('id')->all();

        abort_unless(count($allowed) === count(array_unique($ids)), 422, 'Invalid item.');

        foreach ($items as $item) {
            $values = [];

            foreach ($fields as $field) {
                if (array_key_exists($field, $item)) {
                    $values[$field] = $item[$field];
                }
            }

            if ($values) {
                $record->items()->where('id', $item['id'])->update($values);
            }
        }
    }

    private function syncItems(Model $record, array $items): void
    {
        $existing = $record->items()->orderBy('sort_order')->get();
        $actionsById = $existing->pluck('action', 'id')->all();
        $actionsByIndex = $existing->pluck('action')->values()->all();

        $record->items()->delete();

        foreach (array_values($items) as $index => $item) {
            $attributes = array_merge(Arr::except($item, 'id'), ['sort_order' => $index + 1]);
            $id = $item['id'] ?? null;

            // Approver actions survive subsequent data-entry edits.
            if ($id && array_key_exists($id, $actionsById)) {
                $attributes['action'] = $actionsById[$id];
            } elseif (! $id && array_key_exists($index, $actionsByIndex)) {
                $attributes['action'] = $actionsByIndex[$index];
            }

            $record->items()->create($attributes);
        }
    }

    private function generatePdf(string $type, array $definition, Model $record): void
    {
        $renderer = app(TemplatePdfRenderer::class);

        $bytes = $renderer->render($definition, $record);
        $filename = TemplatePdfRenderer::filename($definition, $record);
        $description = pathinfo($filename, PATHINFO_FILENAME);
        $path = AttachmentService::saveRawToDisk($bytes, $type, $filename);

        $existing = $record->attachments()->where('is_generated', true)->first();

        if ($existing) {
            $oldPath = $existing->path;
            $existing->update([
                'path' => $path,
                'description_en' => $description,
                'description_ar' => $description,
                'is_generated' => true,
            ]);
            $existing->touch();

            if ($oldPath && $oldPath !== $path) {
                AttachmentService::deleteFromDisk($oldPath);
            }

            return;
        }

        $record->attachments()->create([
            'description_en' => $description,
            'description_ar' => $description,
            'path' => $path,
            'is_generated' => true,
        ]);
    }

    /**
     * Any global submittal permission allows the record to be viewed.
     */
    private function canView(Request $request): bool
    {
        return collect(SubmittalPermission::viewScopes())->contains(
            fn (string $permission) => $request->user()->hasPermissionTo($permission)
        );
    }

    private function submittalType(Request $request): string
    {
        return (string) $request->segment(1);
    }

    private function definition(Request $request, ?array $definitions = null, ?string $type = null): array
    {
        $definitions ??= config('submittals');
        $type ??= $this->submittalType($request);

        abort_unless(isset($definitions[$type]), 404);

        return $definitions[$type];
    }
}
