<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use App\Services\Submittals\SubmittalPayload;
use App\Support\SubmittalPermission;
use App\Support\SubmittalSchema;
use Illuminate\Http\Request;

function submittalPayloadUser(array $permissionNames): User
{
    $user = User::factory()->create([
        'company_id' => Company::create([
            'name_en' => 'Payload Co',
            'name_ar' => 'Payload Co',
        ])->id,
    ]);

    $permissions = collect($permissionNames)->map(fn (string $name): Permission => Permission::firstOrCreate(
        ['name' => $name],
        ['description_en' => $name, 'description_ar' => $name]
    ));

    $user->permissions()->attach($permissions->pluck('id')->all());
    $user->clearCache();

    return $user;
}

function submittalPayloadRequest(string $uri, string $method, array $data, User $user): Request
{
    $request = Request::create($uri, $method, $data);
    $request->setUserResolver(fn (): User => $user);

    return $request;
}

function submittalPayloadTrRecord(User $user): Submittal
{
    return Submittal::create([
        'type' => 'tr',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'created_by' => $user->id,
        'template_data' => array_merge(submittalTemplateValues('tr'), [
            'project_title' => 'Project',
            'engineer_approval_comments' => 'Reviewed',
            'items' => [[
                'id' => 'item-1',
                'sort_order' => 1,
                'qty' => '2',
                'reference' => 'DWG-01',
                'item_seq' => '1',
                'description' => 'Shop drawing',
                'type' => 'SD',
                'submitted_for' => '1',
                'action' => null,
            ]],
        ]),
    ]);
}

test('create payloads are flat and never stamped as actioned', function () {
    $user = submittalPayloadUser([SubmittalPermission::CONTRACTOR_ENTRY]);
    $request = submittalPayloadRequest('/tr', 'POST', [
        'tr_number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Project',
        'consultant' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'items' => [[
            'qty' => '2',
            'reference' => 'DWG-01',
            'item_seq' => '1',
            'description' => 'Shop drawing',
            'type' => 'SD',
            'submitted_for' => '1',
        ]],
    ], $user);

    $definition = app(SubmittalSchema::class)->definition('tr');
    $attributes = app(SubmittalPayload::class)->forCreate($request, $definition);

    expect($attributes)->toHaveKeys([
        'type', 'number', 'revision', 'date', 'template_data', 'created_by',
    ]);

    expect($attributes['template_data'])->toHaveKeys([
        'project_title', 'consultant', 'contract_no', 'contractor', 'items',
    ]);

    expect($attributes['template_data']['items'][0])->toHaveKeys([
        'id', 'sort_order', 'qty', 'reference', 'item_seq', 'description', 'type', 'submitted_for', 'action',
    ]);

    expect($attributes['template_data']['items'][0]['action'])->toBeNull()
        ->and(array_key_exists('actioned_by', $attributes))->toBeFalse()
        ->and(array_key_exists('actioned_at', $attributes))->toBeFalse();
});

test('action payloads preserve entry data and stamp a real item action change', function () {
    $approver = submittalPayloadUser([
        SubmittalPermission::CONTRACTOR_ENTRY,
        SubmittalPermission::ACTION,
    ]);
    $record = submittalPayloadTrRecord($approver);

    $request = submittalPayloadRequest("/tr/{$record->id}/action", 'PUT', [
        'engineer_approval_comments' => 'Reviewed',
        'items' => [[
            'id' => 'item-1',
            'action' => 'A',
        ]],
    ], $approver);

    $definition = app(SubmittalSchema::class)->definition('tr');
    $attributes = app(SubmittalPayload::class)->forAction($request, $definition, $record);

    expect($attributes['template_data']['project_title'])->toBe('Project')
        ->and($attributes['template_data']['items'][0]['qty'])->toBe('2')
        ->and($attributes['template_data']['items'][0]['action'])->toBe('A')
        ->and($attributes['actioned_by'])->toBe($approver->id)
        ->and($attributes['actioned_at'])->not->toBeNull();
});
