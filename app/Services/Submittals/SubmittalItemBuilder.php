<?php

namespace App\Services\Submittals;

use App\Enums\SubmittalFieldContext;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Builds and updates the flat rows stored in template_data.items.
 */
final class SubmittalItemBuilder
{
    public function __construct(private readonly SubmittalSchema $schema) {}

    /**
     * Entry fields come from the request; action fields are preserved.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public function build(SubmittalDefinition $definition, array $items, ?Model $record): array
    {
        $itemFields = $this->schema->itemFields($definition->type);
        $existing = $record ? collect($record->itemsForResponse())->keyBy('id') : collect();
        $existingByIndex = $record ? collect($record->itemsForResponse())->values() : collect();
        $rows = [];

        foreach (array_values($items) as $index => $item) {
            $id = $item['id'] ?? null;
            $existingRow = $id ? $existing->get($id) : $existingByIndex->get($index);
            $row = [
                'id' => (string) ($id ?? ($existingRow['id'] ?? null) ?: Str::uuid()),
                'sort_order' => $index + 1,
            ];

            foreach ($itemFields as $key => $field) {
                $requestKey = $field['request_key'] ?? $key;
                $incoming = array_key_exists($requestKey, $item)
                    ? $item[$requestKey]
                    : ($existingRow[$key] ?? ($field['default'] ?? null));

                if (in_array($this->context($field), [SubmittalFieldContext::Action, SubmittalFieldContext::Respond], true) && $existingRow) {
                    $incoming = $existingRow[$key] ?? ($field['default'] ?? null);
                }

                $row[$key] = $incoming;
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /**
     * Store schema-declared totals derived from the saved rows.
     *
     * @param  array<string, mixed>  $templateData
     * @return array<string, mixed>
     */
    public function applyTotals(array $templateData, SubmittalDefinition $definition): array
    {
        $items = collect($templateData['items'] ?? [])->filter(fn ($item): bool => is_array($item));
        $groupField = $this->schema->itemSchema($definition->type)['group_field'] ?? 'group';

        foreach ($this->schema->itemTotals($definition->type) as $key => $total) {
            $group = $total['group'] ?? null;
            $groups = $total['groups'] ?? null;
            $fields = $total['fields'] ?? [];

            $templateData[$key] = (int) $items
                ->when($group !== null, fn ($rows) => $rows->where($groupField, $group))
                ->when(is_array($groups) && $groups !== [], fn ($rows) => $rows->whereIn($groupField, $groups))
                ->sum(fn (array $item): int => (int) collect($fields)
                    ->sum(fn (string $field): int => (int) ($item[$field] ?? 0)));
        }

        return $templateData;
    }

    /**
     * Update only the schema-declared action fields on existing items.
     *
     * @param  array<string, mixed>  $templateData
     * @param  array<int, array<string, mixed>>  $items
     */
    public function syncActionFields(
        array &$templateData,
        array $items,
        SubmittalDefinition $definition,
        Model $record
    ): void {
        if (! $items) {
            return;
        }

        $fields = $definition->actionItemFields;
        $existing = collect($record->itemsForResponse())->keyBy('id');
        $ids = collect($items)->pluck('id')->filter(fn ($id): bool => $id !== null && $id !== '')->values()->all();

        abort_unless(count($ids) === count(array_unique($ids)), 422, 'Invalid item.');
        abort_unless($ids === [] || collect($ids)->every(fn ($id): bool => $existing->has($id)), 422, 'Invalid item.');

        $incomingById = collect($items)->keyBy(fn (array $item): string => (string) ($item['id'] ?? ''));
        $currentItems = $templateData['items'] ?? [];

        foreach ($currentItems as &$row) {
            $id = (string) ($row['id'] ?? '');
            $incoming = $incomingById->get($id);

            if (! $incoming || ! $existing->has($id)) {
                continue;
            }

            foreach ($fields as $field) {
                if (array_key_exists($field, $incoming)) {
                    $row[$field] = $incoming[$field];
                }
            }
        }
        unset($row);

        // Grouped action stages (for example OT's assigned staff) may
        // create new rows: append non-empty incoming rows that have no
        // existing id, with entry-context fields at their defaults.
        $groupField = $this->schema->itemSchema($definition->type)['group_field'] ?? 'group';
        $itemFields = $this->schema->itemFields($definition->type);
        $nextOrder = collect($currentItems)->max('sort_order') ?? 0;

        foreach ($items as $incoming) {
            $incomingId = $incoming['id'] ?? null;

            if ($incomingId !== null && $incomingId !== '' && $existing->has((string) $incomingId)) {
                continue;
            }

            $hasValues = collect($fields)->contains(
                fn (string $field): bool => trim((string) ($incoming[$field] ?? '')) !== ''
            );

            if (! $hasValues) {
                continue;
            }

            $row = [
                'id' => (string) Str::uuid(),
                'sort_order' => ++$nextOrder,
            ];

            foreach ($itemFields as $key => $field) {
                $requestKey = $field['request_key'] ?? $key;
                $row[$key] = array_key_exists($requestKey, $incoming)
                    ? $incoming[$requestKey]
                    : ($field['default'] ?? null);
            }

            if (array_key_exists($groupField, $incoming)) {
                $row[$groupField] = $incoming[$groupField];
            }

            $currentItems[] = $row;
        }

        $templateData['items'] = $currentItems;
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private function context(array $field): SubmittalFieldContext
    {
        return SubmittalFieldContext::from($field['context'] ?? SubmittalFieldContext::Entry->value);
    }
}
