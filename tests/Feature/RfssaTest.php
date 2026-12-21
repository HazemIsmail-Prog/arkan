<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Support\Facades\Storage;

function createRfssaCompany(): Company
{
    return Company::create([
        'name_en' => 'Test Company',
        'name_ar' => 'شركة الاختبار',
    ]);
}

function createRfssaUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createRfssaCompany()->id]);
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

function rfssaPayload(array $overrides = []): array
{
    return array_merge([
        'rfssa_number' => '006',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'name' => 'John Doe',
        'profession' => 'Site Engineer',
        'position_in_document' => 'Reviewer',
        'years_of_experience' => '10',
        'membership_status' => 'valid',
        'requested_commencement_date' => '2026-04-20',
        'contractor_comments' => 'Submitted for approval',
        'approval' => null,
        'engineer_comments' => 'Reviewed',
    ], $overrides);
}

function rfssaRecord(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()->where('type', 'rfssa')->where('number', $number)->where('revision', $revision)->firstOrFail();
}

test('guests are redirected from the rfssa page', function () {
    $this->get('/submittals')->assertRedirect('/login');
});

test('users without rfssa permission cannot view the rfssa json list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createRfssaCompany()->id]))
        ->getJson('/rfssa')
        ->assertForbidden();
});

test('users with rfssa permission can view the submittals page', function () {
    $this->actingAs(createRfssaUser(['contractor_submittals_entry']))
        ->get('/rfssa')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('RFSSA')
        ->assertSee('Request for Site Specific Approval');
});

test('the rfssa action form is gated by action permission', function () {
    $this->actingAs(createRfssaUser(['contractor_submittals_entry']))
        ->get('/rfssa')
        ->assertOk()
        ->assertDontSee('rfssa-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = false', false);

    $this->actingAs(createRfssaUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/rfssa')
        ->assertOk()
        ->assertSee('rfssa-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = true', false);
});

test('the rfssa approval selector is shown to approvers', function () {
    $this->actingAs(createRfssaUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/rfssa')
        ->assertOk()
        ->assertSee('Select approval');
});

test('new rfssa forms default to the next rfssa number', function () {
    Submittal::create([
        'type' => 'rfssa',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => submittalTemplateValues('rfssa'),
    ]);

    $this->actingAs(createRfssaUser(['contractor_submittals_entry']))
        ->get('/rfssa')
        ->assertOk()
        ->assertSee('window.submittalNextNumbers = {"rfssa":"002"}', false);
});

test('rfssa validation errors include the invalid fields', function () {
    $user = createRfssaUser(['contractor_submittals_entry']);

    $this->actingAs($user)
        ->postJson('/rfssa', rfssaPayload([
            'rfssa_number' => '',
            'project_title' => '',
        ]))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['rfssa_number', 'project_title']);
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

test('an approver can set the rfssa approval', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['contractor_submittals_entry', 'action_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/rfssa', rfssaPayload(['approval' => 'approved_as_noted']))
        ->assertCreated();

    expect($response->json('approval'))->toBe('approved_as_noted')
        ->and(rfssaRecord()->approval)->toBe('approved_as_noted');
});

test('a user without approve_rfssa cannot set the rfssa approval', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/rfssa', rfssaPayload(['approval' => 'approved']))
        ->assertCreated();

    expect($response->json('approval'))->toBeNull()
        ->and(rfssaRecord()->approval)->toBeNull();
});

test('an rfssa can be created with a generated pdf attachment', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)->postJson('/rfssa', rfssaPayload())->assertCreated();

    $rfssa = rfssaRecord();
    expect($response->json('rfssa_number'))->toBe('006');

    $attachment = $rfssa->attachments()->sole();
    Storage::disk('s3')->assertExists($attachment->path);
    expect($attachment->path)->toBe('attachments/rfssa/RFSSA-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('RFSSA-ARKAN-BP1-UP-2026-006')
        ->and($attachment->description_ar)->toBe('RFSSA-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('updating an rfssa regenerates the pdf without creating duplicate generated attachments', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload())->assertCreated();
    $rfssa = rfssaRecord();
    $oldPath = $rfssa->attachments()->sole()->path;

    $this->actingAs($user)->putJson("/rfssa/{$rfssa->id}", rfssaPayload([
        'revision' => '01',
        'engineer_comments' => 'Revised review',
    ]))->assertOk();

    expect($rfssa->attachments()->count())->toBe(1)
        ->and($rfssa->fresh()->revision)->toBe('01');

    $generatedAttachment = $rfssa->attachments()->sole();
    $newPath = $generatedAttachment->path;
    expect($oldPath)->toBe('attachments/rfssa/RFSSA-ARKAN-BP1-UP-2026-006.pdf')
        ->and($newPath)->toBe('attachments/rfssa/RFSSA-ARKAN-BP1-UP-2026-006-Rev-01.pdf')
        ->and($generatedAttachment->description_en)->toBe('RFSSA-ARKAN-BP1-UP-2026-006-Rev-01')
        ->and($generatedAttachment->description_ar)->toBe('RFSSA-ARKAN-BP1-UP-2026-006-Rev-01');
    Storage::disk('s3')->assertMissing($oldPath);
    Storage::disk('s3')->assertExists($newPath);
});

test('deleting an rfssa removes its attachments from storage', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['contractor_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload())->assertCreated();
    $rfssa = rfssaRecord();
    $path = $rfssa->attachments()->firstOrFail()->path;

    $this->actingAs($user)->deleteJson("/rfssa/{$rfssa->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'rfssa')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the rfssa action endpoint validates only the action fields', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload(['approval' => null]))->assertCreated();
    $rfssa = rfssaRecord();

    $response = $this->actingAs($user)
        ->putJson("/rfssa/{$rfssa->id}/action", ['approval' => 'approved_as_noted'])
        ->assertOk();

    $rfssa->refresh();
    expect($rfssa->approval)->toBe('approved_as_noted')
        ->and($rfssa->actioned_by)->toBe($user->id)
        ->and($rfssa->actioned_at)->not->toBeNull()
        ->and($response->json('actioner.name'))->toBe($user->name);
});

test('an actioned rfssa cannot be edited through the data-entry endpoint', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload(['approval' => null]))->assertCreated();
    $rfssa = rfssaRecord();

    $actionResponse = $this->actingAs($user)
        ->putJson("/rfssa/{$rfssa->id}/action", ['approval' => 'approved_as_noted'])
        ->assertOk();

    expect($actionResponse->json('can_action'))->toBeFalse();

    $this->actingAs($user)
        ->putJson("/rfssa/{$rfssa->id}/action", ['approval' => 'approved'])
        ->assertUnprocessable();

    $this->actingAs($user)->putJson("/rfssa/{$rfssa->id}", rfssaPayload([
        'contractor_comments' => 'Updated after action',
    ]))->assertUnprocessable();

    expect($rfssa->fresh()->contractor_comments)->toBe('Submitted for approval')
        ->and($rfssa->fresh()->actioned_by)->toBe($user->id);
});
