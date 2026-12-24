<?php

namespace App\Support;

use App\Enums\SubmittalFieldContext;
use App\Enums\SubmittalInputType;
use App\Enums\SubmittalStorageKind;
use App\Models\Submittal;

/**
 * Reads the canonical per-type schema and derives everything the app needs:
 * validation rules, frontend metadata, storage mapping and PDF geometry.
 */
final class SubmittalSchema
{
    public function schema(string $type): array
    {
        return config('submittal-schemas.'.$type, []);
    }

    public function meta(string $type): array
    {
        return $this->schema($type)['meta'] ?? [];
    }

    /**
     * All user-facing fields, keyed by request key.
     *
     * @return array<string, array<string, mixed>>
     */
    public function fields(string $type): array
    {
        return $this->schema($type)['fields'] ?? [];
    }

    public function field(string $type, string $key): ?array
    {
        $field = $this->fields($type)[$key] ?? null;

        return is_array($field) ? $field : null;
    }

    public function itemSchema(string $type): ?array
    {
        $items = $this->schema($type)['items'] ?? null;

        return is_array($items) ? $items : null;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function itemFields(string $type): array
    {
        return $this->itemSchema($type)['fields'] ?? [];
    }

    /**
     * Keys of fields belonging to the given context.
     *
     * @return array<int, string>
     */
    public function fieldKeys(string $type, SubmittalFieldContext $context): array
    {
        return collect($this->fields($type))
            ->filter(fn (array $field): bool => $this->context($field) === $context)
            ->map(fn (array $field, string $key): string => $field['request_key'] ?? $key)
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    public function itemFieldKeys(string $type, SubmittalFieldContext $context): array
    {
        return collect($this->itemFields($type))
            ->filter(fn (array $field): bool => $this->context($field) === $context)
            ->map(fn (array $field, string $key): string => $field['request_key'] ?? $key)
            ->values()
            ->all();
    }

    public function hasItems(string $type): bool
    {
        return $this->itemSchema($type) !== null;
    }

    /**
     * Typed definition consumed by the shared controller and services.
     */
    public function definition(string $type): SubmittalDefinition
    {
        $meta = $this->meta($type);
        $registry = config('submittals.'.$type, []);

        return new SubmittalDefinition(
            type: $type,
            label: $meta['label'] ?? $registry['label'] ?? strtoupper($type),
            names: $registry['names'] ?? [],
            model: $registry['model'] ?? Submittal::class,
            numberField: $meta['number_field'] ?? $type.'_number',
            prefix: $meta['prefix'] ?? strtoupper($type),
            schema: $this->configPath($type),
            hasItems: $this->hasItems($type),
            approvalField: $meta['approval_field'] ?? null,
            actionField: $meta['action_field'] ?? null,
            respondFields: $this->fieldKeys($type, SubmittalFieldContext::Respond),
            actionFields: $this->fieldKeys($type, SubmittalFieldContext::Action),
            actionItemFields: $this->itemFieldKeys($type, SubmittalFieldContext::Action),
            eagerLoad: $meta['eager_load'] ?? ['creator', 'actioner'],
            revisionable: (bool) ($meta['revisionable'] ?? true),
        );
    }

    public function configPath(string $type): string
    {
        return 'submittal-schemas.'.$type;
    }

    /**
     * Laravel validation rules derived from the schema.
     */
    public function rules(string $type, string $mode = 'all'): array
    {
        $rules = [];

        foreach ($this->fields($type) as $key => $field) {
            if (! $this->fieldIsInMode($field, $mode)) {
                continue;
            }

            $requestKey = $field['request_key'] ?? $key;
            $rules[$requestKey] = $this->fieldRules($field, in_array($mode, ['action', 'respond'], true) ? false : null);

            if ($this->inputType($field) === SubmittalInputType::MultiSelect
                && ! empty($field['options'])) {
                $rules[$requestKey.'.*'] = ['nullable', 'in:'.implode(',', array_keys($field['options']))];
            }
        }

        $items = $this->itemSchema($type);

        if ($items) {
            $itemRules = match ($mode) {
                'action' => $this->itemFieldKeys($type, SubmittalFieldContext::Action),
                'respond' => $this->itemFieldKeys($type, SubmittalFieldContext::Respond),
                default => array_keys($this->itemFields($type)),
            };

            $base = $items['required'] ?? false
                ? ['required', 'array', 'min:1']
                : ['nullable', 'array'];

            if (in_array($mode, ['action', 'respond'], true)) {
                $base = ['sometimes', 'nullable', 'array'];
            }

            if (! empty($items['max'])) {
                $base[] = 'max:'.$items['max'];
            }

            $rules['items'] = $base;
            $rules['items.*.id'] = in_array($mode, ['action', 'respond'], true)
                ? ['present', 'nullable', 'string', 'max:100']
                : ['nullable', 'string', 'max:100'];

            foreach ($this->itemFields($type) as $key => $field) {
                if (! in_array($key, $itemRules, true)) {
                    continue;
                }

                $rules['items.*.'.$key] = $this->fieldRules($field, in_array($mode, ['action', 'respond'], true) ? false : null);
            }

            // Grouped stage forms must be able to say which group a row
            // belongs to (the discriminator is a system field, so it is
            // otherwise validated away in action/respond mode).
            $groupField = $items['group_field'] ?? null;

            if ($groupField !== null && in_array($mode, ['action', 'respond'], true)
                && isset($this->itemFields($type)[$groupField])) {
                $field = $this->itemFields($type)[$groupField];
                $rules['items.*.'.$groupField] = $this->fieldRules($field, false);
            }
        }

        return $rules;
    }

    /**
     * Value-only template_data defaults, keyed by their storage keys.
     */
    public function templateDefaults(string $type): array
    {
        $values = [];

        foreach ($this->fields($type) as $field) {
            if ($this->storageKind($field) !== SubmittalStorageKind::TemplateData) {
                continue;
            }

            $values[$field['storage']['key']] = $field['default'] ?? null;
        }

        if ($this->hasItems($type)) {
            $values['items'] = [];
        }

        foreach ($this->itemTotals($type) as $key => $total) {
            $values[$key] = 0;
        }

        return $values;
    }

    /**
     * Group metadata for types whose items are split across tables.
     *
     * @return array<string, array<string, mixed>>
     */
    public function itemGroups(string $type): array
    {
        return $this->itemSchema($type)['groups'] ?? [];
    }

    /**
     * Derived item totals declared by the schema.
     *
     * @return array<string, array<string, mixed>>
     */
    public function itemTotals(string $type): array
    {
        return $this->itemSchema($type)['totals'] ?? [];
    }

    /**
     * Merge validated request values into the value-only template_data shape.
     */
    public function templateValues(string $type, array $validated, array $existing = []): array
    {
        $values = $existing ?: $this->templateDefaults($type);

        foreach ($this->fields($type) as $field) {
            if ($this->storageKind($field) !== SubmittalStorageKind::TemplateData) {
                continue;
            }

            $requestKey = $field['request_key'] ?? null;
            $storageKey = $field['storage']['key'];

            if ($requestKey && array_key_exists($requestKey, $validated)) {
                $values[$storageKey] = $validated[$requestKey];
            } elseif (! array_key_exists($storageKey, $values)) {
                $values[$storageKey] = $field['default'] ?? null;
            }
        }

        return $values;
    }

    /**
     * Reset action-only values while preserving the record's entry data.
     *
     * Used when an actioned submittal is re-opened for another action.
     *
     * @param  array<string, mixed>  $templateData
     * @return array<string, mixed>
     */
    public function resetActionValues(string $type, array $templateData): array
    {
        foreach ($this->fields($type) as $field) {
            if ($this->context($field) !== SubmittalFieldContext::Action) {
                continue;
            }

            if ($this->storageKind($field) !== SubmittalStorageKind::TemplateData) {
                continue;
            }

            $templateData[$field['storage']['key']] = $field['default'] ?? null;
        }

        if (! isset($templateData['items']) || ! is_array($templateData['items'])) {
            return $templateData;
        }

        $itemFields = $this->itemFields($type);

        foreach ($templateData['items'] as &$item) {
            if (! is_array($item)) {
                continue;
            }

            foreach ($itemFields as $key => $field) {
                if ($this->context($field) === SubmittalFieldContext::Action) {
                    $item[$key] = $field['default'] ?? null;
                }
            }
        }
        unset($item);

        return $templateData;
    }

    /**
     * Metadata exposed to Alpine components.
     */
    public function frontendSchema(string $type): array
    {
        $fields = collect($this->fields($type))
            ->filter(fn (array $field): bool => $this->context($field) !== SubmittalFieldContext::System)
            ->map(fn (array $field, string $key): array => $this->frontendField($field, $key, true))
            ->values()
            ->all();

        $itemFields = collect($this->itemFields($type))
            ->map(fn (array $field, string $key): array => $this->frontendField($field, $key, false))
            ->values()
            ->all();

        $meta = $this->meta($type);
        $definition = $this->definition($type);

        return [
            'type' => $type,
            'label' => $meta['label'] ?? strtoupper($type),
            'prefix' => $meta['prefix'] ?? strtoupper($type),
            'number_field' => $meta['number_field'] ?? $type.'_number',
            'has_items' => $this->hasItems($type),
            'action_enabled' => $definition->isActionable(),
            'revision_enabled' => $definition->revisionable,
            'fields' => $fields,
            'items' => [
                'required' => (bool) ($this->itemSchema($type)['required'] ?? false),
                'max' => (int) ($this->itemSchema($type)['max'] ?? 0),
                'group_field' => $this->itemSchema($type)['group_field'] ?? null,
                'groups' => $this->itemGroups($type),
                'fields' => $itemFields,
            ],
            'respond_enabled' => $definition->isRespondable(),
            'action_item_groups' => $this->stageFormConfig($type, SubmittalFieldContext::Action)['action_item_groups'],
            'options' => $this->options($type),
            'rules' => [
                'all' => $this->rules($type, 'all'),
                'respond' => $this->rules($type, 'respond'),
                'action' => $this->rules($type, 'action'),
            ],
        ];
    }

    /**
     * Blade metadata for the shared response-stage modal (submitted
     * before any action; for example the contractor's response on an SVN).
     *
     * @return array{fields: array<string, array<string, mixed>>, item_action_options: array<string, string>, show_items: bool}
     */
    public function respondFormConfig(string $type): array
    {
        return $this->stageFormConfig($type, SubmittalFieldContext::Respond);
    }

    /**
     * Blade metadata for the shared approver-only action modal.
     *
     * @return array{fields: array<string, array<string, mixed>>, item_action_options: array<string, string>, show_items: bool}
     */
    public function actionFormConfig(string $type): array
    {
        return $this->stageFormConfig($type, SubmittalFieldContext::Action);
    }

    /**
     * Shared stage-form metadata for one field context (respond/action).
     *
     * @return array{fields: array<string, array<string, mixed>>, item_action_options: array<string, string>, show_items: bool}
     */
    private function stageFormConfig(string $type, SubmittalFieldContext $context): array
    {
        $fields = collect($this->fields($type))
            ->filter(fn (array $field): bool => $this->context($field) === $context)
            ->mapWithKeys(function (array $field, string $key): array {
                $requestKey = $field['request_key'] ?? $key;

                return [$requestKey => [
                    'type' => $this->inputType($field)->value,
                    'label' => $this->labelText($field['label'] ?? null, $requestKey),
                    'options' => $field['options'] ?? [],
                ]];
            })
            ->all();

        $itemActionOptions = collect($this->itemFields($type))
            ->filter(fn (array $field): bool => $this->context($field) === $context)
            ->flatMap(fn (array $field): array => $field['options'] ?? [])
            ->all();

        // Grouped action items (for example OT's assigned staff) are
        // edited as whole rows in the stage modal, unlike the single
        // coded select column used by flat types such as TR.
        $itemFieldsByKey = $this->itemFields($type);

        $actionItemGroups = collect($this->itemGroups($type))
            ->map(function (array $group, string $groupKey) use ($context, $itemFieldsByKey): ?array {
                $groupFields = collect($group['fields'] ?? [])
                    ->filter(fn (string $fieldKey): bool => isset($itemFieldsByKey[$fieldKey])
                        && $this->context($itemFieldsByKey[$fieldKey]) === $context)
                    ->map(fn (string $fieldKey): array => [
                        'key' => $itemFieldsByKey[$fieldKey]['request_key'] ?? $fieldKey,
                        'label' => $this->labelText($itemFieldsByKey[$fieldKey]['label'] ?? null, $fieldKey),
                        'type' => $this->inputType($itemFieldsByKey[$fieldKey])->value,
                        'options' => $itemFieldsByKey[$fieldKey]['options'] ?? [],
                    ])
                    ->values()
                    ->all();

                if ($groupFields === []) {
                    return null;
                }

                return [
                    'key' => $groupKey,
                    'label' => $group['label']['en'] ?? $groupKey,
                    'max' => (int) ($group['max'] ?? 0),
                    'fields' => $groupFields,
                ];
            })
            ->filter()
            ->values()
            ->all();

        return [
            'fields' => $fields,
            'item_action_options' => $itemActionOptions,
            'show_items' => $itemActionOptions !== [],
            'action_item_groups' => $actionItemGroups,
        ];
    }

    public function pdfConfig(string $type): array
    {
        return $this->schema($type)['pdf'] ?? [];
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function options(string $type): array
    {
        $options = [];

        foreach ([$this->fields($type), $this->itemFields($type)] as $fields) {
            foreach ($fields as $key => $field) {
                if (! empty($field['options'])) {
                    $options[$field['request_key'] ?? $key] = $field['options'];
                }
            }
        }

        return $options;
    }

    /**
     * @param  array<string, mixed>  $field
     * @return array<string, mixed>
     */
    private function frontendField(array $field, string $key, bool $includeStorage): array
    {
        $frontend = [
            'key' => $field['request_key'] ?? $key,
            'label' => $field['label'] ?? ['en' => $key],
            'context' => $this->context($field)->value,
            'input_type' => $this->inputType($field)->value,
            'required' => (bool) ($field['required'] ?? false),
            'options' => $field['options'] ?? [],
            'validation' => $field['validation'] ?? [],
        ];

        if ($includeStorage) {
            $frontend['storage'] = $field['storage'] ?? [];
        }

        return $frontend;
    }

    private function fieldIsInMode(array $field, string $mode): bool
    {
        $context = $this->context($field);

        if ($context === SubmittalFieldContext::System) {
            return false;
        }

        return match ($mode) {
            'action' => $context === SubmittalFieldContext::Action,
            'respond' => $context === SubmittalFieldContext::Respond,
            // 'all' (entry create/update) historically validates every
            // user-facing field; the entry forms simply never submit the
            // respond/action-owned ones, and existing values are preserved
            // when they are absent.
            default => true,
        };
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private function context(array $field): SubmittalFieldContext
    {
        return SubmittalFieldContext::from($field['context'] ?? SubmittalFieldContext::Entry->value);
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private function inputType(array $field): SubmittalInputType
    {
        return SubmittalInputType::from($field['input_type'] ?? SubmittalInputType::Text->value);
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private function storageKind(array $field): SubmittalStorageKind
    {
        return SubmittalStorageKind::from($field['storage']['kind'] ?? SubmittalStorageKind::None->value);
    }

    /**
     * @param  array<string, mixed>  $field
     */
    private function fieldRules(array $field, ?bool $requiredOverride = null): array
    {
        $required = $requiredOverride ?? (bool) ($field['required'] ?? false);
        $inputType = $this->inputType($field);
        $options = $field['options'] ?? [];

        $rules = [$required ? 'required' : 'nullable'];

        if ($inputType === SubmittalInputType::MultiSelect) {
            $rules[] = 'array';
        }

        if ($inputType === SubmittalInputType::Select && $options !== []) {
            $rules[] = 'in:'.implode(',', array_keys($options));
        }

        if ($inputType === SubmittalInputType::Date) {
            $rules[] = 'date';
        }

        if ($inputType === SubmittalInputType::Number) {
            $rules[] = 'numeric';
        }

        foreach ($field['validation'] ?? [] as $extra) {
            $rules[] = $extra;
        }

        return array_values(array_unique($rules));
    }

    private function labelText(mixed $label, string $fallback): string
    {
        if (is_string($label) && $label !== '') {
            return $label;
        }

        if (is_array($label)) {
            foreach (['en', 'ar'] as $locale) {
                if (! empty($label[$locale])) {
                    return (string) $label[$locale];
                }
            }

            $first = reset($label);

            if ($first !== false && $first !== '') {
                return (string) $first;
            }
        }

        return $fallback;
    }
}
