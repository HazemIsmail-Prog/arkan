<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createOtCompany(): Company
{
    return Company::create([
        'name_en' => 'OT Test Company',
        'name_ar' => 'شركة اختبار',
    ]);
}

function createOtUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createOtCompany()->id]);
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

function otPayload(array $overrides = []): array
{
    return array_merge([
        'ot_number' => '007',
        'date' => '2026-05-04',
        'project_title' => 'Test Project',
        'contract_no' => 'CTR-1',
        'engineer' => 'Pace',
        'contractor' => 'Unipiles',
        'overtime_reason' => 'Pouring concrete slab beyond normal hours.',
        'description' => 'Slab concreting at level 3.',
        'items' => [
            [
                'group' => 'request',
                'description' => 'Slab concreting',
                'location' => 'Level 3',
                'engineer_in_charge' => 'Karim Nasser',
                'date_of_ot' => '2026-05-05',
                'expected_hours' => 4,
            ],
            [
                'group' => 'request',
                'description' => 'Curing works',
                'location' => 'Level 3',
                'engineer_in_charge' => 'Karim Nasser',
                'date_of_ot' => '2026-05-06',
                'expected_hours' => 2,
            ],
        ],
    ], $overrides);
}

function otRecord(string $number = '007', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'ot')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the ot page', function () {
    $this->get('/ot')->assertRedirect('/login');
});

test('users without submittal permission cannot view the ot list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createOtCompany()->id]))
        ->getJson('/ot')
        ->assertForbidden();
});

test('users with submittal permission can view the ot page', function () {
    $this->actingAs(createOtUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/ot')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('OT')
        ->assertSee('Outside Normal Working Hours')
        ->assertSee('ot-action-modal')
        ->assertSee('Work Requested')
        ->assertDontSee('ot-respond-modal');
});

test('a contractor-entry user can create an ot with request rows and a generated pdf', function () {
    Storage::fake('s3');
    $user = createOtUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/ot', otPayload())
        ->assertCreated();

    $ot = otRecord();

    expect($response->json('ot_number'))->toBe('007')
        ->and($response->json('revision'))->toBe('00')
        ->and($response->json('overtime_reason'))->toBe('Pouring concrete slab beyond normal hours.')
        ->and($response->json('permission_approved'))->toBeNull()
        ->and($response->json('engineer_comments'))->toBe('')
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and($ot->description)->toBe('Slab concreting at level 3.')
        ->and(collect($response->json('items'))->pluck('description')->all())->toBe(['Slab concreting', 'Curing works']);

    $attachment = $ot->attachments()->sole();

    expect($attachment->path)->toBe('attachments/ot/OT-ARKAN-BP1-UP-2026-007.pdf')
        ->and($attachment->description_en)->toBe('OT-ARKAN-BP1-UP-2026-007')
        ->and($attachment->description_ar)->toBe('OT-ARKAN-BP1-UP-2026-007')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('a consultant-entry user cannot create an ot', function () {
    Storage::fake('s3');
    $user = createOtUser(['consultant_submittals_entry']);

    $this->actingAs($user)->postJson('/ot', otPayload())->assertForbidden();

    expect(Submittal::query()->where('type', 'ot')->count())->toBe(0);
});

test('the ot form omits the revision and the server defaults it to 00', function () {
    Storage::fake('s3');
    $user = createOtUser(['contractor_submittals_entry']);

    $payload = otPayload();
    unset($payload['revision']);

    $this->actingAs($user)->postJson('/ot', $payload)->assertCreated();

    expect(otRecord()->revision)->toBe('00');
});

test('the engineer representative approves with comments and assigned staff', function () {
    Storage::fake('s3');
    $requester = createOtUser(['contractor_submittals_entry']);
    $approver = createOtUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($requester)->postJson('/ot', otPayload())->assertCreated();
    $ot = otRecord();

    $response = $this->actingAs($approver)
        ->putJson("/ot/{$ot->id}/action", [
            'permission_approved' => 'yes',
            'engineer_comments' => 'Permission granted for slab works only.',
            'items' => [
                [
                    'id' => null,
                    'group' => 'staff',
                    'position_no' => 'P-01',
                    'position' => 'Foreman',
                    'name' => 'Ali Hassan',
                    'overtime_from' => '18:00',
                    'overtime_to' => '22:00',
                    'hours' => 4,
                ],
                [
                    'id' => null,
                    'group' => 'staff',
                    'position_no' => 'P-02',
                    'position' => 'Steel Fixer',
                    'name' => 'Mohan Das',
                    'overtime_from' => '18:00',
                    'overtime_to' => '20:00',
                    'hours' => 2,
                ],
            ],
        ])
        ->assertOk()
        ->assertJsonPath('permission_approved', 'yes')
        ->assertJsonPath('engineer_comments', 'Permission granted for slab works only.')
        ->assertJsonPath('actioner.name', $approver->name)
        ->assertJsonPath('can_action', false)
        ->assertJsonPath('can_unaction', true);

    $ot->refresh();
    $staff = collect($ot->items)->where('group', 'staff')->values();

    expect($ot->actioned_by)->toBe($approver->id)
        ->and($ot->actioned_at)->not->toBeNull()
        ->and($staff)->toHaveCount(2)
        ->and($staff[0]['name'])->toBe('Ali Hassan')
        ->and($staff[1]['hours'])->toBe(2)
        ->and($ot->attachments()->count())->toBe(1);
});

test('un-actioning an ot clears approval and staff assignment', function () {
    Storage::fake('s3');
    $requester = createOtUser(['contractor_submittals_entry']);
    $approver = createOtUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($requester)->postJson('/ot', otPayload())->assertCreated();
    $ot = otRecord();

    $this->actingAs($approver)
        ->putJson("/ot/{$ot->id}/action", [
            'permission_approved' => 'yes',
            'engineer_comments' => 'Permission granted.',
            'items' => [
                ['id' => null, 'group' => 'staff', 'position_no' => 'P-01', 'position' => 'Foreman', 'name' => 'Ali Hassan', 'overtime_from' => '18:00', 'overtime_to' => '22:00', 'hours' => 4],
            ],
        ])
        ->assertOk();

    $this->actingAs($approver)
        ->postJson("/ot/{$ot->id}/unaction")
        ->assertOk()
        ->assertJsonPath('actioned_at', null)
        ->assertJsonPath('permission_approved', null)
        ->assertJsonPath('engineer_comments', '');

    $ot->refresh();
    $staff = collect($ot->items)->where('group', 'staff')->values();

    expect($ot->actioned_at)->toBeNull()
        ->and($staff)->toHaveCount(1)
        ->and($staff[0]['name'])->toBe('')
        ->and($staff[0]['position_no'])->toBe('');
});

test('updating an ot replaces the request rows and the generated pdf', function () {
    Storage::fake('s3');
    $user = createOtUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/ot', otPayload())->assertCreated();
    $ot = otRecord();
    $oldPath = $ot->attachments()->sole()->path;

    $this->actingAs($user)
        ->putJson("/ot/{$ot->id}", otPayload([
            'overtime_reason' => 'Extended curing supervision.',
            'items' => [
                ['group' => 'request', 'description' => 'Curing works', 'location' => 'Level 3', 'engineer_in_charge' => 'Karim Nasser', 'date_of_ot' => '2026-05-06', 'expected_hours' => 2],
            ],
        ]))
        ->assertOk();

    expect($ot->attachments()->count())->toBe(1);

    $attachment = $ot->attachments()->sole();

    expect($oldPath)->toBe('attachments/ot/OT-ARKAN-BP1-UP-2026-007.pdf')
        ->and($attachment->path)->toBe($oldPath)
        ->and($ot->fresh()->revision)->toBe('00')
        ->and($ot->fresh()->overtime_reason)->toBe('Extended curing supervision.');
});

test('an ot can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createOtUser(['contractor_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/ot', otPayload())->assertCreated();
    $ot = otRecord();
    $path = $ot->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/ot/{$ot->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/ot/{$ot->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'ot')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('ot item groups enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createOtUser(['contractor_submittals_entry']);

    $requests = collect(range(1, 9))
        ->map(fn (int $index): array => ['group' => 'request', 'description' => 'Work '.$index, 'location' => 'L3', 'engineer_in_charge' => 'Karim', 'date_of_ot' => '2026-05-05', 'expected_hours' => 1])
        ->all();

    $this->actingAs($user)
        ->postJson('/ot', otPayload(['items' => $requests]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'ot')->count())->toBe(0);
});

test('ot records are listed newest number first with actionable flags', function () {
    Storage::fake('s3');
    $user = createOtUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/ot', otPayload(['ot_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/ot', otPayload(['ot_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/ot')->assertOk();

    expect(collect($response->json('data'))->pluck('ot_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_action'))->toBeTrue()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(2);
});
