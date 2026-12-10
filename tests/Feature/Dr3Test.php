<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createDr3Company(): Company
{
    return Company::create([
        'name_en' => 'DR3 Test Company',
        'name_ar' => 'شركة اختبار',
    ]);
}

function createDr3User(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createDr3Company()->id]);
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

function dr3Payload(array $overrides = []): array
{
    return array_merge([
        'dr3_number' => '006',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'sub_contractor' => 'ABC Subcontracting LLC',
        'shift' => 'Day',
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

function dr3Record(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'dr3')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the dr3 page', function () {
    $this->get('/dr3')->assertRedirect('/login');
});

test('users without submittal permission cannot view the dr3 list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createDr3Company()->id]))
        ->getJson('/dr3')
        ->assertForbidden();
});

test('users with submittal permission can view the dr3 page', function () {
    $this->actingAs(createDr3User(['entry_submittals', 'action_submittals']))
        ->get('/dr3')
        ->assertOk()
        ->assertSee('DR3')
        ->assertSee('Sub Contractor&#039;s Staff', false)
        ->assertSee('Sub Contractor&#039;s Labour', false)
        ->assertSee('>Contractor&#039;s Daily Report<', false)
        ->assertSee('>Contractor&#039;s Daily Report - Main Contractor Machinery<', false)
        ->assertSee('showCopyFormModal(dr)', false)
        ->assertSee('Create Contractor&#039;s Daily Report - Sub Contractor', false)
        ->assertDontSee('dr3-action-modal');
});

test('a dr3 can be created with totals, total available manpower and a generated pdf', function () {
    Storage::fake('s3');
    $user = createDr3User(['entry_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/dr3', dr3Payload())
        ->assertCreated();

    $dr3 = dr3Record();

    expect($response->json('dr3_number'))->toBe('006')
        ->and($response->json('sub_contractor'))->toBe('ABC Subcontracting LLC')
        ->and($response->json('staff_total'))->toBe(3)
        ->and($response->json('labour_total'))->toBe(12)
        ->and($response->json('total_available_manpower'))->toBe(15)
        ->and($dr3->template_data['total_available_manpower'])->toBe(15)
        ->and($response->json('can_action'))->toBeFalse();

    $attachment = $dr3->attachments()->sole();

    expect($attachment->path)->toBe('attachments/dr3/DR3-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('DR3-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('dr3 item groups enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createDr3User(['entry_submittals']);

    $staff = collect(range(1, 32))
        ->map(fn (int $index): array => [
            'group' => 'staff',
            'profession' => 'Staff '.$index,
            'no' => 1,
        ])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr3', dr3Payload(['items' => $staff]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'dr3')->count())->toBe(0);
});

test('updating a dr3 recalculates all totals and replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createDr3User(['entry_submittals']);

    $this->actingAs($user)->postJson('/dr3', dr3Payload())->assertCreated();
    $dr3 = dr3Record();
    $oldPath = $dr3->attachments()->sole()->path;

    $response = $this->actingAs($user)
        ->putJson("/dr3/{$dr3->id}", dr3Payload([
            'items' => [
                ['group' => 'staff', 'profession' => 'Engineer', 'no' => 2],
                ['group' => 'labour', 'profession' => 'Steel Fixer', 'no' => 8, 'description' => 'Zone A', 'description_no' => 3],
            ],
        ]))
        ->assertOk();

    expect($response->json('staff_total'))->toBe(2)
        ->and($response->json('labour_total'))->toBe(11)
        ->and($response->json('total_available_manpower'))->toBe(13)
        ->and($dr3->attachments()->count())->toBe(1)
        ->and($dr3->attachments()->sole()->path)->toBe($oldPath);
});

test('a dr3 can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createDr3User(['entry_submittals', 'delete_submittals']);

    $this->actingAs($user)->postJson('/dr3', dr3Payload())->assertCreated();
    $dr3 = dr3Record();
    $path = $dr3->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/dr3/{$dr3->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/dr3/{$dr3->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'dr3')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the dr3 action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createDr3User(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr3', dr3Payload())->assertCreated();
    $dr3 = dr3Record();

    $this->actingAs($user)
        ->putJson("/dr3/{$dr3->id}/action", [])
        ->assertNotFound();
});
