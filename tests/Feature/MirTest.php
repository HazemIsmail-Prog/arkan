<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Storage;

function createMirCompany(): Company
{
    return Company::create([
        'name_en' => 'Test Company',
        'name_ar' => 'شركة الاختبار',
    ]);
}

function createMirUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createMirCompany()->id]);
    $permissions = collect($permissionNames)->map(function ($name) {
        return Permission::firstOrCreate([
            'name' => $name,
            'description_en' => $name,
            'description_ar' => $name,
        ]);
    });

    $user->permissions()->attach($permissions->pluck('id')->unique()->all());
    $user->clearCache();

    return $user;
}

function mirPayload(array $overrides = []): array
{
    return array_merge([
        'mir_number' => '006',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'material_description' => 'Steel reinforcement',
        'material_used_for' => 'Slab works',
        'approved_transmittal_no' => 'TR-001',
        'specification_reference' => 'SPEC-1',
        'tender_drawing_no' => 'DWG-1',
        'approved_shop_drawing_no' => 'SD-1',
        'item_total_qty_required' => '100 Tons',
        'preset_qty_delivered' => '20 Tons',
        'previous_qty_delivered' => '30 Tons',
        'total_qty_delivered_to_date' => '50 Tons',
        'attachment_reference' => 'CERT-01',
        'test_mill_certificates' => 'MILL-01',
        'copy_of_packing_list' => 'PL-01',
        'copy_of_purchase_order' => 'PO-01',
        'copy_of_invoice_customs' => 'INV-01',
        'other' => 'OTHER-01',
        'inspection_location' => 'Site 05-07',
        'inspection_date' => '2026-04-20',
        'engineer_approval_comments' => 'Reviewed',
    ], $overrides);
}

function mirRecord(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()->where('type', 'mir')->where('number', $number)->where('revision', $revision)->firstOrFail();
}

test('guests are redirected from the mir page', function () {
    $this->get('/submittals')->assertRedirect('/login');
});

test('users without mir permission cannot view the mir json list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createMirCompany()->id]))
        ->getJson('/mir')
        ->assertForbidden();
});

test('users with mir permission can view the submittals page', function () {
    $this->actingAs(createMirUser(['contractor_submittals_entry']))
        ->get('/mir')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('MIR')
        ->assertSee('Material Inspection Request');
});

test('the mir action form is gated by action permission', function () {
    $this->actingAs(createMirUser(['contractor_submittals_entry']))
        ->get('/mir')
        ->assertOk()
        ->assertDontSee('mir-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = false', false);

    $this->actingAs(createMirUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/mir')
        ->assertOk()
        ->assertSee('mir-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = true', false);
});

test('new mir forms default to the next mir number', function () {
    Submittal::create([
        'type' => 'mir',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => submittalTemplateValues('mir'),
    ]);

    $this->actingAs(createMirUser(['contractor_submittals_entry']))
        ->get('/mir')
        ->assertOk()
        ->assertSee('window.submittalNextNumbers = {"mir":"002"}', false);
});

test('mir validation errors include the invalid fields', function () {
    $user = createMirUser(['contractor_submittals_entry']);

    $this->actingAs($user)
        ->postJson('/mir', mirPayload([
            'mir_number' => '',
            'project_title' => '',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['mir_number', 'project_title']);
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

test('a mir can be created with a generated pdf attachment', function () {
    Storage::fake('s3');
    $user = createMirUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)->postJson('/mir', mirPayload())->assertCreated();

    $mir = mirRecord();
    expect($response->json('mir_number'))->toBe('006');

    $attachment = $mir->attachments()->sole();
    Storage::disk('s3')->assertExists($attachment->path);
    expect($attachment->path)->toBe('attachments/mir/MIR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('MIR-ARKAN-BP1-UP-2026-006')
        ->and($attachment->description_ar)->toBe('MIR-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('updating a mir regenerates the pdf without creating duplicate generated attachments', function () {
    Storage::fake('s3');
    $user = createMirUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/mir', mirPayload())->assertCreated();
    $mir = mirRecord();
    $oldPath = $mir->attachments()->sole()->path;

    $this->actingAs($user)->putJson("/mir/{$mir->id}", mirPayload([
        'revision' => '01',
        'engineer_approval_comments' => 'Revised review',
    ]))->assertOk();

    expect($mir->attachments()->count())->toBe(1)
        ->and($mir->fresh()->revision)->toBe('01');

    $generatedAttachment = $mir->attachments()->sole();
    $newPath = $generatedAttachment->path;
    expect($oldPath)->toBe('attachments/mir/MIR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($newPath)->toBe('attachments/mir/MIR-ARKAN-BP1-UP-2026-006-Rev-01.pdf')
        ->and($generatedAttachment->description_en)->toBe('MIR-ARKAN-BP1-UP-2026-006-Rev-01')
        ->and($generatedAttachment->description_ar)->toBe('MIR-ARKAN-BP1-UP-2026-006-Rev-01');
    Storage::disk('s3')->assertMissing($oldPath);
    Storage::disk('s3')->assertExists($newPath);
});

test('deleting a mir removes its attachments from storage', function () {
    Storage::fake('s3');
    $user = createMirUser(['contractor_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/mir', mirPayload())->assertCreated();
    $mir = mirRecord();
    $path = $mir->attachments()->firstOrFail()->path;

    $this->actingAs($user)->deleteJson("/mir/{$mir->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'mir')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the mir action endpoint validates only the action fields', function () {
    Storage::fake('s3');
    $user = createMirUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/mir', mirPayload([
        'engineer_approval_comments' => '',
    ]))->assertCreated();
    $mir = mirRecord();

    $response = $this->actingAs($user)
        ->putJson("/mir/{$mir->id}/action", ['engineer_approval_comments' => 'Approved by engineer'])
        ->assertOk();

    $mir->refresh();
    expect($mir->engineer_approval_comments)->toBe('Approved by engineer')
        ->and($mir->actioned_by)->toBe($user->id)
        ->and($mir->actioned_at)->not->toBeNull()
        ->and($response->json('actioner.name'))->toBe($user->name);
});

test('an actioned mir cannot be edited through the data-entry endpoint', function () {
    Storage::fake('s3');
    $user = createMirUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/mir', mirPayload([
        'engineer_approval_comments' => '',
    ]))->assertCreated();
    $mir = mirRecord();

    $actionResponse = $this->actingAs($user)
        ->putJson("/mir/{$mir->id}/action", ['engineer_approval_comments' => 'Approved by engineer'])
        ->assertOk();

    expect($actionResponse->json('can_action'))->toBeFalse();

    $this->actingAs($user)
        ->putJson("/mir/{$mir->id}/action", ['engineer_approval_comments' => 'Changed again'])
        ->assertUnprocessable();

    $this->actingAs($user)->putJson("/mir/{$mir->id}", mirPayload([
        'material_description' => 'Updated after action',
    ]))->assertUnprocessable();

    expect($mir->fresh()->material_description)->toBe('Steel reinforcement')
        ->and($mir->fresh()->actioned_by)->toBe($user->id);
});
