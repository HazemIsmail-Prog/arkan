<?php

namespace App\Services\Submittals;

use App\Models\Submittal;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Builds the submittals page payload and the filtered JSON listing.
 */
final class SubmittalListing
{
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
        ];
    }

    public function paginate(Request $request, SubmittalDefinition $definition)
    {
        $filters = $this->filters($request);
        $number = $filters[$definition->numberField] ?? $filters['number'] ?? null;

        $records = $definition->model::query()
            ->where('type', $definition->type)
            ->when($number, fn ($query, $value) => $query->where('number', 'like', '%'.$value.'%'))
            ->when($filters['revision'] ?? null, fn ($query, $value) => $query->where('revision', 'like', '%'.$value.'%'))
            ->when($filters['date'] ?? null, fn ($query, $value) => $query->where('date', $value))
            ->when(filter_var($filters['unactioned_only'] ?? false, FILTER_VALIDATE_BOOLEAN), fn ($query) => $query->whereNull('actioned_at'))
            ->with($definition->eagerLoads())
            ->orderByDesc('number')
            ->orderByDesc('revision')
            ->paginate($request->per_page ?? 100);

        $this->markLatestRevisions($records->getCollection(), $definition);

        return response()->json(array_merge($records->toArray(), [
            'unactioned_count' => (int) ($this->unactionedCounts()[$definition->type] ?? 0),
        ]));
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
