<?php

use App\Support\SubmittalDefinition;
use App\Support\SubmittalSchema;

test('submittal definitions are typed and schema-derived', function () {
    $definition = app(SubmittalSchema::class)->definition('tr');

    expect($definition)->toBeInstanceOf(SubmittalDefinition::class)
        ->and($definition->type)->toBe('tr')
        ->and($definition->label)->toBe('TR')
        ->and($definition->numberField)->toBe('tr_number')
        ->and($definition->hasItems)->toBeTrue()
        ->and($definition->actionFields)->toBe(['engineer_approval_comments'])
        ->and($definition->actionItemFields)->toBe(['action']);

    expect($definition->eagerLoads())->toContain('attachments')
        ->and($definition->eagerLoads())->toContain('creator')
        ->and($definition->eagerLoads())->toContain('actioner');
});

test('template data defaults stay flat and schema-owned', function () {
    $defaults = app(SubmittalSchema::class)->templateDefaults('tr');

    expect($defaults)->toHaveKeys([
        'project_title',
        'consultant',
        'contract_no',
        'contractor',
        'items',
    ]);

    foreach ($defaults as $key => $value) {
        expect($key)->not->toBe('context')
            ->and($key)->not->toBe('input_type')
            ->and($key)->not->toBe('required')
            ->and($key)->not->toBe('options');

        if ($key !== 'items') {
            expect(is_scalar($value) || $value === null)->toBeTrue();
        }
    }
});

test('action rules only include approver fields', function () {
    $schema = app(SubmittalSchema::class);
    $rules = $schema->rules('tr', 'action');

    expect($rules)->toHaveKeys([
        'engineer_approval_comments',
        'items',
        'items.*.id',
        'items.*.action',
    ]);

    expect(array_key_exists('project_title', $rules))->toBeFalse()
        ->and(array_key_exists('creator.name', $schema->rules('tr', 'all')))->toBeFalse()
        ->and(array_key_exists('actioner.name', $schema->rules('tr', 'all')))->toBeFalse();
});

test('every schema option map contains labels rather than PDF geometry', function () {
    $schema = app(SubmittalSchema::class);

    foreach (array_keys(config('submittals', [])) as $type) {
        foreach ($schema->frontendSchema($type)['options'] as $field => $options) {
            foreach ($options as $value => $label) {
                expect(is_scalar($label))->toBeTrue(
                    "{$type}.{$field}.{$value} must be a label, not geometry."
                );
            }
        }
    }
});

test('action modal options come from schema labels, not PDF geometry', function () {
    $config = app(SubmittalSchema::class)->actionFormConfig('rfsa');

    expect($config['fields']['approval']['options']['approved'])->toBe('Approved')
        ->and($config['fields']['approval']['options']['approved'])->toBeString()
        ->and($config['show_items'])->toBeFalse();

    $trConfig = app(SubmittalSchema::class)->actionFormConfig('tr');

    expect($trConfig['show_items'])->toBeTrue()
        ->and($trConfig['item_action_options']['A'])->toBe('Approved');
});
