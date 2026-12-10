<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use App\Support\SubmittalSchema;
use Illuminate\Support\Facades\Storage;

function createDr4Company(): Company
{
    return Company::create([
        'name_en' => 'DR4 Test Company',
        'name_ar' => 'شركة اختبار',
    ]);
}

function createDr4User(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createDr4Company()->id]);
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

function dr4Payload(array $overrides = []): array
{
    return array_merge([
        'dr4_number' => '006',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'shift' => 'Day',
        'items' => [
            [
                'group' => 'sub_machinery_left',
                'description' => 'Excavator',
                'size' => '20T',
                'no_on_site' => 2,
                'down_time' => '1 hr',
            ],
            [
                'group' => 'sub_machinery_right',
                'description' => 'Crane',
                'size' => '50T',
                'no_on_site' => 1,
                'down_time' => '-',
            ],
        ],
    ], $overrides);
}

function dr4Record(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'dr4')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the dr4 page', function () {
    $this->get('/dr4')->assertRedirect('/login');
});

test('users without submittal permission cannot view the dr4 list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createDr4Company()->id]))
        ->getJson('/dr4')
        ->assertForbidden();
});

test('users with submittal permission can view the dr4 page', function () {
    $this->actingAs(createDr4User(['entry_submittals', 'action_submittals']))
        ->get('/dr4')
        ->assertOk()
        ->assertSee('DR4')
        ->assertSee('Sub Contractor&#039;s Equipment &amp; Machinery Used (Left)', false)
        ->assertSee('>Contractor&#039;s Daily Report<', false)
        ->assertSee('>Contractor&#039;s Daily Report - Material Delivery<', false)
        ->assertSee('showCopyFormModal(dr)', false)
        ->assertSee('Create Contractor&#039;s Daily Report - Sub Contractor Machinery', false)
        ->assertDontSee('dr4-action-modal');
});

test('a dr4 can be created with groups spanning both printed blocks and a generated pdf', function () {
    Storage::fake('s3');
    $user = createDr4User(['entry_submittals']);

    // 20 left rows and 18 right rows: rows past 15 continue in the second
    // printed block of the sheet.
    $items = [];
    for ($i = 1; $i <= 20; $i++) {
        $items[] = ['group' => 'sub_machinery_left', 'description' => 'Excavator '.$i, 'size' => '20T', 'no_on_site' => 1, 'down_time' => '-'];
    }
    for ($i = 1; $i <= 18; $i++) {
        $items[] = ['group' => 'sub_machinery_right', 'description' => 'Crane '.$i, 'size' => '50T', 'no_on_site' => 1, 'down_time' => '-'];
    }

    $response = $this->actingAs($user)
        ->postJson('/dr4', dr4Payload(['items' => $items]))
        ->assertCreated();

    expect($response->json('dr4_number'))->toBe('006')
        ->and(count($response->json('items')))->toBe(38)
        ->and($response->json('can_action'))->toBeFalse();

    $attachment = dr4Record()->attachments()->sole();

    expect($attachment->path)->toBe('attachments/dr4/DR4-ARKAN-BP1-UP-2026-006.pdf')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('the dr4 pdf rows continue each group into the second printed block via offsets', function () {
    $pdf = app(SubmittalSchema::class)->pdfConfig('dr4');
    $blocks = array_values($pdf['rows']['blocks'] ?? []);

    expect(count($blocks))->toBe(4)
        ->and($blocks[0]['group'] ?? null)->toBe('sub_machinery_left')
        ->and($blocks[0]['max'] ?? null)->toBe(15)
        ->and($blocks[0]['offset'] ?? 0)->toBe(0)
        ->and($blocks[2]['group'] ?? null)->toBe('sub_machinery_left')
        ->and($blocks[2]['max'] ?? null)->toBe(16)
        ->and($blocks[2]['offset'] ?? null)->toBe(15)
        ->and($blocks[3]['group'] ?? null)->toBe('sub_machinery_right')
        ->and($blocks[3]['offset'] ?? null)->toBe(15)
        ->and(count($pdf['block1_row_y'] ?? []))->toBe(15)
        ->and(count($pdf['block2_row_y'] ?? []))->toBe(16);
});

test('dr4 machinery groups enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createDr4User(['entry_submittals']);

    $items = collect(range(1, 32))
        ->map(fn (int $index): array => [
            'group' => 'sub_machinery_left',
            'description' => 'Excavator '.$index,
            'size' => '20T',
            'no_on_site' => 1,
            'down_time' => '-',
        ])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr4', dr4Payload(['items' => $items]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'dr4')->count())->toBe(0);
});

test('updating a dr4 replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createDr4User(['entry_submittals']);

    $this->actingAs($user)->postJson('/dr4', dr4Payload())->assertCreated();
    $dr4 = dr4Record();
    $oldPath = $dr4->attachments()->sole()->path;

    $this->actingAs($user)
        ->putJson("/dr4/{$dr4->id}", dr4Payload([
            'items' => [
                ['group' => 'sub_machinery_left', 'description' => 'Loader', 'size' => '10T', 'no_on_site' => 3, 'down_time' => '2 hrs'],
            ],
        ]))
        ->assertOk();

    expect($dr4->attachments()->count())->toBe(1)
        ->and($dr4->attachments()->sole()->path)->toBe($oldPath);
});

test('a dr4 can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createDr4User(['entry_submittals', 'delete_submittals']);

    $this->actingAs($user)->postJson('/dr4', dr4Payload())->assertCreated();
    $dr4 = dr4Record();
    $path = $dr4->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/dr4/{$dr4->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/dr4/{$dr4->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'dr4')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the dr4 action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createDr4User(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr4', dr4Payload())->assertCreated();
    $dr4 = dr4Record();

    $this->actingAs($user)
        ->putJson("/dr4/{$dr4->id}/action", [])
        ->assertNotFound();
});
