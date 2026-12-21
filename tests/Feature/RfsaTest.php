<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Storage;

function createRfsaCompany(): Company
{
    return Company::create([
        'name_en' => 'Test Company',
        'name_ar' => 'شركة الاختبار',
    ]);
}

function createRfsaUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createRfsaCompany()->id]);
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

function rfsaPayload(array $overrides = []): array
{
    return array_merge([
        'rfsa_number' => '006',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'subcontractor' => 'Sub Contractor',
        'specification_ref' => 'SPEC-1',
        'job_description' => 'Enabling works',
        'address' => 'Kuwait',
        'attachment_types' => ['commercial_register', 'experience'],
        'other_attachments' => 'Additional docs',
        'approval' => null,
        'engineer_response' => 'Reviewed',
    ], $overrides);
}

function rfsaRecord(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()->where('type', 'rfsa')->where('number', $number)->where('revision', $revision)->firstOrFail();
}

test('guests are redirected from the rfsa page', function () {
    $this->get('/submittals')->assertRedirect('/login');
});

test('users without rfsa permission cannot view the rfsa json list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createRfsaCompany()->id]))
        ->getJson('/rfsa')
        ->assertForbidden();
});

test('users with rfsa permission can view the submittals page', function () {
    $this->actingAs(createRfsaUser(['contractor_submittals_entry']))
        ->get('/rfsa')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('RFSA')
        ->assertSee('Request for Sub-contractor Approval');
});

test('the rfsa action form is gated by action permission', function () {
    $this->actingAs(createRfsaUser(['contractor_submittals_entry']))
        ->get('/rfsa')
        ->assertOk()
        ->assertDontSee('rfsa-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = false', false);

    $this->actingAs(createRfsaUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/rfsa')
        ->assertOk()
        ->assertSee('rfsa-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = true', false);
});

test('the rfsa approval selector is shown to approvers', function () {
    $this->actingAs(createRfsaUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/rfsa')
        ->assertOk()
        ->assertSee('Select approval');
});

test('new rfsa forms default to the next rfsa number', function () {
    Submittal::create([
        'type' => 'rfsa',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => submittalTemplateValues('rfsa'),
    ]);

    $this->actingAs(createRfsaUser(['contractor_submittals_entry']))
        ->get('/rfsa')
        ->assertOk()
        ->assertSee('window.submittalNextNumbers = {"rfsa":"002"}', false);
});

test('rfsa validation errors include the invalid fields', function () {
    $user = createRfsaUser(['contractor_submittals_entry']);

    $this->actingAs($user)
        ->postJson('/rfsa', rfsaPayload([
            'rfsa_number' => '',
            'project_title' => '',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['rfsa_number', 'project_title']);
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

test('an approver can set the rfsa approval', function () {
    Storage::fake('s3');
    $user = createRfsaUser(['contractor_submittals_entry', 'action_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/rfsa', rfsaPayload(['approval' => 'not_approved']))
        ->assertCreated();

    expect($response->json('approval'))->toBe('not_approved')
        ->and(rfsaRecord()->approval)->toBe('not_approved');
});

test('a user without approve_rfsa cannot set the rfsa approval', function () {
    Storage::fake('s3');
    $user = createRfsaUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/rfsa', rfsaPayload(['approval' => 'approved']))
        ->assertCreated();

    expect($response->json('approval'))->toBeNull()
        ->and(rfsaRecord()->approval)->toBeNull();
});

test('an rfsa can be created with a generated pdf attachment', function () {
    Storage::fake('s3');
    $user = createRfsaUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)->postJson('/rfsa', rfsaPayload())->assertCreated();

    $rfsa = rfsaRecord();
    expect($response->json('rfsa_number'))->toBe('006');

    $attachment = $rfsa->attachments()->sole();
    Storage::disk('s3')->assertExists($attachment->path);
    expect($attachment->path)->toBe('attachments/rfsa/RFSA-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('RFSA-ARKAN-BP1-UP-2026-006')
        ->and($attachment->description_ar)->toBe('RFSA-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('updating an rfsa regenerates the pdf without creating duplicate generated attachments', function () {
    Storage::fake('s3');
    $user = createRfsaUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/rfsa', rfsaPayload())->assertCreated();
    $rfsa = rfsaRecord();
    $oldPath = $rfsa->attachments()->sole()->path;

    $this->actingAs($user)->putJson("/rfsa/{$rfsa->id}", rfsaPayload([
        'revision' => '01',
        'engineer_response' => 'Revised review',
    ]))->assertOk();

    expect($rfsa->attachments()->count())->toBe(1)
        ->and($rfsa->fresh()->revision)->toBe('01');

    $generatedAttachment = $rfsa->attachments()->sole();
    $newPath = $generatedAttachment->path;
    expect($oldPath)->toBe('attachments/rfsa/RFSA-ARKAN-BP1-UP-2026-006.pdf')
        ->and($newPath)->toBe('attachments/rfsa/RFSA-ARKAN-BP1-UP-2026-006-Rev-01.pdf')
        ->and($generatedAttachment->description_en)->toBe('RFSA-ARKAN-BP1-UP-2026-006-Rev-01')
        ->and($generatedAttachment->description_ar)->toBe('RFSA-ARKAN-BP1-UP-2026-006-Rev-01');
    Storage::disk('s3')->assertMissing($oldPath);
    Storage::disk('s3')->assertExists($newPath);
});

test('deleting an rfsa removes its attachments from storage', function () {
    Storage::fake('s3');
    $user = createRfsaUser(['contractor_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/rfsa', rfsaPayload())->assertCreated();
    $rfsa = rfsaRecord();
    $path = $rfsa->attachments()->firstOrFail()->path;

    $this->actingAs($user)->deleteJson("/rfsa/{$rfsa->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'rfsa')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the rfsa action endpoint validates only the action fields', function () {
    Storage::fake('s3');
    $user = createRfsaUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/rfsa', rfsaPayload(['approval' => null]))->assertCreated();
    $rfsa = rfsaRecord();

    $response = $this->actingAs($user)
        ->putJson("/rfsa/{$rfsa->id}/action", ['approval' => 'approved'])
        ->assertOk();

    $rfsa->refresh();
    expect($rfsa->approval)->toBe('approved')
        ->and($rfsa->actioned_by)->toBe($user->id)
        ->and($rfsa->actioned_at)->not->toBeNull()
        ->and($response->json('actioner.name'))->toBe($user->name);
});

test('an actioned rfsa cannot be edited through the data-entry endpoint', function () {
    Storage::fake('s3');
    $user = createRfsaUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/rfsa', rfsaPayload(['approval' => null]))->assertCreated();
    $rfsa = rfsaRecord();

    $actionResponse = $this->actingAs($user)
        ->putJson("/rfsa/{$rfsa->id}/action", ['approval' => 'approved'])
        ->assertOk();

    expect($actionResponse->json('can_action'))->toBeFalse();

    $this->actingAs($user)
        ->putJson("/rfsa/{$rfsa->id}/action", ['approval' => 'approved_as_noted'])
        ->assertUnprocessable();

    $this->actingAs($user)->putJson("/rfsa/{$rfsa->id}", rfsaPayload([
        'job_description' => 'Updated after action',
    ]))->assertUnprocessable();

    expect($rfsa->fresh()->job_description)->toBe('Enabling works')
        ->and($rfsa->fresh()->actioned_by)->toBe($user->id);
});
