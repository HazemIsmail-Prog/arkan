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
        ->assertSee('svn-action-modal')
        ->assertSee('svn-respond-modal')
        ->assertSee('Item Description')
        ->assertSee('Action Code')
        ->assertSee('respondForm.contractor_response', false)
        ->assertDontSee('form.contractor_response', false);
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
        ->and($response->json('contractor_response'))->toBe('')
        ->and($response->json('action_taken'))->toBeNull()
        ->and($response->json('engineer_comments'))->toBe('')
        ->and($response->json('can_respond'))->toBeTrue()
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

test('the contractor response is submitted through the separate respond form', function () {
    Storage::fake('s3');
    $issuer = createSvnUser(['consultant_submittals_entry']);
    $responder = createSvnUser(['consultant_submittals_entry']);

    $this->actingAs($issuer)->postJson('/svn', svnPayload())->assertCreated();
    $svn = svnRecord();

    $response = $this->actingAs($responder)
        ->putJson("/svn/{$svn->id}/respond", [
            'contractor_response' => 'Guardrails installed and inspected.',
        ])
        ->assertOk()
        ->assertJsonPath('contractor_response', 'Guardrails installed and inspected.')
        ->assertJsonPath('actioned_at', null)
        ->assertJsonPath('can_respond', true)
        ->assertJsonPath('can_action', false);

    $svn->refresh();

    expect($svn->contractor_response)->toBe('Guardrails installed and inspected.')
        ->and($svn->actioned_by)->toBeNull()
        ->and($svn->actioned_at)->toBeNull()
        ->and($svn->attachments()->count())->toBe(1);
});

test('the respond endpoint requires entry permission and cannot run after action', function () {
    Storage::fake('s3');
    $issuer = createSvnUser(['consultant_submittals_entry']);
    $approver = createSvnUser(['consultant_submittals_entry', 'action_submittals']);
    $viewer = createSvnUser(['view_all_submittals']);

    $this->actingAs($issuer)->postJson('/svn', svnPayload())->assertCreated();
    $svn = svnRecord();

    $this->actingAs($viewer)
        ->putJson("/svn/{$svn->id}/respond", ['contractor_response' => 'Done.'])
        ->assertForbidden();

    $this->actingAs($approver)
        ->putJson("/svn/{$svn->id}/action", [
            'action_taken' => 'completely',
            'engineer_comments' => 'Accepted after re-inspection.',
        ])
        ->assertOk();

    $this->actingAs($approver)
        ->putJson("/svn/{$svn->id}/respond", ['contractor_response' => 'Late response.'])
        ->assertStatus(422);

    expect($svn->fresh()->contractor_response)->toBe('');
});

test('the consultant action form stamps the svn and clears on un-action', function () {
    Storage::fake('s3');
    $issuer = createSvnUser(['consultant_submittals_entry']);
    $approver = createSvnUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($issuer)->postJson('/svn', svnPayload())->assertCreated();
    $svn = svnRecord();

    $this->actingAs($approver)
        ->putJson("/svn/{$svn->id}/respond", [
            'contractor_response' => 'Guardrails installed and inspected.',
        ])
        ->assertOk();

    $response = $this->actingAs($approver)
        ->putJson("/svn/{$svn->id}/action", [
            'action_taken' => 'partially',
            'engineer_comments' => 'Accepted after re-inspection.',
        ])
        ->assertOk()
        ->assertJsonPath('action_taken', 'partially')
        ->assertJsonPath('engineer_comments', 'Accepted after re-inspection.')
        ->assertJsonPath('actioner.name', $approver->name)
        ->assertJsonPath('can_action', false)
        ->assertJsonPath('can_unaction', true)
        ->assertJsonPath('can_respond', false);

    $svn->refresh();

    expect($svn->actioned_by)->toBe($approver->id)
        ->and($svn->actioned_at)->not->toBeNull()
        ->and($svn->contractor_response)->toBe('Guardrails installed and inspected.');

    $this->actingAs($approver)
        ->postJson("/svn/{$svn->id}/unaction")
        ->assertOk()
        ->assertJsonPath('actioned_at', null)
        ->assertJsonPath('action_taken', null)
        ->assertJsonPath('engineer_comments', '')
        ->assertJsonPath('contractor_response', 'Guardrails installed and inspected.')
        ->assertJsonPath('can_respond', true);

    expect($svn->fresh()->actioned_at)->toBeNull();
});

test('updating an svn replaces the item rows and the generated pdf', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry']);

    $this->actingAs($user)->postJson('/svn', svnPayload())->assertCreated();
    $svn = svnRecord();
    $oldPath = $svn->attachments()->sole()->path;

    $response = $this->actingAs($user)
        ->putJson("/svn/{$svn->id}", svnPayload([
            'items' => [
                [
                    'description' => 'Guardrails were re-installed.',
                    'action_code' => 'A',
                ],
            ],
        ]))
        ->assertOk();

    expect(collect($response->json('items'))->pluck('description')->all())->toBe([
        'Guardrails were re-installed.',
    ])
        ->and($svn->attachments()->count())->toBe(1);

    $attachment = $svn->attachments()->sole();

    expect($oldPath)->toBe('attachments/svn/SVN-ARKAN-BP1-UP-2026-007.pdf')
        ->and($attachment->path)->toBe($oldPath)
        ->and($svn->fresh()->revision)->toBe('00');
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

test('svn records are listed newest number first with actionable flags', function () {
    Storage::fake('s3');
    $user = createSvnUser(['consultant_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/svn', svnPayload(['svn_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/svn', svnPayload(['svn_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/svn')->assertOk();

    expect(collect($response->json('data'))->pluck('svn_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_respond'))->toBeTrue()
        ->and($response->json('data.0.can_action'))->toBeTrue()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(2);
});
