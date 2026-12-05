<?php

namespace App\Models;

use App\Models\Concerns\HasSubmittalBehaviour;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalNumber;
use App\Support\SubmittalSchema;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;

class Submittal extends Model
{
    use HasSubmittalBehaviour;

    protected $casts = [
        'date' => 'date:Y-m-d',
        'actioned_at' => 'datetime',
        'template_data' => 'array',
    ];

    public function submittalKey(): string
    {
        return (string) $this->type;
    }

    public function definition(): SubmittalDefinition
    {
        return app(SubmittalSchema::class)->definition($this->submittalKey());
    }

    public function getTemplateValue(string $key, mixed $default = null): mixed
    {
        $templateData = $this->template_data ?? [];

        if (! array_key_exists($key, $templateData)) {
            return $default;
        }

        return $this->unwrapTemplateValue($templateData[$key]);
    }

    public function setTemplateValue(string $key, mixed $value): void
    {
        $templateData = $this->template_data ?? [];
        $templateData[$key] = $value;
        $this->template_data = $templateData;
    }

    public function getAttribute($key)
    {
        $type = $this->attributes['type'] ?? null;
        $definition = $type ? app(SubmittalSchema::class)->definition($type) : null;
        $numberField = $definition?->numberField;
        if ($numberField && $key === $numberField) {
            return $this->attributes['number'] ?? ($this->attributes[$numberField] ?? null);
        }

        $value = parent::getAttribute($key);

        if ($value !== null || array_key_exists($key, $this->attributes)) {
            return $value;
        }

        if (in_array($key, ['template_data', 'items'], true)) {
            return $value;
        }

        $templateData = $this->attributes['template_data'] ?? null;
        if (is_string($templateData)) {
            $templateData = json_decode($templateData, true);
        }

        if (is_array($templateData) && array_key_exists($key, $templateData)) {
            return $this->unwrapTemplateValue($templateData[$key]);
        }

        return $value;
    }

    public function toArray(): array
    {
        $array = parent::toArray();
        $templateData = $this->template_data ?? [];
        $definition = $this->definition();
        $numberField = $definition->numberField;

        foreach ($templateData as $key => $value) {
            if ($key === 'items') {
                continue;
            }

            $array[$key] = $this->unwrapTemplateValue($value);
        }

        if (array_key_exists('number', $array)) {
            $array[$numberField] = $array['number'];
        }

        $date = $this->date;

        // Full document number for listings/UI. The number field above stays a
        // plain sequence so edit forms keep working with the stored value.
        $array['display_number'] = SubmittalNumber::formatted(
            $array['number'] ?? null,
            $array['revision'] ?? null,
            $definition->prefix,
            $date instanceof DateTimeInterface ? (int) $date->format('Y') : null,
        );

        $array['items'] = $this->itemsForResponse();

        return $array;
    }

    public function itemsForResponse(): array
    {
        $itemsField = $this->template_data['items'] ?? [];
        $items = $itemsField;

        if (is_array($itemsField) && ! array_is_list($itemsField) && array_key_exists('value', $itemsField)) {
            $items = $itemsField['value'];
        }

        $response = [];

        foreach (is_array($items) ? $items : [] as $item) {
            if (! is_array($item)) {
                continue;
            }

            $row = [];
            foreach ($item as $key => $value) {
                $row[$key] = $this->unwrapTemplateValue($value);
            }
            $response[] = $row;
        }

        return $response;
    }

    private function unwrapTemplateValue(mixed $value): mixed
    {
        if (is_array($value) && array_key_exists('value', $value) && ! array_is_list($value)) {
            return $value['value'];
        }

        return $value;
    }

    public function itemsRelation(): array
    {
        return $this->itemsForResponse();
    }

    public function getItemsAttribute(): array
    {
        return $this->itemsForResponse();
    }

    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public static function nextNumberForType(string $type): string
    {
        $max = static::query()
            ->where('type', $type)
            ->pluck('number')
            ->map(fn ($number): int => SubmittalNumber::sequence($number))
            ->max() ?? 0;

        return str_pad(
            (string) ($max + 1),
            (int) config('submittal-numbering.sequence_padding', 3),
            '0',
            STR_PAD_LEFT
        );
    }
}
