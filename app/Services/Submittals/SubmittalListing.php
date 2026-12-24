<?php

namespace App\Services\Submittals;

use App\Models\Submittal;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Builds the submittals page payload and the filtered JSON listing.
 */
final class SubmittalListing
{
    /**
     * Columns a report or listing may be ordered by.
     *
     * @var array<int, string>
     */
    private const SORTABLE = ['number', 'revision', 'date', 'created_at', 'actioned_at', 'id'];

    public function __construct(private readonly SubmittalSchema $schema) {}

    /**
     * Data required by the submittal page for a single active type.
     *
     * @return array<string, mixed>
     */
    public function pageDataFor(string $type): array
    {
        $schema = $this->schema->frontendSchema($type);

        return [
            'activeType' => $type,
            'submittalSchemas' => [$type => $schema],
            'submittalNextNumbers' => [$type => Submittal::nextNumberForType($type)],
            'submittalUnactionedCounts' => $this->unactionedCounts(),
            'submittalOptions' => [$type => $schema['options'] ?? []],
            'submittalActionForms' => [$type => $this->schema->actionFormConfig($type)],
            'submittalActionItemGroups' => [$type => $this->schema->actionFormConfig($type)['action_item_groups'] ?? []],
            'submittalRespondForms' => [$type => $this->schema->respondFormConfig($type)],
        ];
    }

    public function paginate(Request $request, SubmittalDefinition $definition)
    {
        $records = $this->filteredQuery($request, $definition)
            ->paginate($request->per_page ?? 100);

        $this->markLatestRevisions($records->getCollection(), $definition);

        return response()->json(array_merge($records->toArray(), [
            'unactioned_count' => (int) ($this->unactionedCounts()[$definition->type] ?? 0),
        ]));
    }

    /**
     * Query shared by the paginated listing and the PDF report so both honour
     * exactly the same filters and ordering.
     */
    public function filteredQuery(Request $request, SubmittalDefinition $definition): Builder
    {
        $filters = $this->filters($request);
        $number = $filters[$definition->numberField] ?? $filters['number'] ?? null;

        $query = $definition->model::query()
            ->where('type', $definition->type)
            ->when($number, fn ($query, $value) => $query->where('number', 'like', '%'.$value.'%'))
            ->when($filters['revision'] ?? null, fn ($query, $value) => $query->where('revision', 'like', '%'.$value.'%'))
            ->when($filters['date'] ?? null, fn ($query, $value) => $query->where('date', $value))
            ->when(filter_var($filters['unactioned_only'] ?? false, FILTER_VALIDATE_BOOLEAN), fn ($query) => $query->whereNull('actioned_at'))
            ->with($definition->eagerLoads());

        return $this->applyOrdering($query, $filters);
    }

    /**
     * Human-readable summary of the active filters for the report header.
     *
     * @return array<int, array{label: string, value: string}>
     */
    public function filterSummary(Request $request, SubmittalDefinition $definition): array
    {
        $filters = $this->filters($request);
        $number = $filters[$definition->numberField] ?? $filters['number'] ?? null;
        $rows = [];

        if (is_scalar($number) && trim((string) $number) !== '') {
            $rows[] = ['label' => __('Number'), 'value' => trim((string) $number)];
        }

        foreach (['revision' => __('Revision'), 'date' => __('Date')] as $key => $label) {
            if (is_scalar($filters[$key] ?? null) && trim((string) $filters[$key]) !== '') {
                $rows[] = ['label' => $label, 'value' => trim((string) $filters[$key])];
            }
        }

        if (filter_var($filters['unactioned_only'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $rows[] = ['label' => __('Unactioned only'), 'value' => __('Yes')];
        }

        [$column, $direction] = $this->ordering($filters);
        $sortLabels = [
            'number' => __('Number'),
            'revision' => __('Revision'),
            'date' => __('Date'),
            'created_at' => __('Created At'),
            'actioned_at' => __('Actioned At'),
        ];

        $rows[] = [
            'label' => __('Sort'),
            'value' => sprintf(
                '%s (%s)',
                $sortLabels[$column] ?? __('Number'),
                $direction === 'asc' ? __('Ascending') : __('Descending')
            ),
        ];

        return $rows;
    }

    /**
     * @return array<string, int>
     */
    public function unactionedCounts(): array
    {
        $counts = Submittal::query()
            ->selectRaw('type, count(*) as aggregate')
            ->whereNull('actioned_at')
            ->groupBy('type')
            ->pluck('aggregate', 'type');

        return collect(array_keys(config('submittals', [])))
            ->mapWithKeys(fn (string $type): array => [
                $type => $this->schema->definition($type)->isActionable()
                    ? (int) ($counts[$type] ?? 0)
                    : 0,
            ])
            ->all();
    }

    /**
     * Apply the requested ordering, falling back to the listing's default
     * "number desc, revision desc" order.
     */
    private function applyOrdering(Builder $query, array $filters): Builder
    {
        [$column, $direction] = $this->ordering($filters);

        $query->orderBy($column, $direction);

        if ($column !== 'number') {
            $query->orderByDesc('number');
        }

        if ($column !== 'revision') {
            $query->orderByDesc('revision');
        }

        return $query;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function ordering(array $filters): array
    {
        $column = (string) ($filters['sort'] ?? 'number');
        $column = in_array($column, self::SORTABLE, true) ? $column : 'number';

        // The Alpine components keep "id" as their default sort key; the
        // submittal listing has always been ordered by number/revision.
        if ($column === 'id') {
            $column = 'number';
        }

        $direction = strtolower((string) ($filters['sort_direction'] ?? 'desc')) === 'asc'
            ? 'asc'
            : 'desc';

        return [$column, $direction];
    }

    /**
     * @return array<string, mixed>
     */
    private function filters(Request $request): array
    {
        $filters = $request->filters ?? [];

        return is_array($filters) ? $filters : [];
    }

    /**
     * Flag records that can still be used as the source of a new revision.
     *
     * @param  Collection<int, Model>  $records
     */
    private function markLatestRevisions(Collection $records, SubmittalDefinition $definition): void
    {
        $numbers = $records->pluck('number')
            ->filter(fn ($number): bool => $number !== null && $number !== '')
            ->unique()
            ->values()
            ->all();

        $latest = $numbers
            ? $definition->model::query()
                ->where('type', $definition->type)
                ->whereIn('number', $numbers)
                ->selectRaw('number, MAX(revision) as latest_revision')
                ->groupBy('number')
                ->pluck('latest_revision', 'number')
            : collect();

        $records->each(function ($record) use ($latest, $definition): void {
            $latestRevision = $latest[$record->number] ?? $record->revision;

            $record->setAttribute(
                'can_revise',
                $definition->revisionable
                    && (int) $record->revision >= (int) $latestRevision
            );
        });
    }
}
