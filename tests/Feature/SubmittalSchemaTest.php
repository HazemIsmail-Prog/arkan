<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\User;
use App\Support\SubmittalDefinition;
use App\Support\SubmittalPermission;
use App\Support\SubmittalSchema;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Storage;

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

test('contract number defaults to 2401260 for every submittal type', function () {
    foreach (array_keys(config('submittals', [])) as $type) {
        // HSE identifies the project by Project No. instead of Contract No.
        if ($type === 'hse') {
            continue;
        }

        $defaults = app(SubmittalSchema::class)->templateDefaults($type);

        expect($defaults['contract_no'] ?? null)->toBe('2401260', $type);
    }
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

function entrySplitUser(array $permissionNames): User
{
    $user = User::factory()->create([
        'company_id' => Company::create([
            'name_en' => 'Entry Split Co',
            'name_ar' => 'شركة',
        ])->id,
    ]);
    $permissions = collect($permissionNames)->map(fn (string $name): Permission => Permission::firstOrCreate(
        ['name' => $name],
        ['description_en' => $name, 'description_ar' => $name]
    ));

    $user->permissions()->attach($permissions->pluck('id')->unique()->all());
    $user->clearCache();

    return $user;
}

test('entry permissions are mapped per family', function () {
    foreach (['tr', 'ir', 'rfssa', 'rfsa', 'mir', 'dr', 'ot', 'cpa', 'hse'] as $type) {
        expect(SubmittalPermission::entryFor($type))->toBe(SubmittalPermission::CONTRACTOR_ENTRY);
    }

    foreach (['ncr', 'svn'] as $type) {
        expect(SubmittalPermission::entryFor($type))->toBe(SubmittalPermission::CONSULTANT_ENTRY);
    }
});

test('contractor entry cannot create consultant submittals and vice versa', function () {
    Storage::fake('s3');

    $contractor = entrySplitUser(['contractor_submittals_entry', 'view_all_submittals']);
    $consultant = entrySplitUser(['consultant_submittals_entry', 'view_all_submittals']);

    $ncrPayload = [
        'ncr_number' => '001',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'contract_no' => 'CTR-1',
        'engineer' => 'Pace',
        'contractor' => 'Unipiles',
        'subject' => 'Non-conforming concrete',
        'area' => 'Zone A',
        'reference' => 'ITP-12',
        'action_taken' => 'partially',
        'contractor_response' => 'Repair completed and re-inspected.',
        'engineer_comments' => 'Accepted after re-inspection.',
        'description' => 'Concrete cover below the approved tolerance.',
    ];

    $this->actingAs($contractor)->postJson('/ncr', $ncrPayload)->assertForbidden();
    $this->actingAs($consultant)->postJson('/ncr', $ncrPayload)->assertCreated();

    $this->actingAs($consultant)->postJson('/tr', [
        'tr_number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'consultant' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'items' => [['qty' => '1', 'reference' => 'DWG-01', 'type' => 'SD', 'submitted_for' => '1', 'description' => 'Item']],
    ])->assertForbidden();
});

test('the retired entry permission no longer grants entry', function () {
    Storage::fake('s3');

    $legacy = entrySplitUser(['entry_submittals', 'view_all_submittals']);

    $this->actingAs($legacy)->postJson('/tr', [
        'tr_number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'consultant' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'items' => [['qty' => '1', 'reference' => 'DWG-01', 'type' => 'SD', 'submitted_for' => '1', 'description' => 'Item']],
    ])->assertForbidden();
});

test('seeding migrates legacy entry holders to both family permissions and removes the old permission', function () {
    $user = entrySplitUser(['entry_submittals']);

    $this->seed(PermissionSeeder::class);

    $user->clearCache();

    expect($user->fresh()->hasPermissionTo('contractor_submittals_entry'))->toBeTrue()
        ->and($user->fresh()->hasPermissionTo('consultant_submittals_entry'))->toBeTrue()
        ->and($user->fresh()->hasPermissionTo('entry_submittals'))->toBeFalse()
        ->and(Permission::where('name', 'entry_submittals')->exists())->toBeFalse()
        ->and(Permission::where('description_en', 'Submittals Entry')->exists())->toBeFalse()
        ->and(Permission::where('description_en', 'Contractor Submittals Entry')->exists())->toBeTrue()
        ->and(Permission::where('description_en', 'Consultant Submittals Entry')->exists())->toBeTrue();
});
