<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createDr2Company(): Company
{
    return Company::create([
        'name_en' => 'DR2 Test Company',
        'name_ar' => 'شركة اختبار',
    ]);
}

function createDr2User(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createDr2Company()->id]);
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

function dr2Payload(array $overrides = []): array
{
    return array_merge([
        'dr2_number' => '006',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'shift' => 'Day',
        'items' => [
            [
                'group' => 'machinery_left',
                'description' => 'Excavator',
                'size' => '20T',
                'no_on_site' => 2,
                'down_time' => '1 hr',
            ],
            [
                'group' => 'machinery_right',
                'description' => 'Crane',
                'size' => '50T',
                'no_on_site' => 1,
                'down_time' => '-',
            ],
        ],
    ], $overrides);
}

function dr2Record(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'dr2')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the dr2 page', function () {
    $this->get('/dr2')->assertRedirect('/login');
});

test('users without submittal permission cannot view the dr2 list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createDr2Company()->id]))
        ->getJson('/dr2')
        ->assertForbidden();
});

test('users with submittal permission can view the dr2 page under the dr tab', function () {
    $this->actingAs(createDr2User(['entry_submittals', 'action_submittals']))
        ->get('/dr2')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('DR2')
        ->assertSee('Main Contractor&#039;s Equipment &amp; Machinery Used (Left)', false)
        ->assertSee('>Contractor&#039;s Daily Report<', false)
        ->assertSee('>Contractor&#039;s Daily Report - Sub Contractor<', false)
        ->assertSee('>Contractor&#039;s Daily Report - Sub Contractor Machinery<', false)
        ->assertSee('>Contractor&#039;s Daily Report - Material Delivery<', false)
        ->assertSee('showCopyFormModal(dr)', false)
        ->assertSee('Create Contractor&#039;s Daily Report - Main Contractor Machinery', false)
        ->assertSee('aria-selected="true"', false)
        ->assertDontSee('dr2-action-modal');
});

test('a dr2 can be created with machinery groups and a generated pdf', function () {
    Storage::fake('s3');
    $user = createDr2User(['entry_submittals']);

    $response = $this->actingAs($user)
        ->postJson('/dr2', dr2Payload())
        ->assertCreated();

    $dr2 = dr2Record();

    expect($response->json('dr2_number'))->toBe('006')
        ->and($response->json('revision'))->toBe('00')
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and(collect($response->json('items'))->pluck('group')->all())->toBe(['machinery_left', 'machinery_right']);

    $attachment = $dr2->attachments()->sole();

    expect($attachment->path)->toBe('attachments/dr2/DR2-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('DR2-ARKAN-BP1-UP-2026-006')
        ->and($attachment->description_ar)->toBe('DR2-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('dr2 machinery groups enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createDr2User(['entry_submittals']);

    $items = collect(range(1, 35))
        ->map(fn (int $index): array => [
            'group' => 'machinery_left',
            'description' => 'Excavator '.$index,
            'size' => '20T',
            'no_on_site' => 1,
            'down_time' => '-',
        ])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr2', dr2Payload(['items' => $items]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'dr2')->count())->toBe(0);
});

test('updating a dr2 replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createDr2User(['entry_submittals']);

    $this->actingAs($user)->postJson('/dr2', dr2Payload())->assertCreated();
    $dr2 = dr2Record();
    $oldPath = $dr2->attachments()->sole()->path;

    $this->actingAs($user)
        ->putJson("/dr2/{$dr2->id}", dr2Payload([
            'items' => [
                ['group' => 'machinery_left', 'description' => 'Loader', 'size' => '10T', 'no_on_site' => 3, 'down_time' => '2 hrs'],
            ],
        ]))
        ->assertOk();

    expect($dr2->attachments()->count())->toBe(1)
        ->and($dr2->attachments()->sole()->path)->toBe($oldPath)
        ->and($dr2->fresh()->revision)->toBe('00');
});

test('a dr2 can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createDr2User(['entry_submittals', 'delete_submittals']);

    $this->actingAs($user)->postJson('/dr2', dr2Payload())->assertCreated();
    $dr2 = dr2Record();
    $path = $dr2->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/dr2/{$dr2->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/dr2/{$dr2->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'dr2')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the dr2 action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createDr2User(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr2', dr2Payload())->assertCreated();
    $dr2 = dr2Record();

    $this->actingAs($user)
        ->putJson("/dr2/{$dr2->id}/action", [])
        ->assertNotFound();
});

test('dr2 records are listed newest number first with independent numbering', function () {
    Storage::fake('s3');
    $user = createDr2User(['entry_submittals', 'action_submittals']);

    // A DR (sheet 1) record with the same number must not affect DR2 numbering.
    Submittal::create([
        'type' => 'dr',
        'number' => '099',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => submittalTemplateValues('dr'),
    ]);

    $this->actingAs($user)->postJson('/dr2', dr2Payload(['dr2_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/dr2', dr2Payload(['dr2_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/dr2')->assertOk();

    expect(collect($response->json('data'))->pluck('dr2_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_action'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(0);
});
