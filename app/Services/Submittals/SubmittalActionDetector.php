<?php

namespace App\Services\Submittals;

use App\Support\SubmittalDefinition;
use App\Support\SubmittalPermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Decides whether an approver actually changed an action value.
 */
final class SubmittalActionDetector
{
    /**
     * @param  array<string, mixed>  $validated
     */
    public function shouldStamp(
        Request $request,
        SubmittalDefinition $definition,
        array $validated,
        Model $record
    ): bool {
        if (! $request->user()->hasPermissionTo(SubmittalPermission::ACTION)) {
            return false;
        }

        $field = $definition->actionField;

        if ($field
            && array_key_exists($field, $validated)
            && (string) $validated[$field] !== (string) ($record->{$field} ?? '')) {
            return true;
        }

        return $this->itemActionsChanged($definition, $record, $validated);
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function itemActionsChanged(SubmittalDefinition $definition, Model $record, array $validated): bool
    {
        $fields = $definition->actionItemFields;
        $items = $validated['items'] ?? [];

        if (! $fields || ! $items) {
            return false;
        }

        $existing = collect($record->itemsForResponse())->keyBy('id');

        foreach ($items as $item) {
            $current = $existing->get($item['id'] ?? null);

            if (! $current) {
                continue;
            }

            foreach ($fields as $field) {
                if (array_key_exists($field, $item)
                    && (string) ($item[$field] ?? '') !== (string) ($current[$field] ?? '')) {
                    return true;
                }
            }
        }

        return false;
    }
}
