<?php

namespace App\Services\Submittals;

use App\Support\SubmittalDefinition;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Orchestrates request validation, template_data building and action stamping.
 */
final class SubmittalPayload
{
    public function __construct(
        private readonly SubmittalRequestValidator $validator,
        private readonly SubmittalTemplateDataBuilder $templateData,
        private readonly SubmittalActionDetector $actionDetector
    ) {}

    /**
     * Attributes for a brand-new record.
     *
     * @return array<string, mixed>
     */
    public function forCreate(Request $request, SubmittalDefinition $definition): array
    {
        $validated = $this->validator->forCreate($request, $definition);

        return [
            'type' => $definition->type,
            'number' => $validated[$definition->numberField],
            'revision' => $validated['revision'] ?? '00',
            'date' => $validated['date'],
            'description' => $validated['description'] ?? null,
            'template_data' => $this->templateData->entry($definition, $validated),
            'created_by' => $request->user()->id,
        ];
    }

    /**
     * Attributes for the data-entry edit form.
     *
     * @return array<string, mixed>
     */
    public function forUpdate(Request $request, SubmittalDefinition $definition, Model $record): array
    {
        $validated = $this->validator->forUpdate($request, $definition, $record);

        $attributes = [
            'template_data' => $this->templateData->entry($definition, $validated, $record),
            'number' => $validated[$definition->numberField] ?? $record->number,
            'revision' => $validated['revision'] ?? $record->revision,
            'date' => $validated['date'] ?? $record->date,
            'description' => array_key_exists('description', $validated)
                ? $validated['description']
                : $record->description,
        ];

        return $this->withActionStamp($request, $definition, $validated, $record, $attributes);
    }

    /**
     * Attributes for the response form submitted before any action
     * (for example the contractor's response on an SVN). Entry permission
     * is enforced by the controller; this never stamps an action.
     *
     * @return array<string, mixed>
     */
    public function forRespond(Request $request, SubmittalDefinition $definition, Model $record): array
    {
        $validated = $this->validator->forRespond($request, $definition);

        return [
            'template_data' => $this->templateData->respond($definition, $validated, $record),
        ];
    }

    /**
     * Attributes for the approver-only "Take Action" form.
     *
     * @return array<string, mixed>
     */
    public function forAction(Request $request, SubmittalDefinition $definition, Model $record): array
    {
        $validated = $this->validator->forAction($request, $definition);

        $attributes = [
            'template_data' => $this->templateData->action($definition, $validated, $record),
        ];

        return $this->withActionStamp($request, $definition, $validated, $record, $attributes);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function withActionStamp(
        Request $request,
        SubmittalDefinition $definition,
        array $validated,
        Model $record,
        array $attributes
    ): array {
        if (! $this->actionDetector->shouldStamp($request, $definition, $validated, $record)) {
            return $attributes;
        }

        $attributes['actioned_by'] = $request->user()->id;
        $attributes['actioned_at'] = now();

        return $attributes;
    }
}
