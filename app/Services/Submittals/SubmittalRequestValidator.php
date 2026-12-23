<?php

namespace App\Services\Submittals;

use App\Support\SubmittalDefinition;
use App\Support\SubmittalPermission;
use App\Support\SubmittalSchema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Validates entry/action requests and applies schema-driven permission rules.
 */
final class SubmittalRequestValidator
{
    public function __construct(private readonly SubmittalSchema $schema) {}

    /**
     * @return array<string, mixed>
     */
    public function forCreate(Request $request, SubmittalDefinition $definition): array
    {
        $validated = $this->validate($request, $definition, 'all');
        $validated = $this->applyApprovalPolicy($request, $definition, $validated);
        $this->assertValidRevisionSource($request, $definition, $validated);

        return $validated;
    }

    /**
     * @return array<string, mixed>
     */
    public function forUpdate(Request $request, SubmittalDefinition $definition, Model $record): array
    {
        $validated = $this->validate($request, $definition, 'all');

        return $this->applyApprovalPolicy($request, $definition, $validated, $record);
    }

    /**
     * @return array<string, mixed>
     */
    public function forRespond(Request $request, SubmittalDefinition $definition): array
    {
        return $this->validate($request, $definition, 'respond');
    }

    /**
     * @return array<string, mixed>
     */
    public function forAction(Request $request, SubmittalDefinition $definition): array
    {
        return $this->validate($request, $definition, 'action');
    }

    /**
     * @return array<string, mixed>
     */
    private function validate(Request $request, SubmittalDefinition $definition, string $mode): array
    {
        $rules = $this->schema->rules($definition->type, $mode);

        // Description is a record-level column, not a baked template field.
        // IR already declares a top-level description in its schema, so keep
        // that rule when present.
        if (! in_array($mode, ['action', 'respond'], true) && ! array_key_exists('description', $rules)) {
            $rules['description'] = ['nullable', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules);
        $this->assertValidItemGroups($definition, $validated);

        return $validated;
    }

    /**
     * Enforce per-group row limits for item groups.
     *
     * @param  array<string, mixed>  $validated
     */
    private function assertValidItemGroups(SubmittalDefinition $definition, array $validated): void
    {
        $groups = $this->schema->itemGroups($definition->type);

        if ($groups === []) {
            return;
        }

        $groupField = $this->schema->itemSchema($definition->type)['group_field'] ?? 'group';
        $items = collect($validated['items'] ?? [])->filter(fn ($item): bool => is_array($item));

        foreach ($groups as $key => $group) {
            $max = (int) ($group['max'] ?? 0);

            if ($max < 1) {
                continue;
            }

            $count = $items->where($groupField, $key)->count();

            abort_if(
                $count > $max,
                422,
                sprintf('The %s items may not have more than %d rows.', $key, $max)
            );
        }
    }

    /**
     * Non-approvers may never set (or change) the approval field.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function applyApprovalPolicy(
        Request $request,
        SubmittalDefinition $definition,
        array $validated,
        ?Model $record = null
    ): array {
        $field = $definition->approvalField;

        if (! $field || $request->user()->hasPermissionTo(SubmittalPermission::ACTION)) {
            return $validated;
        }

        if ($record) {
            $validated[$field] = $record->{$field};
        } else {
            unset($validated[$field]);
        }

        return $validated;
    }

    /**
     * A revision must be created from the latest revision of the same number.
     *
     * @param  array<string, mixed>  $validated
     */
    private function assertValidRevisionSource(
        Request $request,
        SubmittalDefinition $definition,
        array $validated
    ): void {
        if (! $definition->revisionable || ! $request->filled('revision_source_id')) {
            return;
        }

        $source = $definition->model::query()
            ->where('type', $definition->type)
            ->findOrFail($request->input('revision_source_id'));

        $expectedRevision = str_pad((string) ((int) $source->revision + 1), 2, '0', STR_PAD_LEFT);

        abort_unless(
            $source->can_revise
                && ($validated[$definition->numberField] ?? null) === $source->number
                && ($validated['revision'] ?? null) === $expectedRevision,
            422,
            'Only the latest revision can be revised.'
        );
    }
}
