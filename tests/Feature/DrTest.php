<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createDrCompany(): Company
{
    return Company::create([
        'name_en' => 'DR Test Company',
        'name_ar' => 'شركة اختبار التقرير اليومي',
    ]);
}

function createDrUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createDrCompany()->id]);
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

function drPayload(array $overrides = []): array
{
    return array_merge([
        'dr_number' => '006',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'shift' => 'Day',
        'day' => 'sat',
        'temperature' => 'zero_thirty',
        'weather' => ['bright_sun', 'dust'],
        'wind' => 'moderate',
        'humidity' => 'dry',
        'sea' => 'high',
        'items' => [
            [
                'group' => 'staff',
                'profession' => 'Engineer',
                'no' => 3,
            ],
            [
                'group' => 'labour',
                'profession' => 'Steel Fixer',
                'no' => 5,
                'description' => 'Zone A',
                'description_no' => 2,
            ],
            [
                'group' => 'labour',
                'profession' => 'Helper',
                'no' => 4,
                'description' => 'Zone B',
                'description_no' => 1,
            ],
        ],
    ], $overrides);
}

function drRecord(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'dr')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the dr page', function () {
    $this->get('/dr')->assertRedirect('/login');
});

test('users without submittal permission cannot view the dr list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createDrCompany()->id]))
        ->getJson('/dr')
        ->assertForbidden();
});

test('users with submittal permission can view the dr page', function () {
    $this->actingAs(createDrUser(['entry_submittals', 'action_submittals']))
        ->get('/dr')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('DR')
        ->assertSee('Contractor&#039;s Daily Report', false)
        ->assertDontSee('dr-action-modal')
        ->assertSee('Main Contractor&#039;s Staff', false)
        ->assertSee('Main Contractor&#039;s Labour', false)
        ->assertSee('showCopyFormModal(dr)', false)
        ->assertSee('Create Contractor&#039;s Daily Report', false);
});

test('a dr can be created with two item groups, totals and a generated pdf', function () {
    Storage::fake('s3');
    $user = createDrUser(['entry_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/dr', drPayload())
        ->assertCreated();

    $dr = drRecord();

    expect($response->json('dr_number'))->toBe('006')
        ->and($response->json('revision'))->toBe('00')
        ->and($response->json('staff_total'))->toBe(3)
        ->and($response->json('labour_total'))->toBe(12)
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and(collect($response->json('items'))->pluck('group')->all())->toBe(['staff', 'labour', 'labour'])
        ->and($dr->template_data['staff_total'])->toBe(3)
        ->and($dr->template_data['labour_total'])->toBe(12);

    $attachment = $dr->attachments()->sole();

    expect($attachment->path)->toBe('attachments/dr/DR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('DR-ARKAN-BP1-UP-2026-006')
        ->and($attachment->description_ar)->toBe('DR-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('the dr form omits the revision and the server defaults it to 00', function () {
    Storage::fake('s3');
    $user = createDrUser(['entry_submittals']);

    $payload = drPayload();
    unset($payload['revision']);

    $this->actingAs($user)->postJson('/dr', $payload)->assertCreated();

    expect(drRecord()->revision)->toBe('00');
});

test('updating a dr recalculates totals and replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createDrUser(['entry_submittals']);

    $this->actingAs($user)->postJson('/dr', drPayload())->assertCreated();
    $dr = drRecord();
    $oldPath = $dr->attachments()->sole()->path;

    $response = $this->actingAs($user)
        ->putJson("/dr/{$dr->id}", drPayload([
            'items' => [
                ['group' => 'staff', 'profession' => 'Engineer', 'no' => 2],
                ['group' => 'labour', 'profession' => 'Steel Fixer', 'no' => 8, 'description' => 'Zone A', 'description_no' => 3],
            ],
        ]))
        ->assertOk();

    expect($response->json('staff_total'))->toBe(2)
        ->and($response->json('labour_total'))->toBe(11)
        ->and($dr->attachments()->count())->toBe(1);

    $attachment = $dr->attachments()->sole();

    expect($oldPath)->toBe('attachments/dr/DR-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->path)->toBe($oldPath)
        ->and($dr->fresh()->revision)->toBe('00')
        ->and($dr->fresh()->staff_total)->toBe(2)
        ->and($dr->fresh()->labour_total)->toBe(11);
});

test('a dr can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createDrUser(['entry_submittals', 'delete_submittals']);

    $this->actingAs($user)->postJson('/dr', drPayload())->assertCreated();
    $dr = drRecord();
    $path = $dr->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/dr/{$dr->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/dr/{$dr->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'dr')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the dr action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createDrUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr', drPayload())->assertCreated();
    $dr = drRecord();

    $this->actingAs($user)
        ->putJson("/dr/{$dr->id}/action", [])
        ->assertNotFound();
});

test('dr item groups enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createDrUser(['entry_submittals']);

    $staff = collect(range(1, 27))
        ->map(fn (int $index): array => [
            'group' => 'staff',
            'profession' => 'Staff '.$index,
            'no' => 1,
        ])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr', drPayload(['items' => $staff]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'dr')->count())->toBe(0);
});

test('dr records are listed newest number first and without actionable flags', function () {
    Storage::fake('s3');
    $user = createDrUser(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr', drPayload(['dr_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/dr', drPayload(['dr_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/dr')->assertOk();

    expect(collect($response->json('data'))->pluck('dr_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_action'))->toBeFalse()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(0);
});
