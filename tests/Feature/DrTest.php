<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use App\Support\SubmittalSchema;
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
    $this->actingAs(createDrUser(['contractor_submittals_entry', 'action_submittals']))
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
    $user = createDrUser(['contractor_submittals_entry']);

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
    $user = createDrUser(['contractor_submittals_entry']);

    $payload = drPayload();
    unset($payload['revision']);

    $this->actingAs($user)->postJson('/dr', $payload)->assertCreated();

    expect(drRecord()->revision)->toBe('00');
});

test('updating a dr recalculates totals and replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createDrUser(['contractor_submittals_entry']);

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
    $user = createDrUser(['contractor_submittals_entry', 'delete_submittals']);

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
    $user = createDrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr', drPayload())->assertCreated();
    $dr = drRecord();

    $this->actingAs($user)
        ->putJson("/dr/{$dr->id}/action", [])
        ->assertNotFound();
});

test('dr item groups enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createDrUser(['contractor_submittals_entry']);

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
    $user = createDrUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr', drPayload(['dr_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/dr', drPayload(['dr_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/dr')->assertOk();

    expect(collect($response->json('data'))->pluck('dr_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_action'))->toBeFalse()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(0);
});

test('a dr can be created with data for all five sheets and one generated pdf', function () {
    Storage::fake('s3');
    Storage::fake('public');
    $user = createDrUser(['contractor_submittals_entry']);
    $user->forceFill(['signature_path' => 'signatures/test/signature.png'])->save();
    Storage::disk('public')->put('signatures/test/signature.png', base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=='));

    $items = drPayload()['items'];
    $items[] = ['group' => 'machinery_left', 'description' => 'Excavator', 'size' => '20T', 'no_on_site' => 2, 'down_time' => '1 hr'];
    $items[] = ['group' => 'machinery_left', 'description' => 'Loader', 'size' => '10T', 'no_on_site' => 1, 'down_time' => '-'];
    $items[] = ['group' => 'machinery_right', 'description' => 'Crane', 'size' => '50T', 'no_on_site' => 1, 'down_time' => '-'];
    $items[] = ['group' => 'sub_staff', 'profession' => 'Foreman', 'no' => 2];
    $items[] = ['group' => 'sub_labour', 'profession' => 'Mason', 'no' => 3, 'description' => 'Zone C', 'description_no' => 1];
    for ($i = 1; $i <= 17; $i++) {
        $items[] = ['group' => 'sub_machinery_left', 'description' => 'Excavator '.$i, 'size' => '20T', 'no_on_site' => 1, 'down_time' => '-'];
    }
    $items[] = ['group' => 'sub_machinery_right', 'description' => 'Crane', 'size' => '50T', 'no_on_site' => 1, 'down_time' => '-'];
    $items[] = ['group' => 'material', 'item_no' => 'IT-1', 'description' => 'Steel beams', 'location' => 'Site Store', 'qty' => 10, 'units' => 'pcs', 'origin_manufacturer' => 'Local Steel Co'];
    for ($i = 1; $i <= 20; $i++) {
        $items[] = ['group' => 'work_in_progress', 'cpm_act_no' => 'A'.$i, 'description' => 'Column concreting', 'location' => 'Level 2', 'starting_date' => '2026-04-01', 'todays_date' => '2026-04-14', 'cumulative_percentage' => 25, 'completion_date' => '2026-05-01'];
    }

    $response = $this->actingAs($user)
        ->postJson('/dr', drPayload([
            'sub_contractor' => 'ABC Subcontracting LLC',
            'engineer_comments' => 'Work inspected and found satisfactory.',
            'items' => $items,
        ]))
        ->assertCreated();

    expect($response->json('sub_contractor'))->toBe('ABC Subcontracting LLC')
        ->and($response->json('engineer_comments'))->toBe('Work inspected and found satisfactory.')
        ->and($response->json('staff_total'))->toBe(3)
        ->and($response->json('labour_total'))->toBe(12)
        ->and($response->json('sub_staff_total'))->toBe(2)
        ->and($response->json('sub_labour_total'))->toBe(4)
        ->and($response->json('total_available_manpower'))->toBe(6)
        ->and(count($response->json('items')))->toBe(47);

    $attachment = drRecord()->attachments()->sole();

    expect($attachment->path)->toBe('attachments/dr/DR-ARKAN-BP1-UP-2026-006.pdf')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('dr groups from sheets 2 to 5 enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createDrUser(['contractor_submittals_entry']);

    $machinery = collect(range(1, 35))
        ->map(fn (int $index): array => ['group' => 'machinery_left', 'description' => 'Excavator '.$index, 'size' => '20T', 'no_on_site' => 1, 'down_time' => '-'])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr', drPayload(['items' => $machinery]))
        ->assertUnprocessable();

    $subStaff = collect(range(1, 32))
        ->map(fn (int $index): array => ['group' => 'sub_staff', 'profession' => 'Staff '.$index, 'no' => 1])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr', drPayload(['items' => $subStaff]))
        ->assertUnprocessable();

    $materials = collect(range(1, 10))
        ->map(fn (int $index): array => ['group' => 'material', 'item_no' => 'IT-'.$index, 'description' => 'Steel beams', 'location' => 'Site Store', 'qty' => 1, 'units' => 'pcs', 'origin_manufacturer' => 'Local Steel Co'])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr', drPayload(['items' => $materials]))
        ->assertUnprocessable();

    $wip = collect(range(1, 21))
        ->map(fn (int $index): array => ['group' => 'work_in_progress', 'cpm_act_no' => 'A'.$index, 'description' => 'Column concreting', 'location' => 'Level 2', 'starting_date' => '2026-04-01', 'todays_date' => '2026-04-14', 'cumulative_percentage' => 10, 'completion_date' => '2026-05-01'])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr', drPayload(['items' => $wip]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'dr')->count())->toBe(0);
});

test('the dr pdf config declares one baked template per sheet', function () {
    $pages = app(SubmittalSchema::class)->pdfConfig('dr')['pages'] ?? [];

    expect(count($pages))->toBe(5);

    foreach ($pages as $page) {
        expect($page['template'])->toBeString()
            ->and(file_exists($page['template']))->toBeTrue();
    }
});
