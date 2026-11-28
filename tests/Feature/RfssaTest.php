<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Rfssa;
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

test('guests are redirected from the rfssa page', function () {
    $this->get('/submittals')->assertRedirect('/login');
});

test('users without rfssa permission cannot view the rfssa json list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createRfssaCompany()->id]))
        ->getJson('/rfssa')
        ->assertForbidden();
});

test('users with rfssa permission can view the submittals page', function () {
    $this->actingAs(createRfssaUser(['entry_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('RFSSA')
        ->assertSee('Request for Site Specific Approval');
});

test('the rfssa action form is gated by action permission', function () {
    $this->actingAs(createRfssaUser(['entry_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertDontSee('rfssa-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = false', false);

    $this->actingAs(createRfssaUser(['entry_submittals', 'action_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertSee('rfssa-action-modal')
        ->assertSee('window.canTakeSubmittalsAction = true', false);
});

test('the rfssa approval selector is shown to approvers', function () {
    $this->actingAs(createRfssaUser(['entry_submittals', 'action_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertSee('Select approval');
});

test('new rfssa forms default to the next rfssa number', function () {
    Rfssa::create([
        'rfssa_number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
    ]);

    $this->actingAs(createRfssaUser(['entry_submittals']))
        ->get('/submittals')
        ->assertOk()
        ->assertSee('window.rfssaNextNumber = "002"', false);
});

test('rfssa validation errors include the invalid fields', function () {
    $user = createRfssaUser(['entry_submittals']);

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
        ->and(Permission::where('name', 'entry_submittals')->exists())->toBeTrue()
        ->and(Permission::where('name', 'action_submittals')->exists())->toBeTrue()
        ->and(Permission::where('name', 'delete_submittals')->exists())->toBeTrue()
        ->and(Permission::where('name', 'view_all_submittals_attachments')->exists())->toBeTrue()
        ->and(Permission::where('name', 'create_submittals_attachments')->exists())->toBeTrue()
        ->and(Permission::where('name', 'update_submittal_attachments')->exists())->toBeTrue()
        ->and(Permission::where('name', 'delete_submittal_attachments')->exists())->toBeTrue();
});

test('an approver can set the rfssa approval', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['entry_submittals', 'action_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/rfssa', rfssaPayload(['approval' => 'approved_as_noted']))
        ->assertCreated();

    expect($response->json('approval'))->toBe('approved_as_noted')
        ->and(Rfssa::firstOrFail()->approval)->toBe('approved_as_noted');
});

test('a user without approve_rfssa cannot set the rfssa approval', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['entry_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/rfssa', rfssaPayload(['approval' => 'approved']))
        ->assertCreated();

    expect($response->json('approval'))->toBeNull()
        ->and(Rfssa::firstOrFail()->approval)->toBeNull();
});

test('an rfssa can be created with a generated pdf attachment', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['entry_submittals']);

    $response = $this->actingAs($user)->postJson('/rfssa', rfssaPayload())->assertCreated();

    $rfssa = Rfssa::firstOrFail();
    expect($response->json('rfssa_number'))->toBe('006');

    $attachment = $rfssa->attachments()->where('is_generated', true)->firstOrFail();
    Storage::disk('s3')->assertExists($attachment->path);
    expect($attachment->path)->toBe('attachments/rfssa/RFSSA-006-Rev-00.pdf')
        ->and($attachment->description_en)->toBe('RFSSA-006-Rev-00')
        ->and($attachment->description_ar)->toBe('RFSSA-006-Rev-00')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('updating an rfssa regenerates the pdf without creating duplicate generated attachments', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload())->assertCreated();
    $rfssa = Rfssa::firstOrFail();
    $oldPath = $rfssa->attachments()->where('is_generated', true)->firstOrFail()->path;

    $this->actingAs($user)->putJson("/rfssa/{$rfssa->id}", rfssaPayload([
        'revision' => '01',
        'engineer_comments' => 'Revised review',
    ]))->assertOk();

    expect($rfssa->attachments()->where('is_generated', true)->count())->toBe(1)
        ->and($rfssa->fresh()->revision)->toBe('01');

    $generatedAttachment = $rfssa->attachments()->where('is_generated', true)->firstOrFail();
    $newPath = $generatedAttachment->path;
    expect($oldPath)->toBe('attachments/rfssa/RFSSA-006-Rev-00.pdf')
        ->and($newPath)->toBe('attachments/rfssa/RFSSA-006-Rev-01.pdf')
        ->and($generatedAttachment->description_en)->toBe('RFSSA-006-Rev-01')
        ->and($generatedAttachment->description_ar)->toBe('RFSSA-006-Rev-01');
    Storage::disk('s3')->assertMissing($oldPath);
    Storage::disk('s3')->assertExists($newPath);
});

test('deleting an rfssa removes its attachments from storage', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['entry_submittals', 'delete_submittals']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload())->assertCreated();
    $rfssa = Rfssa::firstOrFail();
    $path = $rfssa->attachments()->firstOrFail()->path;

    $this->actingAs($user)->deleteJson("/rfssa/{$rfssa->id}")->assertNoContent();

    expect(Rfssa::count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the rfssa action endpoint validates only the action fields', function () {
    Storage::fake('s3');
    $user = createRfssaUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload(['approval' => null]))->assertCreated();
    $rfssa = Rfssa::firstOrFail();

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
    $user = createRfssaUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/rfssa', rfssaPayload(['approval' => null]))->assertCreated();
    $rfssa = Rfssa::firstOrFail();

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
