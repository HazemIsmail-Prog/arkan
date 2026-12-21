<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createSvnCompany(): Company
{
    return Company::create([
        'name_en' => 'SVN Test Company',
        'name_ar' => 'شركة اختبار إشعار مخالفة السلامة',
    ]);
}

function createSvnUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createSvnCompany()->id]);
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

function svnPayload(array $overrides = []): array
{
    return array_merge([
        'svn_number' => '007',
        'date' => '2026-05-04',
        'project_title' => 'Test Project',
        'contract_no' => 'CTR-1',
        'engineer' => 'Pace',
        'contractor' => 'Unipiles',
        'location' => 'Zone A - Level 3',
        'action_taken' => 'partially',
        'contractor_response' => 'Guardrails installed and inspected.',
        'engineer_comments' => 'Accepted after re-inspection.',
        'description' => 'Scaffold safety violations at level 3.',
        'items' => [
            [
                'description' => 'Missing guardrails at the north edge.',
                'action_code' => 'A',
            ],
            [
                'description' => 'Housekeeping below the work area.',
                'action_code' => 'B',
            ],
            [
                'description' => 'Unsecured ladder access.',
                'action_code' => 'C',
            ],
        ],
    ], $overrides);
}

function svnRecord(string $number = '007', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'svn')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the svn page', function () {
    $this->get('/svn')->assertRedirect('/login');
});

test('users without submittal permission cannot view the svn list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createSvnCompany()->id]))
        ->getJson('/svn')
        ->assertForbidden();
});

test('users with submittal permission can view the svn page', function () {
    $this->actingAs(createSvnUser(['consultant_submittals_entry', 'action_submittals']))
        ->get('/svn')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('SVN')
        ->assertSee('Safety, Health, and Environment Violation Notice')
        ->assertDontSee('svn-action-modal')
        ->assertSee('Item Description')
        ->assertSee('Action Code');
});

test('an svn can be created with item rows and a generated pdf', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/svn', svnPayload())
        ->assertCreated();

    $svn = svnRecord();

    expect($response->json('svn_number'))->toBe('007')
        ->and($response->json('revision'))->toBe('00')
        ->and($response->json('action_taken'))->toBe('partially')
        ->and($response->json('contractor_response'))->toBe('Guardrails installed and inspected.')
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and($svn->description)->toBe('Scaffold safety violations at level 3.')
        ->and(collect($response->json('items'))->pluck('description')->all())->toBe([
            'Missing guardrails at the north edge.',
            'Housekeeping below the work area.',
            'Unsecured ladder access.',
        ])
        ->and(collect($response->json('items'))->pluck('action_code')->all())->toBe(['A', 'B', 'C']);

    $attachment = $svn->attachments()->sole();

    expect($attachment->path)->toBe('attachments/svn/SVN-ARKAN-BP1-UP-2026-007.pdf')
        ->and($attachment->description_en)->toBe('SVN-ARKAN-BP1-UP-2026-007')
        ->and($attachment->description_ar)->toBe('SVN-ARKAN-BP1-UP-2026-007')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('the svn form omits the revision and the server defaults it to 00', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry']);

    $payload = svnPayload();
    unset($payload['revision']);

    $this->actingAs($user)->postJson('/svn', $payload)->assertCreated();

    expect(svnRecord()->revision)->toBe('00');
});

test('updating an svn replaces the item rows and the generated pdf', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry']);

    $this->actingAs($user)->postJson('/svn', svnPayload())->assertCreated();
    $svn = svnRecord();
    $oldPath = $svn->attachments()->sole()->path;

    $response = $this->actingAs($user)
        ->putJson("/svn/{$svn->id}", svnPayload([
            'action_taken' => 'completely',
            'engineer_comments' => 'Closed after final inspection.',
            'items' => [
                [
                    'description' => 'Guardrails were re-installed.',
                    'action_code' => 'A',
                ],
            ],
        ]))
        ->assertOk();

    expect($response->json('action_taken'))->toBe('completely')
        ->and(collect($response->json('items'))->pluck('description')->all())->toBe([
            'Guardrails were re-installed.',
        ])
        ->and($svn->attachments()->count())->toBe(1);

    $attachment = $svn->attachments()->sole();

    expect($oldPath)->toBe('attachments/svn/SVN-ARKAN-BP1-UP-2026-007.pdf')
        ->and($attachment->path)->toBe($oldPath)
        ->and($svn->fresh()->revision)->toBe('00')
        ->and($svn->fresh()->engineer_comments)->toBe('Closed after final inspection.');
});

test('an svn can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/svn', svnPayload())->assertCreated();
    $svn = svnRecord();
    $path = $svn->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/svn/{$svn->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/svn/{$svn->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'svn')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the svn action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/svn', svnPayload())->assertCreated();
    $svn = svnRecord();

    $this->actingAs($user)
        ->putJson("/svn/{$svn->id}/action", [])
        ->assertNotFound();
});

test('svn item rows are limited to the seven form rows', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry']);

    $items = collect(range(1, 8))
        ->map(fn (int $index): array => [
            'description' => 'Violation '.$index,
            'action_code' => 'A',
        ])
        ->all();

    $this->actingAs($user)
        ->postJson('/svn', svnPayload(['items' => $items]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'svn')->count())->toBe(0);
});

test('svn records are listed newest number first and without actionable flags', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/svn', svnPayload(['svn_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/svn', svnPayload(['svn_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/svn')->assertOk();

    expect(collect($response->json('data'))->pluck('svn_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_action'))->toBeFalse()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(0);
});
