<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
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

function trRecord(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()->where('type', 'tr')->where('number', $number)->where('revision', $revision)->firstOrFail();
}

test('guests are redirected from the submittals page', function () {
    $this->get('/submittals')->assertRedirect('/login');
});

test('submittals index redirects to the default submittal page', function () {
    $user = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->get('/submittals')->assertRedirect('/tr');
});

test('users without submittal permission cannot view the submittals page', function () {
    $this->actingAs(User::factory()->create(['company_id' => createTrCompany()->id]))->get('/tr')->assertForbidden();
});

test('users with submittal permission can view the submittals page', function () {
    $this->actingAs(createTrUser(['contractor_submittals_entry']))
        ->get('/tr')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('TR')
        ->assertSee('Transmittal')
        ->assertSee('Created By')
        ->assertSee('Actioned By')
        ->assertSee('submittalStatusLabel', false)
        ->assertSee('tr.display_number', false)
        ->assertSee('Un-action');
});

test('the tr action form is gated by action permission', function () {
    $this->actingAs(createTrUser(['contractor_submittals_entry']))
        ->get('/tr')
        ->assertOk()
        ->assertDontSee('tr-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = false', false);

    $this->actingAs(createTrUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/tr')
        ->assertOk()
        ->assertSee('tr-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = true', false);
});

test('granular submittal permissions control record and attachment flags', function () {
    Storage::fake('s3');
    $creator = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($creator)->postJson('/tr', trPayload())->assertCreated();

    $tr = trRecord();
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
    $user = createTrUser(['contractor_submittals_entry']);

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
    $user = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '00',
    ]))->assertCreated();

    $superseded = trRecord('001', '00');

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '01',
    ]))->assertCreated();

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '02',
        'revision_source_id' => $superseded->id,
    ]))->assertUnprocessable();

    expect(Submittal::query()->where('type', 'tr')->where('number', '001')->count())->toBe(2);
});

test('the latest tr revision can create the next revision', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '00',
    ]))->assertCreated();

    $latest = trRecord('001', '00');

    $this->actingAs($user)->postJson('/tr', trPayload([
        'tr_number' => '001',
        'revision' => '01',
        'revision_source_id' => $latest->id,
    ]))->assertCreated();

    expect(Submittal::query()->where('type', 'tr')->where('number', '001')->count())->toBe(2)
        ->and(trRecord('001', '01')->can_revise)->toBeTrue();
});

test('new tr forms default to the next tr number and current date', function () {
    Submittal::create([
        'type' => 'tr',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => submittalTemplateValues('tr'),
    ]);

    $this->actingAs(createTrUser(['contractor_submittals_entry']))
        ->get('/tr')
        ->assertOk()
        ->assertSee('window.submittalNextNumbers = {"tr":"002"}', false)
        ->assertSee('window.trCurrentDate = "'.now()->toDateString().'"', false);
});

test('tr validation errors include the invalid fields', function () {
    $user = createTrUser(['contractor_submittals_entry']);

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
        ->and(Permission::where('name', 'contractor_submittals_entry')->exists())->toBeTrue()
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

    $user = createTrUser(['contractor_submittals_entry']);
    $user->forceFill(['signature_path' => 'signatures/test/signature.png'])->save();
    Storage::disk('public')->put('signatures/test/signature.png', base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=='));

    $response = $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();

    $tr = trRecord();
    expect(count($tr->items))->toBe(1)
        ->and($tr->items[0]['type'])->toBe('SD')
        ->and($tr->items[0]['submitted_for'])->toBe('1')
        ->and($response->json('items.0.type'))->toBe('SD')
        ->and($response->json('items.0.submitted_for'))->toBe('1')
        ->and($response->json('tr_number'))->toBe('006');

    expect($response->json('attachments'))->toBeArray()
        ->and($response->json('attachments.0.description'))->toBe('TR-ARKAN-BP1-UP-2026-006');

    $this->actingAs($user)->getJson('/tr')->assertOk()
        ->assertJsonPath('data.0.attachments.0.description', 'TR-ARKAN-BP1-UP-2026-006')
        ->assertJsonPath('data.0.tr_number', '006')
        ->assertJsonPath('data.0.display_number', 'TR/ARKAN-BP1/UP/2026/006');

    $attachment = $tr->attachments()->sole();
    Storage::disk('s3')->assertExists($attachment->path);
    expect($attachment->path)->toBe('attachments/tr/TR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('TR-ARKAN-BP1-UP-2026-006')
        ->and($attachment->description_ar)->toBe('TR-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('a tr with a plain number generates a pdf named with the full numbering', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry']);
    $number = '007';

    $this->actingAs($user)
        ->postJson('/tr', trPayload(['tr_number' => $number]))
        ->assertCreated();

    $tr = trRecord($number);
    $attachment = $tr->attachments()->sole();
    $filename = 'TR-ARKAN-BP1-UP-2026-007';

    expect($tr->number)->toBe('007')
        ->and($attachment->path)->toBe("attachments/tr/{$filename}.pdf")
        ->and($attachment->description_en)->toBe($filename)
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');

    $this->actingAs($user)
        ->putJson("/tr/{$tr->id}", trPayload([
            'tr_number' => $number,
            'revision' => '01',
        ]))
        ->assertOk();

    $revised = $tr->attachments()->sole();

    expect($tr->attachments()->count())->toBe(1)
        ->and($revised->path)->toBe("attachments/tr/{$filename}-Rev-01.pdf")
        ->and($revised->description_en)->toBe("{$filename}-Rev-01");
});

test('updating a tr regenerates the pdf without creating duplicate generated attachments', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();
    $oldPath = $tr->attachments()->sole()->path;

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

    expect($tr->attachments()->count())->toBe(1)
        ->and($tr->fresh()->revision)->toBe('01')
        ->and($tr->fresh()->items[0]['type'])->toBe('SD')
        ->and($tr->fresh()->items[0]['submitted_for'])->toBe('2');

    $generatedAttachment = $tr->attachments()->sole();
    $newPath = $generatedAttachment->path;
    expect($oldPath)->toBe('attachments/tr/TR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($newPath)->toBe('attachments/tr/TR-ARKAN-BP1-UP-2026-006-Rev-01.pdf')
        ->and($generatedAttachment->description_en)->toBe('TR-ARKAN-BP1-UP-2026-006-Rev-01')
        ->and($generatedAttachment->description_ar)->toBe('TR-ARKAN-BP1-UP-2026-006-Rev-01');
    Storage::disk('s3')->assertMissing($oldPath);
    Storage::disk('s3')->assertExists($newPath);
});

test('a tr cannot have more than seven item rows', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry']);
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
    $user = createTrUser(['contractor_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();
    $path = $tr->attachments()->firstOrFail()->path;

    $this->actingAs($user)->deleteJson("/tr/{$tr->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'tr')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the tr index shows who created and who actioned the record', function () {
    Storage::fake('s3');
    $creator = createTrUser(['contractor_submittals_entry']);
    $approver = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($creator)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();

    expect($tr->created_by)->toBe($creator->id)
        ->and($tr->actioned_by)->toBeNull();

    $this->actingAs($creator)->getJson('/tr')->assertOk()
        ->assertJsonPath('data.0.creator.name', $creator->name)
        ->assertJsonPath('data.0.actioner', null)
        ->assertJsonPath('data.0.can_unaction', false);

    $this->actingAs($approver)->putJson("/tr/{$tr->id}", trPayload([
        'engineer_approval_comments' => 'Approved by engineer',
    ]))->assertOk();

    $tr->refresh();
    expect($tr->actioned_by)->toBe($approver->id)
        ->and($tr->actioned_at)->not->toBeNull();

    $list = $this->actingAs($approver)->getJson('/tr')->assertOk();
    $list->assertJsonPath('data.0.actioner.name', $approver->name);
    $list->assertJsonPath('data.0.can_action', false);
    $list->assertJsonPath('data.0.can_unaction', true);
    expect($list->json('data.0.actioned_at'))->not->toBeNull();
});

test('a user without approve_tr cannot action a tr', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();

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
    $user = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'engineer_approval_comments' => '',
    ]))->assertCreated();
    $tr = trRecord();
    expect($tr->actioned_by)->toBeNull();

    $response = $this->actingAs($user)
        ->putJson("/tr/{$tr->id}/action", ['engineer_approval_comments' => 'Approved by engineer'])
        ->assertOk();

    $tr->refresh();
    expect($tr->engineer_approval_comments)->toBe('Approved by engineer')
        ->and($tr->actioned_by)->toBe($user->id)
        ->and($tr->actioned_at)->not->toBeNull()
        ->and(count($tr->items))->toBe(1)
        ->and($response->json('actioner.name'))->toBe($user->name);

    $attachment = $tr->attachments()->sole();
    expect($attachment->path)->toBe('attachments/tr/TR-ARKAN-BP1-UP-2026-006.pdf');
});

test('a data-entry update by an approver does not take action', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload([
        'engineer_approval_comments' => '',
    ]))->assertCreated();
    $tr = trRecord();

    $payload = trPayload();
    unset($payload['engineer_approval_comments']);

    $this->actingAs($user)->putJson("/tr/{$tr->id}", $payload)->assertOk();

    $tr->refresh();
    expect($tr->actioned_by)->toBeNull()
        ->and($tr->actioned_at)->toBeNull();
});

test('a user without approve_tr cannot use the tr action endpoint', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();

    $this->actingAs($user)
        ->putJson("/tr/{$tr->id}/action", ['engineer_approval_comments' => 'Unauthorised'])
        ->assertForbidden();

    $tr->refresh();
    expect($tr->actioned_by)->toBeNull();
});

test('an approver can un-action an actioned tr and clear its action values', function () {
    Storage::fake('s3');
    $creator = createTrUser(['contractor_submittals_entry']);
    $approver = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($creator)->postJson('/tr', trPayload([
        'engineer_approval_comments' => '',
    ]))->assertCreated();

    $tr = trRecord();
    $itemId = $tr->items[0]['id'];

    $this->actingAs($approver)
        ->putJson("/tr/{$tr->id}/action", [
            'engineer_approval_comments' => 'Approved by engineer',
            'items' => [['id' => $itemId, 'action' => 'A']],
        ])
        ->assertOk();

    $tr->refresh();
    $path = $tr->attachments()->sole()->path;

    expect($tr->actioned_by)->toBe($approver->id)
        ->and($tr->items[0]['action'])->toBe('A');

    $response = $this->actingAs($approver)
        ->postJson("/tr/{$tr->id}/unaction")
        ->assertOk()
        ->assertJsonPath('actioned_by', null)
        ->assertJsonPath('actioned_at', null)
        ->assertJsonPath('can_action', true)
        ->assertJsonPath('can_unaction', false);

    $tr->refresh();

    expect($tr->actioned_by)->toBeNull()
        ->and($tr->actioned_at)->toBeNull()
        ->and((string) $tr->engineer_approval_comments)->toBe('')
        ->and($tr->items[0]['action'])->toBeNull()
        ->and($tr->attachments()->sole()->path)->toBe($path)
        ->and($response->json('can_update'))->toBeTrue();
});

test('a user without action permission cannot un-action a tr', function () {
    Storage::fake('s3');
    $creator = createTrUser(['contractor_submittals_entry']);
    $approver = createTrUser(['contractor_submittals_entry', 'action_submittals']);
    $viewer = createTrUser(['contractor_submittals_entry']);

    $this->actingAs($creator)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();

    $this->actingAs($approver)
        ->putJson("/tr/{$tr->id}/action", ['engineer_approval_comments' => 'Approved'])
        ->assertOk();

    $this->actingAs($viewer)
        ->postJson("/tr/{$tr->id}/unaction")
        ->assertForbidden();

    $tr->refresh();

    expect($tr->actioned_by)->toBe($approver->id)
        ->and($tr->actioned_at)->not->toBeNull();
});

test('an un-actioned tr cannot be un-actioned again', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();

    $this->actingAs($user)
        ->postJson("/tr/{$tr->id}/unaction")
        ->assertStatus(422);

    expect($tr->fresh()->actioned_at)->toBeNull();
});

test('a tr cannot be un-actioned more than 48 hours after being actioned', function () {
    Storage::fake('s3');
    $approver = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($approver)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();

    $this->actingAs($approver)
        ->putJson("/tr/{$tr->id}/action", ['engineer_approval_comments' => 'Approved'])
        ->assertOk();

    // Within 48 hours of the action the record can still be un-actioned.
    $this->travel(47)->hours();

    $this->actingAs($approver)->getJson('/tr')->assertOk()
        ->assertJsonPath('data.0.can_unaction', true);

    // After 48 hours the flag (and therefore the button) disappears and
    // the endpoint refuses.
    $this->travel(2)->hours();

    $this->actingAs($approver)->getJson('/tr')->assertOk()
        ->assertJsonPath('data.0.can_unaction', false);

    $this->actingAs($approver)
        ->postJson("/tr/{$tr->id}/unaction")
        ->assertStatus(422);

    expect($tr->fresh()->actioned_at)->not->toBeNull();
});

test('an approver can set the action of each saved tr item', function () {
    Storage::fake('s3');
    $creator = createTrUser(['contractor_submittals_entry']);
    $approver = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $items = [
        ['qty' => '2', 'reference' => 'DWG-01', 'item_seq' => '1', 'description' => 'First', 'type' => 'SD', 'submitted_for' => '1'],
        ['qty' => '1', 'reference' => 'DWG-02', 'item_seq' => '2', 'description' => 'Second', 'type' => 'TS', 'submitted_for' => '2'],
    ];

    $this->actingAs($creator)->postJson('/tr', trPayload(['items' => $items]))->assertCreated();
    $tr = trRecord();
    $saved = $tr->items;

    expect(collect($saved)->pluck('type')->all())->toBe(['SD', 'TS'])
        ->and(collect($saved)->pluck('submitted_for')->all())->toBe(['1', '2'])
        ->and(collect($saved)->pluck('action')->all())->toBe([null, null]);

    $response = $this->actingAs($approver)->putJson("/tr/{$tr->id}/action", [
        'engineer_approval_comments' => 'Reviewed',
        'items' => [
            ['id' => $saved[0]['id'], 'action' => 'A'],
            ['id' => $saved[1]['id'], 'action' => 'C'],
        ],
    ])->assertOk();

    $fresh = $tr->fresh();
    expect(collect($fresh->items)->pluck('action')->all())->toBe(['A', 'C'])
        ->and($fresh->actioned_by)->toBe($approver->id)
        ->and($fresh->actioned_at)->not->toBeNull()
        ->and($response->json('items.0.action'))->toBe('A');
});

test('an actioned tr cannot be edited through the data-entry endpoint', function () {
    Storage::fake('s3');
    $creator = createTrUser(['contractor_submittals_entry']);
    $approver = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($creator)->postJson('/tr', trPayload())->assertCreated();
    $tr = trRecord();
    $item = $tr->items[0];

    $actionResponse = $this->actingAs($approver)->putJson("/tr/{$tr->id}/action", [
        'engineer_approval_comments' => 'Approved by engineer',
        'items' => [['id' => $item['id'], 'action' => 'B']],
    ])->assertOk();

    expect($actionResponse->json('can_action'))->toBeFalse();

    $this->actingAs($approver)->putJson("/tr/{$tr->id}/action", [
        'engineer_approval_comments' => 'Changed again',
        'items' => [['id' => $item['id'], 'action' => 'A']],
    ])->assertUnprocessable();

    $payload = trPayload([
        'items' => [[
            'id' => $item['id'],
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
    expect($fresh->items[0]['action'])->toBe('B')
        ->and($fresh->items[0]['description'])->toBe($item['description'])
        ->and($fresh->engineer_approval_comments)->toBe('Approved by engineer')
        ->and($fresh->actioned_by)->toBe($approver->id);
});

test('the tr action endpoint rejects items from another tr', function () {
    Storage::fake('s3');
    $user = createTrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/tr', trPayload(['tr_number' => '001']))->assertCreated();
    $this->actingAs($user)->postJson('/tr', trPayload(['tr_number' => '002']))->assertCreated();

    $tr = trRecord('001');
    $foreignItem = trRecord('002')->items[0];

    $this->actingAs($user)
        ->putJson("/tr/{$tr->id}/action", [
            'engineer_approval_comments' => 'Reviewed',
            'items' => [['id' => $foreignItem['id'], 'action' => 'A']],
        ])
        ->assertStatus(422);

    expect($tr->fresh()->actioned_by)->toBeNull();
});
