<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * Typed, schema-derived description of a submittal type.
 *
 * Services depend on this object instead of an untyped array, so adding a new
 * type cannot silently misspell keys such as "number_field".
 */
final readonly class SubmittalDefinition
{
    /**
     * @param  class-string<Model>  $model
     * @param  array<string, string>  $names
     * @param  array<int, string>  $respondFields
     * @param  array<int, string>  $actionFields
     * @param  array<int, string>  $actionItemFields
     * @param  array<int, string>  $eagerLoad
     */
    public function __construct(
        public string $type,
        public string $label,
        public array $names,
        public string $model,
        public string $numberField,
        public string $prefix,
        public string $schema,
        public bool $hasItems,
        public ?string $approvalField,
        public ?string $actionField,
        public array $respondFields,
        public array $actionFields,
        public array $actionItemFields,
        public array $eagerLoad,
        public bool $revisionable = true,
    ) {}

    /**
     * Whether the type has a separate response form (submitted before action).
     */
    public function isRespondable(): bool
    {
        return $this->respondFields !== [];
    }

    /**
     * Whether the type has an approval/action form.
     */
    public function isActionable(): bool
    {
        return $this->actionField !== null || $this->actionFields !== [];
    }

    /**
     * Relations that must be present on every API/PDF response.
     *
     * @return array<int, string>
     */
    public function eagerLoads(): array
    {
        return array_values(array_unique(array_merge(
            $this->eagerLoad,
            ['attachments', 'creator', 'actioner']
        )));
    }
}
