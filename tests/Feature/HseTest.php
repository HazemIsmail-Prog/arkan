<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createHseCompany(): Company
{
    return Company::create([
        'name_en' => 'HSE Test Company',
        'name_ar' => 'شركة اختبار',
    ]);
}

function createHseUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createHseCompany()->id]);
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

function hsePayload(array $overrides = []): array
{
    return array_merge([
        'hse_number' => '2026-04',
        'date' => '2026-05-04',
        'month' => 'apr',
        'year' => 2026,
        'project_title' => 'Test Project',
        'project_no' => 'PRJ-2401260',
        'main_contractor' => 'Unipiles',
        'client' => 'Client Co',
        'prepared_by' => 'Pace',
        'office_country' => 'Kuwait',
        'total_no_of_employees' => 120,
        'manhours_worked_total' => 25000,
        'near_miss' => 3,
        'description' => 'Monthly HSE statistics for April 2026.',
    ], $overrides);
}

function hseRecord(string $number = '2026-04', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'hse')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the hse page', function () {
    $this->get('/hse')->assertRedirect('/login');
});

test('users without submittal permission cannot view the hse list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createHseCompany()->id]))
        ->getJson('/hse')
        ->assertForbidden();
});

test('users with submittal permission can view the hse page', function () {
    $this->actingAs(createHseUser(['consultant_submittals_entry']))
        ->get('/hse')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('HSE')
        ->assertSee('Project Monthly HSE Statistics Report')
        ->assertDontSee('hse-action-modal');
});

test('a consultant-entry user can create an hse with a generated two-page pdf', function () {
    Storage::fake('s3');
    $user = createHseUser(['consultant_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/hse', hsePayload())
        ->assertCreated();

    $hse = hseRecord();

    expect($response->json('hse_number'))->toBe('2026-04')
        ->and($response->json('month'))->toBe('apr')
        ->and($response->json('total_no_of_employees'))->toBe(120)
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and($hse->template_data['month'])->toBe('apr');

    $attachment = $hse->attachments()->sole();

    expect($attachment->path)->toBe('attachments/hse/HSE-ARKAN-BP1-UP-2026-004.pdf')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('a contractor-entry user cannot create an hse', function () {
    Storage::fake('s3');
    $user = createHseUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/hse', hsePayload())->assertForbidden();

    expect(Submittal::query()->where('type', 'hse')->count())->toBe(0);
});

test('the hse form omits the revision and the server defaults it to 00', function () {
    Storage::fake('s3');
    $user = createHseUser(['consultant_submittals_entry']);

    $payload = hsePayload();
    unset($payload['revision']);

    $this->actingAs($user)->postJson('/hse', $payload)->assertCreated();

    expect(hseRecord()->revision)->toBe('00');
});

test('updating an hse replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createHseUser(['consultant_submittals_entry']);

    $this->actingAs($user)->postJson('/hse', hsePayload())->assertCreated();
    $hse = hseRecord();
    $oldPath = $hse->attachments()->sole()->path;

    $this->actingAs($user)
        ->putJson("/hse/{$hse->id}", hsePayload([
            'total_no_of_employees' => 125,
            'month' => 'may',
        ]))
        ->assertOk();

    expect($hse->attachments()->count())->toBe(1)
        ->and($hse->attachments()->sole()->path)->toBe($oldPath)
        ->and($hse->fresh()->month)->toBe('may')
        ->and($hse->fresh()->total_no_of_employees)->toBe(125);
});

test('an hse can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createHseUser(['consultant_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/hse', hsePayload())->assertCreated();
    $hse = hseRecord();
    $path = $hse->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/hse/{$hse->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/hse/{$hse->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'hse')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the hse action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createHseUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/hse', hsePayload())->assertCreated();
    $hse = hseRecord();

    $this->actingAs($user)
        ->putJson("/hse/{$hse->id}/action", [])
        ->assertNotFound();
});

test('hse records are listed newest number first without actionable flags', function () {
    Storage::fake('s3');
    $user = createHseUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/hse', hsePayload(['hse_number' => '2026-02', 'month' => 'feb']))->assertCreated();
    $this->actingAs($user)->postJson('/hse', hsePayload(['hse_number' => '2026-10', 'month' => 'oct']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/hse')->assertOk();

    expect(collect($response->json('data'))->pluck('hse_number')->all())->toBe(['2026-10', '2026-02'])
        ->and($response->json('data.0.can_action'))->toBeFalse()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(0);
});
