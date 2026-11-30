<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Tr;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Storage;

function createTrCompany(): Company
{
    return Company::create([
        'name_en' => 'Test Company',
        'name_ar' => 'شركة الاختبار',
    ]);
}

function createTrUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createTrCompany()->id]);
    $permissions = collect($permissionNames)->map(function ($name) {
        return Permission::firstOrCreate(
            ['name' => $name],
            ['description_en' => $name, 'description_ar' => $name]
        );
    });

    $user->permissions()->attach($permissions->pluck('id')->unique()->all());
    $user->clearCache();

    return $user;
}

function trPayload(array $overrides = []): array
{
    return array_merge([
        'tr_number' => '006',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'consultant' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'engineer_approval_comments' => 'Reviewed',
        'items' => [
            [
                'qty' => '2',
                'reference' => 'DWG-01',
                'item_seq' => '1',
                'description' => 'Shop drawing',
                'type' => 'SD',
                'submitted_for' => '1',
                'action' => 'A',
            ],
        ],
    ], $overrides);
}

test('guests are redirected from the submittals page', function () {
    $this->get('/submittals')->assertRedirect('/login');
});

test('legacy submittal page urls redirect to submittals', function () {
    $user = createTrUser(['entry_submittals']);

    foreach (['tr', 'ir', 'rfssa', 'rfsa', 'mir'] as $type) {
        $this->actingAs($user)->get('/'.$type)->assertRedirect('/submittals');
    }
});

test('users without submittal permission cannot view the submittals page', function () {
    $this->actingAs(User::factory()->create(['company_id' => createTrCompany()->id]))->get('/submittals')->assertForbidden();
});

test('users with submittal permission can view the submittals page', function () {
    $this->actingAs(createTrUser(['entry_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('TR')
        ->assertSee('Transmittal')
        ->assertSee('Created By')
        ->assertSee('Actioned By');
});

test('the tr action form is gated by action permission', function () {
    $this->actingAs(createTrUser(['entry_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertDontSee('tr-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = false', false);

    $this->actingAs(createTrUser(['entry_submittals', 'action_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertSee('tr-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = true', false);
});

test('granular submittal permissions control record and attachment flags', function () {
    Storage::fake('s3');
    $creator = createTrUser(['entry_submittals']);

    $this->actingAs($creator)->postJson('/tr', trPayload())->assertCreated();

    $tr = Tr::firstOrFail();
    $cases = [
        ['view_all_submittals', [
            'can_update' => false,
            'can_action' => false,
            'can_delete' => false,
            'can_view_attachment' => false,
            'can_create_attachment' => false,
            'can_update_attachment' => false,
            'can_delete_attachment' => false,
        ]],
        ['view_all_submittals_attachments', [
            'can_view_attachment' => true,
            'can_create_attachment' => false,
            'can_update_attachment' => false,
            'can_delete_attachment' => false,
        ]],
        ['create_submittals_attachments', [
            'can_view_attachment' => true,
            'can_create_attachment' => true,
            'can_update_attachment' => false,
            'can_delete_attachment' => false,
        ]],
        ['update_submittal_attachments', [
            'can_view_attachment' => true,
            'can_create_attachment' => false,
            'can_update_attachment' => true,
            'can_delete_attachment' => false,
        ]],
        ['delete_submittal_attachments', [
            'can_view_attachment' => true,
            'can_create_attachment' => false,
            'can_update_attachment' => false,
            'can_delete_attachment' => true,
        ]],
    ];

    foreach ($cases as [$permission, $expected]) {
        $user = createTrUser([$permission]);
        $record = $this->actingAs($user)
            ->getJson('/tr')
            ->assertOk()
            ->json('data.0');

        foreach ($expected as $field => $value) {
            expect($record[$field])->toBe($value);
        }
    }

    expect($tr->exists())->toBeTrue();
});

test('only the latest tr revision can be revised', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '00',
    ]))->assertCreated();

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '01',
    ]))->assertCreated();

    $records = collect($this->actingAs($user)
        ->getJson('/tr?per_page=100')
        ->assertOk()
        ->json('data'))
        ->keyBy('revision');

    expect($records['00']['can_revise'])->toBeFalse()
        ->and($records['01']['can_revise'])->toBeTrue();
});

test('a superseded tr revision cannot be used as a revision source', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '00',
    ]))->assertCreated();

    $superseded = Tr::where('revision', '00')->firstOrFail();

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '01',
    ]))->assertCreated();

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '02',
        'revision_source_id' => $superseded->id,
    ]))->assertUnprocessable();

    expect(Tr::where('tr_number', '001')->count())->toBe(2);
});

test('the latest tr revision can create the next revision', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '00',
    ]))->assertCreated();

    $latest = Tr::where('revision', '00')->firstOrFail();

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '01',
        'revision_source_id' => $latest->id,
    ]))->assertCreated();

    expect(Tr::where('tr_number', '001')->count())->toBe(2)
        ->and(Tr::where('revision', '01')->firstOrFail()->can_revise)->toBeTrue();
});

test('new tr forms default to the next tr number and current date', function () {
    Tr::create([
        'tr_number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
    ]);

    $this->actingAs(createTrUser(['entry_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertSee('window.trNextNumber = "002"', false)
        ->assertSee('window.trCurrentDate = "'.now()->toDateString().'"', false);
});

test('tr validation errors include the invalid fields', function () {
    $user = createTrUser(['entry_submittals']);

    $this->actingAs($user)
        ->postJson('/tr', trPayload([
            'tr_number' => '',
            'project_title' => '',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['tr_number', 'project_title']);
});

test('the global submittal permissions are seeded', function () {
    $this->seed(PermissionSeeder::class);

    expect(Permission::where('name', 'view_all_submittals')->exists())->toBeTrue()
        ->and(Permission::where('name', 'entry_submittals')->exists())->toBeTrue()
        ->and(Permission::where('name', 'action_submittals')->exists())->toBeTrue()
        ->and(Permission::where('name', 'delete_submittals')->exists())->toBeTrue()
        ->and(Permission::where('name', 'view_all_submittals_attachments')->exists())->toBeTrue()
        ->and(Permission::where('name', 'create_submittals_attachments')->exists())->toBeTrue()
        ->and(Permission::where('name', 'update_submittal_attachments')->exists())->toBeTrue()
        ->and(Permission::where('name', 'delete_submittal_attachments')->exists())->toBeTrue();
});

test('a tr can be created with items and a generated pdf attachment', function () {
    Storage::fake('s3');
    Storage::fake('public');

    $user = createTrUser(['entry_submittals']);
    $user->forceFill(['signature_path' => 'signatures/test/signature.png'])->save();
    Storage::disk('public')->put('signatures/test/signature.png', base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=='));

    $response = $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();

    $tr = Tr::firstOrFail();
    expect($tr->items()->count())->toBe(1)
        ->and($tr->items()->firstOrFail()->type)->toBe('SD')
        ->and($tr->items()->firstOrFail()->submitted_for)->toBe('1')
        ->and($response->json('items.0.type'))->toBe('SD')
        ->and($response->json('items.0.submitted_for'))->toBe('1')
        ->and($response->json('tr_number'))->toBe('006');

    expect($response->json('attachments'))->toBeArray()
        ->and($response->json('attachments.0.description'))->toBe('TR-006-Rev-00');

    $this->actingAs($user)->getJson('/tr')->assertOk()
        ->assertJsonPath('data.0.attachments.0.description', 'TR-006-Rev-00');

    $attachment = $tr->attachments()->where('is_generated', true)->firstOrFail();
    Storage::disk('s3')->assertExists($attachment->path);
    expect($attachment->path)->toBe('attachments/tr/TR-006-Rev-00.pdf')
        ->and($attachment->description_en)->toBe('TR-006-Rev-00')
        ->and($attachment->description_ar)->toBe('TR-006-Rev-00')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('updating a tr regenerates the pdf without creating duplicate generated attachments', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = Tr::firstOrFail();
    $oldPath = $tr->attachments()->where('is_generated', true)->firstOrFail()->path;

    $this->actingAs($user)->putJson("/tr/{$tr->id}", trPayload([
        'revision' => '01',
        'items' => [
            [
                'qty' => '1',
                'reference' => 'DWG-02',
                'item_seq' => '1',
                'description' => 'Revised drawing',
                'type' => 'SD',
                'submitted_for' => '2',
                'action' => 'B',
            ],
        ],
    ]))->assertOk();

    expect($tr->attachments()->where('is_generated', true)->count())->toBe(1)
        ->and($tr->fresh()->revision)->toBe('01')
        ->and($tr->fresh()->items()->firstOrFail()->type)->toBe('SD')
        ->and($tr->fresh()->items()->firstOrFail()->submitted_for)->toBe('2');

    $generatedAttachment = $tr->attachments()->where('is_generated', true)->firstOrFail();
    $newPath = $generatedAttachment->path;
    expect($oldPath)->toBe('attachments/tr/TR-006-Rev-00.pdf')
        ->and($newPath)->toBe('attachments/tr/TR-006-Rev-01.pdf')
        ->and($generatedAttachment->description_en)->toBe('TR-006-Rev-01')
        ->and($generatedAttachment->description_ar)->toBe('TR-006-Rev-01');
    Storage::disk('s3')->assertMissing($oldPath);
    Storage::disk('s3')->assertExists($newPath);
});

test('a tr cannot have more than seven item rows', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals']);
    $items = array_fill(0, 8, [
        'qty' => '1',
        'description' => 'Item',
        'type' => 'SD',
        'submitted_for' => '1',
        'action' => 'A',
    ]);

    $this->actingAs($user)->postJson('/tr', trPayload(['items' => $items]))->assertStatus(422);
});

test('deleting a tr removes its attachments from storage', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals', 'delete_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = Tr::firstOrFail();
    $path = $tr->attachments()->firstOrFail()->path;

    $this->actingAs($user)->deleteJson("/tr/{$tr->id}")->assertNoContent();

    expect(Tr::count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the tr index shows who created and who actioned the record', function () {
    Storage::fake('s3');
    $creator = createTrUser(['entry_submittals']);
    $approver = createTrUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($creator)->postJson('/tr', trPayload())->assertCreated();
    $tr = Tr::firstOrFail();

    expect($tr->created_by)->toBe($creator->id)
        ->and($tr->actioned_by)->toBeNull();

    $this->actingAs($creator)->getJson('/tr')->assertOk()
        ->assertJsonPath('data.0.creator.name', $creator->name)
        ->assertJsonPath('data.0.actioner', null);

    $this->actingAs($approver)->putJson("/tr/{$tr->id}", trPayload([
        'engineer_approval_comments' => 'Approved by engineer',
    ]))->assertOk();

    $tr->refresh();
    expect($tr->actioned_by)->toBe($approver->id)
        ->and($tr->actioned_at)->not->toBeNull();

    $list = $this->actingAs($approver)->getJson('/tr')->assertOk();
    $list->assertJsonPath('data.0.actioner.name', $approver->name);
    expect($list->json('data.0.actioned_at'))->not->toBeNull();
});

test('a user without approve_tr cannot action a tr', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = Tr::firstOrFail();

    $this->actingAs($user)->putJson("/tr/{$tr->id}", trPayload([
        'engineer_approval_comments' => 'Unauthorised approval',
    ]))->assertOk();

    $tr->refresh();
    expect($tr->engineer_approval_comments)->toBe('Unauthorised approval')
        ->and($tr->actioned_by)->toBeNull()
        ->and($tr->actioned_at)->toBeNull();
});

test('the tr action endpoint actions a record without the data-entry fields', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'engineer_approval_comments' => '',
    ]))->assertCreated();
    $tr = Tr::firstOrFail();
    expect($tr->actioned_by)->toBeNull();

    $response = $this->actingAs($user)
        ->putJson("/tr/{$tr->id}/action", ['engineer_approval_comments' => 'Approved by engineer'])
        ->assertOk();

    $tr->refresh();
    expect($tr->engineer_approval_comments)->toBe('Approved by engineer')
        ->and($tr->actioned_by)->toBe($user->id)
        ->and($tr->actioned_at)->not->toBeNull()
        ->and($tr->items()->count())->toBe(1)
        ->and($response->json('actioner.name'))->toBe($user->name);

    $attachment = $tr->attachments()->where('is_generated', true)->firstOrFail();
    expect($attachment->path)->toBe('attachments/tr/TR-006-Rev-00.pdf');
});

test('a data-entry update by an approver does not take action', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'engineer_approval_comments' => '',
    ]))->assertCreated();
    $tr = Tr::firstOrFail();

    $payload = trPayload();
    unset($payload['engineer_approval_comments']);

    $this->actingAs($user)->putJson("/tr/{$tr->id}", $payload)->assertOk();

    $tr->refresh();
    expect($tr->actioned_by)->toBeNull()
        ->and($tr->actioned_at)->toBeNull();
});

test('a user without approve_tr cannot use the tr action endpoint', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = Tr::firstOrFail();

    $this->actingAs($user)
        ->putJson("/tr/{$tr->id}/action", ['engineer_approval_comments' => 'Unauthorised'])
        ->assertForbidden();

    $tr->refresh();
    expect($tr->actioned_by)->toBeNull();
});

test('an approver can set the action of each saved tr item', function () {
    Storage::fake('s3');
    $creator = createTrUser(['entry_submittals']);
    $approver = createTrUser(['entry_submittals', 'action_submittals']);

    $items = [
        ['qty' => '2', 'reference' => 'DWG-01', 'item_seq' => '1', 'description' => 'First', 'type' => 'SD', 'submitted_for' => '1'],
        ['qty' => '1', 'reference' => 'DWG-02', 'item_seq' => '2', 'description' => 'Second', 'type' => 'TS', 'submitted_for' => '2'],
    ];

    $this->actingAs($creator)->postJson('/tr', trPayload(['items' => $items]))->assertCreated();
    $tr = Tr::firstOrFail();
    $saved = $tr->items()->orderBy('sort_order')->get();

    expect($saved->pluck('type')->all())->toBe(['SD', 'TS'])
        ->and($saved->pluck('submitted_for')->all())->toBe(['1', '2'])
        ->and($saved->pluck('action')->all())->toBe([null, null]);

    $response = $this->actingAs($approver)->putJson("/tr/{$tr->id}/action", [
        'engineer_approval_comments' => 'Reviewed',
        'items' => [
            ['id' => $saved[0]->id, 'action' => 'A'],
            ['id' => $saved[1]->id, 'action' => 'C'],
        ],
    ])->assertOk();

    $fresh = $tr->fresh();
    expect($fresh->items()->orderBy('sort_order')->get()->pluck('action')->all())->toBe(['A', 'C'])
        ->and($fresh->actioned_by)->toBe($approver->id)
        ->and($fresh->actioned_at)->not->toBeNull()
        ->and($response->json('items.0.action'))->toBe('A');
});

test('an actioned tr cannot be edited through the data-entry endpoint', function () {
    Storage::fake('s3');
    $creator = createTrUser(['entry_submittals']);
    $approver = createTrUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($creator)->postJson('/tr', trPayload())->assertCreated();
    $tr = Tr::firstOrFail();
    $item = $tr->items()->firstOrFail();

    $actionResponse = $this->actingAs($approver)->putJson("/tr/{$tr->id}/action", [
        'engineer_approval_comments' => 'Approved by engineer',
        'items' => [['id' => $item->id, 'action' => 'B']],
    ])->assertOk();

    expect($actionResponse->json('can_action'))->toBeFalse();

    $this->actingAs($approver)->putJson("/tr/{$tr->id}/action", [
        'engineer_approval_comments' => 'Changed again',
        'items' => [['id' => $item->id, 'action' => 'A']],
    ])->assertUnprocessable();

    $payload = trPayload([
        'items' => [[
            'id' => $item->id,
            'qty' => '2',
            'reference' => 'DWG-01',
            'item_seq' => '1',
            'description' => 'Updated by contractor',
            'type' => 'SD',
            'submitted_for' => '1',
        ]],
    ]);
    unset($payload['engineer_approval_comments']);

    $this->actingAs($creator)->putJson("/tr/{$tr->id}", $payload)->assertUnprocessable();

    $fresh = $tr->fresh();
    expect($fresh->items()->firstOrFail()->action)->toBe('B')
        ->and($fresh->items()->firstOrFail()->description)->toBe($item->description)
        ->and($fresh->engineer_approval_comments)->toBe('Approved by engineer')
        ->and($fresh->actioned_by)->toBe($approver->id);
});

test('the tr action endpoint rejects items from another tr', function () {
    Storage::fake('s3');
    $user = createTrUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload(['tr_number' => '001']))->assertCreated();
    $this->actingAs($user)->postJson('/tr', trPayload(['tr_number' => '002']))->assertCreated();

    $tr = Tr::where('tr_number', '001')->firstOrFail();
    $foreignItem = Tr::where('tr_number', '002')->firstOrFail()->items()->firstOrFail();

    $this->actingAs($user)
        ->putJson("/tr/{$tr->id}/action", [
            'engineer_approval_comments' => 'Reviewed',
            'items' => [['id' => $foreignItem->id, 'action' => 'A']],
        ])
        ->assertStatus(422);

    expect($tr->fresh()->actioned_by)->toBeNull();
});
