<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use App\Support\SubmittalSchema;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Storage;

function createIrCompany(): Company
{
    return Company::create([
        'name_en' => 'Test Company',
        'name_ar' => 'شركة الاختبار',
    ]);
}

function createIrUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createIrCompany()->id]);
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

function irPayload(array $overrides = []): array
{
    return array_merge([
        'ir_number' => '006',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'inspection_time_hour' => '09',
        'inspection_time_minute' => '30',
        'inspection_date' => '2026-04-20',
        'description' => 'Fire fighting inspection',
        'attachment_reference' => 'DWG-01',
        'ir_no_electrical' => '001',
        'ir_no_ff_ph' => '002',
        'ir_no_hvac' => '003',
        'ir_no_special_roofing' => '004',
        'ir_no_other_work' => '005',
        'approval' => null,
        'engineer_comments' => 'Reviewed',
    ], $overrides);
}

function irRecord(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()->where('type', 'ir')->where('number', $number)->where('revision', $revision)->firstOrFail();
}

test('guests are redirected from the ir page', function () {
    $this->get('/submittals')->assertRedirect('/login');
});

test('users without ir permission cannot view the ir json list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createIrCompany()->id]))
        ->getJson('/ir')
        ->assertForbidden();
});

test('users with ir permission can view the submittals page', function () {
    $this->actingAs(createIrUser(['contractor_submittals_entry']))
        ->get('/ir')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('IR')
        ->assertSee('Inspection Request')
        ->assertSee('submittalStatusLabel', false);
});

test('the ir action form is gated by action permission', function () {
    $this->actingAs(createIrUser(['contractor_submittals_entry']))
        ->get('/ir')
        ->assertOk()
        ->assertDontSee('ir-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = false', false);

    $this->actingAs(createIrUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/ir')
        ->assertOk()
        ->assertSee('ir-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = true', false);
});

test('the ir approval selector is shown to approvers', function () {
    $this->actingAs(createIrUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/ir')
        ->assertOk()
        ->assertSee('Select approval');
});

test('new ir forms default to the next ir number', function () {
    Submittal::create([
        'type' => 'ir',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => submittalTemplateValues('ir'),
    ]);

    $this->actingAs(createIrUser(['contractor_submittals_entry']))
        ->get('/ir')
        ->assertOk()
        ->assertSee('window.submittalNextNumbers = {"ir":"002"}', false);
});

test('ir validation errors include the invalid fields', function () {
    $user = createIrUser(['contractor_submittals_entry']);

    $this->actingAs($user)
        ->postJson('/ir', irPayload([
            'ir_number' => '',
            'project_title' => '',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['ir_number', 'project_title']);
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

test('an approver can set the ir approval', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry', 'action_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/ir', irPayload(['approval' => 'approved_as_noted']))
        ->assertCreated();

    expect($response->json('approval'))->toBe('approved_as_noted')
        ->and(irRecord()->approval)->toBe('approved_as_noted');
});

test('a user without approve_ir cannot set the ir approval', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/ir', irPayload(['approval' => 'approved']))
        ->assertCreated();

    expect($response->json('approval'))->toBeNull()
        ->and(irRecord()->approval)->toBeNull();
});

test('an ir can be created with a generated pdf attachment', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)->postJson('/ir', irPayload())->assertCreated();

    $ir = irRecord();
    expect($response->json('ir_number'))->toBe('006');

    $attachment = $ir->attachments()->sole();
    Storage::disk('s3')->assertExists($attachment->path);
    expect($attachment->path)->toBe('attachments/ir/IR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('IR-ARKAN-BP1-UP-2026-006')
        ->and($attachment->description_ar)->toBe('IR-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('updating an ir regenerates the pdf without creating duplicate generated attachments', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/ir', irPayload())->assertCreated();
    $ir = irRecord();
    $oldPath = $ir->attachments()->sole()->path;

    $this->actingAs($user)->putJson("/ir/{$ir->id}", irPayload([
        'revision' => '01',
        'description' => 'Revised inspection',
    ]))->assertOk();

    expect($ir->attachments()->count())->toBe(1)
        ->and($ir->fresh()->revision)->toBe('01');

    $generatedAttachment = $ir->attachments()->sole();
    $newPath = $generatedAttachment->path;
    expect($oldPath)->toBe('attachments/ir/IR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($newPath)->toBe('attachments/ir/IR-ARKAN-BP1-UP-2026-006-Rev-01.pdf')
        ->and($generatedAttachment->description_en)->toBe('IR-ARKAN-BP1-UP-2026-006-Rev-01')
        ->and($generatedAttachment->description_ar)->toBe('IR-ARKAN-BP1-UP-2026-006-Rev-01');
    Storage::disk('s3')->assertMissing($oldPath);
    Storage::disk('s3')->assertExists($newPath);
});

test('deleting an ir removes its attachments from storage', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/ir', irPayload())->assertCreated();
    $ir = irRecord();
    $path = $ir->attachments()->firstOrFail()->path;

    $this->actingAs($user)->deleteJson("/ir/{$ir->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'ir')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the ir index shows who created and who actioned the record', function () {
    Storage::fake('s3');
    $creator = createIrUser(['contractor_submittals_entry']);
    $approver = createIrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($creator)->postJson('/ir', irPayload())->assertCreated();
    $ir = irRecord();

    expect($ir->created_by)->toBe($creator->id)
        ->and($ir->actioned_by)->toBeNull();

    $this->actingAs($creator)->getJson('/ir')->assertOk()
        ->assertJsonPath('data.0.creator.name', $creator->name)
        ->assertJsonPath('data.0.actioner', null);

    $this->actingAs($approver)->putJson("/ir/{$ir->id}", irPayload([
        'approval' => 'approved',
    ]))->assertOk();

    $ir->refresh();
    expect($ir->actioned_by)->toBe($approver->id)
        ->and($ir->actioned_at)->not->toBeNull();

    $list = $this->actingAs($approver)->getJson('/ir')->assertOk();
    $list->assertJsonPath('data.0.actioner.name', $approver->name);
    expect($list->json('data.0.actioned_at'))->not->toBeNull();
});

test('the ir action endpoint validates only the action fields', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/ir', irPayload(['approval' => null]))->assertCreated();
    $ir = irRecord();

    $response = $this->actingAs($user)
        ->putJson("/ir/{$ir->id}/action", ['approval' => 'approved'])
        ->assertOk();

    $ir->refresh();
    expect($ir->approval)->toBe('approved')
        ->and($ir->actioned_by)->toBe($user->id)
        ->and($ir->actioned_at)->not->toBeNull()
        ->and($response->json('actioner.name'))->toBe($user->name);

    $attachment = $ir->attachments()->sole();
    expect($attachment->path)->toBe('attachments/ir/IR-ARKAN-BP1-UP-2026-006.pdf');
});

test('a user without approve_ir cannot use the ir action endpoint', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/ir', irPayload())->assertCreated();
    $ir = irRecord();

    $this->actingAs($user)
        ->putJson("/ir/{$ir->id}/action", ['approval' => 'approved'])
        ->assertForbidden();

    $ir->refresh();
    expect($ir->actioned_by)->toBeNull();
});

test('an actioned ir cannot be edited through the data-entry endpoint', function () {
    Storage::fake('s3');
    $user = createIrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/ir', irPayload(['approval' => null]))->assertCreated();
    $ir = irRecord();

    $actionResponse = $this->actingAs($user)
        ->putJson("/ir/{$ir->id}/action", ['approval' => 'approved'])
        ->assertOk();

    expect($actionResponse->json('can_action'))->toBeFalse();

    $this->actingAs($user)
        ->putJson("/ir/{$ir->id}/action", ['approval' => 'approved_as_noted'])
        ->assertUnprocessable();

    $this->actingAs($user)->putJson("/ir/{$ir->id}", irPayload([
        'description' => 'Updated after action',
    ]))->assertUnprocessable();

    expect($ir->fresh()->description)->toBe('Fire fighting inspection')
        ->and($ir->fresh()->actioned_by)->toBe($user->id);
});

test('the ir pdf places the creator name and signature in the project manager container', function () {
    $pdf = app(SubmittalSchema::class)->pdfConfig('ir');

    // Body of the "Project Manager" box in the IR template (points,
    // top-left origin): x 387.7-559.1, y 546.6-574.8.
    $insideProjectManager = function (array $box): bool {
        return $box['x'] >= 387.7
            && $box['x'] + $box['w'] <= 559.1
            && $box['y'] >= 546.6
            && $box['y'] + $box['h'] <= 574.8;
    };

    $name = $pdf['fields']['subcontractor_name'] ?? null;
    $signature = collect($pdf['images'] ?? [])
        ->firstWhere('attribute', 'creator.signature_path');

    expect($pdf['value_map']['subcontractor_name'] ?? null)->toBe('creator.name')
        ->and($name)->not->toBeNull()
        ->and($insideProjectManager($name))->toBeTrue()
        ->and($signature)->not->toBeNull()
        ->and($insideProjectManager($signature))->toBeTrue();
});

test('the ir pdf places the actioner name and signature inside the engineer rep row', function () {
    $pdf = app(SubmittalSchema::class)->pdfConfig('ir');

    // "Engineer's Rep." name/signature cell in the IR template (points,
    // top-left origin): x 186.4-415.6, y 727.8-756.2.
    $insideEngineerRepRow = function (array $box): bool {
        return $box['x'] >= 186.4
            && $box['x'] + $box['w'] <= 415.6
            && $box['y'] >= 727.8
            && $box['y'] + $box['h'] <= 756.2;
    };

    $name = $pdf['fields']['engineer_rep_name'] ?? null;
    $signature = collect($pdf['images'] ?? [])
        ->firstWhere('attribute', 'actioner.signature_path');

    expect($pdf['value_map']['engineer_rep_name'] ?? null)->toBe('actioner.name')
        ->and($name)->not->toBeNull()
        ->and($insideEngineerRepRow($name))->toBeTrue()
        ->and($signature)->not->toBeNull()
        ->and($insideEngineerRepRow($signature))->toBeTrue();
});
