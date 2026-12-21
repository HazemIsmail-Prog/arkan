<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createNcrCompany(): Company
{
    return Company::create([
        'name_en' => 'NCR Test Company',
        'name_ar' => 'شركة اختبار تقرير عدم المطابقة',
    ]);
}

function createNcrUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createNcrCompany()->id]);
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

function ncrPayload(array $overrides = []): array
{
    return array_merge([
        'ncr_number' => '007',
        'date' => '2026-05-04',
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
    ], $overrides);
}

function ncrRecord(string $number = '007', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'ncr')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the ncr page', function () {
    $this->get('/ncr')->assertRedirect('/login');
});

test('users without submittal permission cannot view the ncr list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createNcrCompany()->id]))
        ->getJson('/ncr')
        ->assertForbidden();
});

test('users with submittal permission can view the ncr page', function () {
    $this->actingAs(createNcrUser(['consultant_submittals_entry', 'action_submittals']))
        ->get('/ncr')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('NCR')
        ->assertSee('Non-Conformance Report')
        ->assertDontSee('ncr-action-modal')
        ->assertSee('Subject');
});

test('an ncr can be created with a generated pdf', function () {
    Storage::fake('s3');
    $user = createNcrUser(['consultant_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/ncr', ncrPayload())
        ->assertCreated();

    $ncr = ncrRecord();

    expect($response->json('ncr_number'))->toBe('007')
        ->and($response->json('revision'))->toBe('00')
        ->and($response->json('action_taken'))->toBe('partially')
        ->and($response->json('contractor_response'))->toBe('Repair completed and re-inspected.')
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and($ncr->template_data['subject'])->toBe('Non-conforming concrete')
        ->and($ncr->template_data['area'])->toBe('Zone A')
        ->and($ncr->description)->toBe('Concrete cover below the approved tolerance.');

    $attachment = $ncr->attachments()->sole();

    expect($attachment->path)->toBe('attachments/ncr/NCR-ARKAN-BP1-UP-2026-007.pdf')
        ->and($attachment->description_en)->toBe('NCR-ARKAN-BP1-UP-2026-007')
        ->and($attachment->description_ar)->toBe('NCR-ARKAN-BP1-UP-2026-007')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('the ncr form omits the revision and the server defaults it to 00', function () {
    Storage::fake('s3');
    $user = createNcrUser(['consultant_submittals_entry']);

    $payload = ncrPayload();
    unset($payload['revision']);

    $this->actingAs($user)->postJson('/ncr', $payload)->assertCreated();

    expect(ncrRecord()->revision)->toBe('00');
});

test('updating an ncr replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createNcrUser(['consultant_submittals_entry']);

    $this->actingAs($user)->postJson('/ncr', ncrPayload())->assertCreated();
    $ncr = ncrRecord();
    $oldPath = $ncr->attachments()->sole()->path;

    $response = $this->actingAs($user)
        ->putJson("/ncr/{$ncr->id}", ncrPayload([
            'action_taken' => 'completely',
            'engineer_comments' => 'Closed after final inspection.',
        ]))
        ->assertOk();

    expect($response->json('action_taken'))->toBe('completely')
        ->and($ncr->attachments()->count())->toBe(1);

    $attachment = $ncr->attachments()->sole();

    expect($oldPath)->toBe('attachments/ncr/NCR-ARKAN-BP1-UP-2026-007.pdf')
        ->and($attachment->path)->toBe($oldPath)
        ->and($ncr->fresh()->revision)->toBe('00')
        ->and($ncr->fresh()->engineer_comments)->toBe('Closed after final inspection.');
});

test('an ncr can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createNcrUser(['consultant_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/ncr', ncrPayload())->assertCreated();
    $ncr = ncrRecord();
    $path = $ncr->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/ncr/{$ncr->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/ncr/{$ncr->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'ncr')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the ncr action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createNcrUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/ncr', ncrPayload())->assertCreated();
    $ncr = ncrRecord();

    $this->actingAs($user)
        ->putJson("/ncr/{$ncr->id}/action", [])
        ->assertNotFound();
});

test('ncr records are listed newest number first and without actionable flags', function () {
    Storage::fake('s3');
    $user = createNcrUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/ncr', ncrPayload(['ncr_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/ncr', ncrPayload(['ncr_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/ncr')->assertOk();

    expect(collect($response->json('data'))->pluck('ncr_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_action'))->toBeFalse()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(0);
});
