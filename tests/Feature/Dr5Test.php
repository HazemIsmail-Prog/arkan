<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createDr5Company(): Company
{
    return Company::create([
        'name_en' => 'DR5 Test Company',
        'name_ar' => 'شركة اختبار',
    ]);
}

function createDr5User(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createDr5Company()->id]);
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

function dr5Payload(array $overrides = []): array
{
    return array_merge([
        'dr5_number' => '006',
        'date' => '2026-04-14',
        'project_title' => 'Test Project',
        'engineer' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'shift' => 'Day',
        'engineer_comments' => 'Work inspected and found satisfactory.',
        'items' => [
            [
                'group' => 'material',
                'item_no' => 'IT-1',
                'description' => 'Steel beams',
                'location' => 'Site Store',
                'qty' => 10,
                'units' => 'pcs',
                'origin_manufacturer' => 'Local Steel Co',
            ],
            [
                'group' => 'work_in_progress',
                'cpm_act_no' => 'A100',
                'description' => 'Column concreting',
                'location' => 'Level 2',
                'starting_date' => '2026-04-01',
                'todays_date' => '2026-04-14',
                'cumulative_percentage' => 25,
                'completion_date' => '2026-05-01',
            ],
        ],
    ], $overrides);
}

function dr5Record(string $number = '006', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'dr5')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the dr5 page', function () {
    $this->get('/dr5')->assertRedirect('/login');
});

test('users without submittal permission cannot view the dr5 list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createDr5Company()->id]))
        ->getJson('/dr5')
        ->assertForbidden();
});

test('users with submittal permission can view the dr5 page', function () {
    $this->actingAs(createDr5User(['entry_submittals', 'action_submittals']))
        ->get('/dr5')
        ->assertOk()
        ->assertSee('DR5')
        ->assertSee('Material Delivered to Site', false)
        ->assertSee('Work in Progress', false)
        ->assertSee('>Contractor&#039;s Daily Report<', false)
        ->assertSee('>Contractor&#039;s Daily Report - Sub Contractor Machinery<', false)
        ->assertSee('showCopyFormModal(dr)', false)
        ->assertSee('Create Contractor&#039;s Daily Report - Material Delivery', false)
        ->assertSee('aria-selected="true"', false)
        ->assertDontSee('dr5-action-modal');
});

test('a dr5 can be created with material and work in progress groups and a generated pdf', function () {
    Storage::fake('s3');
    Storage::fake('public');
    $user = createDr5User(['entry_submittals']);
    $user->forceFill(['signature_path' => 'signatures/test/signature.png'])->save();
    Storage::disk('public')->put('signatures/test/signature.png', base64_decode('R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw=='));

    $response = $this->actingAs($user)
        ->postJson('/dr5', dr5Payload())
        ->assertCreated();

    $dr5 = dr5Record();

    expect($response->json('dr5_number'))->toBe('006')
        ->and($response->json('engineer_comments'))->toBe('Work inspected and found satisfactory.')
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and(collect($response->json('items'))->pluck('group')->all())->toBe(['material', 'work_in_progress']);

    $attachment = $dr5->attachments()->sole();

    expect($attachment->path)->toBe('attachments/dr5/DR5-ARKAN-BP1-UP-2026-006.pdf')
        ->and($attachment->description_en)->toBe('DR5-ARKAN-BP1-UP-2026-006')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('dr5 item groups enforce their own row limits', function () {
    Storage::fake('s3');
    $user = createDr5User(['entry_submittals']);

    $materials = collect(range(1, 10))
        ->map(fn (int $index): array => [
            'group' => 'material',
            'item_no' => 'IT-'.$index,
            'description' => 'Steel beams',
            'location' => 'Site Store',
            'qty' => 1,
            'units' => 'pcs',
            'origin_manufacturer' => 'Local Steel Co',
        ])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr5', dr5Payload(['items' => $materials]))
        ->assertUnprocessable();

    $wip = collect(range(1, 14))
        ->map(fn (int $index): array => [
            'group' => 'work_in_progress',
            'cpm_act_no' => 'A'.$index,
            'description' => 'Column concreting',
            'location' => 'Level 2',
            'starting_date' => '2026-04-01',
            'todays_date' => '2026-04-14',
            'cumulative_percentage' => 10,
            'completion_date' => '2026-05-01',
        ])
        ->all();

    $this->actingAs($user)
        ->postJson('/dr5', dr5Payload(['items' => $wip]))
        ->assertUnprocessable();

    expect(Submittal::query()->where('type', 'dr5')->count())->toBe(0);
});

test('updating a dr5 replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createDr5User(['entry_submittals']);

    $this->actingAs($user)->postJson('/dr5', dr5Payload())->assertCreated();
    $dr5 = dr5Record();
    $oldPath = $dr5->attachments()->sole()->path;

    $this->actingAs($user)
        ->putJson("/dr5/{$dr5->id}", dr5Payload([
            'engineer_comments' => 'Updated comments.',
            'items' => [
                ['group' => 'material', 'item_no' => 'IT-9', 'description' => 'Pipes', 'location' => 'Yard', 'qty' => 4, 'units' => 'm', 'origin_manufacturer' => 'Plastico'],
            ],
        ]))
        ->assertOk();

    expect($dr5->attachments()->count())->toBe(1)
        ->and($dr5->attachments()->sole()->path)->toBe($oldPath)
        ->and($dr5->fresh()->engineer_comments)->toBe('Updated comments.');
});

test('a dr5 can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createDr5User(['entry_submittals', 'delete_submittals']);

    $this->actingAs($user)->postJson('/dr5', dr5Payload())->assertCreated();
    $dr5 = dr5Record();
    $path = $dr5->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/dr5/{$dr5->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/dr5/{$dr5->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'dr5')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('the dr5 action endpoint is unavailable', function () {
    Storage::fake('s3');
    $user = createDr5User(['entry_submittals', 'action_submittals']);

    $this->actingAs($user)->postJson('/dr5', dr5Payload())->assertCreated();
    $dr5 = dr5Record();

    $this->actingAs($user)
        ->putJson("/dr5/{$dr5->id}/action", [])
        ->assertNotFound();
});
