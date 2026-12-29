<?php

namespace App\Services\Submittals;

use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;
use Illuminate\Database\Eloquent\Model;

/**
 * Builds the flat key/value template_data stored on a submittal.
 */
final class SubmittalTemplateDataBuilder
{
    public function __construct(
        private readonly SubmittalSchema $schema,
        private readonly SubmittalItemBuilder $items,
        private readonly SubmittalTotalsBuilder $totals,
    ) {}

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public function entry(SubmittalDefinition $definition, array $validated, ?Model $record = null): array
    {
        $templateData = $this->schema->templateValues(
            $definition->type,
            $validated,
            $this->existing($definition, $record)
        );

        if ($definition->hasItems) {
            $templateData['items'] = $this->items->build($definition, $validated['items'] ?? [], $record);
            $templateData = $this->items->applyTotals($templateData, $definition);
        }

        return $this->totals->apply($templateData, $definition);
    }

    /**
     * Response-stage values (for example the contractor's response on an
     * SVN) merged onto the existing entry data; never stamps an action.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public function respond(SubmittalDefinition $definition, array $validated, Model $record): array
    {
        return $this->schema->templateValues(
            $definition->type,
            $validated,
            $this->existing($definition, $record)
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public function action(SubmittalDefinition $definition, array $validated, Model $record): array
    {
        $templateData = $this->schema->templateValues(
            $definition->type,
            $validated,
            $this->existing($definition, $record)
        );

        $this->items->syncActionFields($templateData, $validated['items'] ?? [], $definition, $record);

        return $templateData;
    }

    /**
     * @return array<string, mixed>
     */
    private function existing(SubmittalDefinition $definition, ?Model $record): array
    {
        if ($record && $record->template_data) {
            return $record->template_data;
        }

        return $this->schema->templateDefaults($definition->type);
    }
}
