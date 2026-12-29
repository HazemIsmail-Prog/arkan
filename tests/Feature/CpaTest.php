<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

function createCpaCompany(): Company
{
    return Company::create([
        'name_en' => 'CPA Test Company',
        'name_ar' => 'شركة اختبار',
    ]);
}

function createCpaUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => createCpaCompany()->id]);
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

function cpaPayload(array $overrides = []): array
{
    return array_merge([
        'cpa_number' => '001',
        'date' => '2026-05-04',
        'period_ending' => '2026-04-30',
        'project_title' => 'Test Project',
        'contract_no' => '2401260',
        'engineer' => 'Pace',
        'contractor' => 'Unipiles',
        'contract_value' => 100000,
        'provisional_sums' => 10000,
        'variation_add' => 5000,
        'variation_om' => 1000,
        'date_of_contract' => '2026-01-15',
        'date_of_enterprise' => '2026-01-20',
        'contract_period' => '18 months',
        'extension_of_time' => '2 months',
        'completion_date' => '2027-09-30',
        'works_original' => '10000.500',
        'works_provisional' => '1000',
        'works_variation' => '2000.250',
        'material_on_site' => '500',
        'original_advance' => '5000',
        'advance_repayment' => '1000',
        'balance_repaid' => '0',
        'bank_guarantee_release' => '0',
        'bank_guarantee_no' => 'BG-123',
        'additions_omissions' => '0',
        'previous_paid' => '0',
        'amount_in_words' => 'Sixteen thousand',
        'description' => 'Payment application for April works.',
    ], $overrides);
}

function cpaRecord(string $number = '001', string $revision = '00'): Submittal
{
    return Submittal::query()
        ->where('type', 'cpa')
        ->where('number', $number)
        ->where('revision', $revision)
        ->firstOrFail();
}

test('guests are redirected from the cpa page', function () {
    $this->get('/cpa')->assertRedirect('/login');
});

test('users without submittal permission cannot view the cpa list', function () {
    $this->actingAs(User::factory()->create(['company_id' => createCpaCompany()->id]))
        ->getJson('/cpa')
        ->assertForbidden();
});

test('users with submittal permission can view the cpa page', function () {
    $this->actingAs(createCpaUser(['contractor_submittals_entry', 'action_submittals']))
        ->get('/cpa')
        ->assertOk()
        ->assertSee('Submittals')
        ->assertSee('CPA')
        ->assertSee('Payment Application')
        ->assertSee('cpa-action-modal')
        ->assertDontSee('cpa-respond-modal');
});

test('a cpa can be created with computed totals and a generated pdf', function () {
    Storage::fake('s3');
    $user = createCpaUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/cpa', cpaPayload())
        ->assertCreated();

    $cpa = cpaRecord();

    // Present contract value: 100000 + 10000 + 5000 - 1000 = 114000
    // Subtotal: 10000.500 + 1000 + 2000.250 + 500 = 13500.750
    // Retention 10%: 1350.075; entered retention is 0 so computed is used.
    // Total: 13500.750 - 1350.075 + 5000 - 1000 = 16150.675 = net (no previous).
    expect($response->json('cpa_number'))->toBe('001')
        ->and($response->json('revision'))->toBe('00')
        ->and($response->json('present_cont_value'))->toBe('114000.000')
        ->and($response->json('sub_total'))->toBe('13500.750')
        ->and($response->json('retention_computed'))->toBe('1350.075')
        ->and($response->json('certificate_total'))->toBe('16150.675')
        ->and($response->json('net_payment'))->toBe('16150.675')
        ->and($response->json('amount_in_words'))->toBe('Sixteen Thousand One Hundred Fifty Kuwaiti Dinar and 675 Fils')
        ->and($response->json('can_action'))->toBeFalse()
        ->and($response->json('can_revise'))->toBeFalse()
        ->and($cpa->template_data['present_cont_value'])->toBe('114000.000');

    $attachment = $cpa->attachments()->sole();

    expect($attachment->path)->toBe('attachments/cpa/CPA-ARKAN-BP1-UP-2026-001.pdf')
        ->and($attachment->description_en)->toBe('CPA-ARKAN-BP1-UP-2026-001')
        ->and($attachment->description_ar)->toBe('CPA-ARKAN-BP1-UP-2026-001')
        ->and(Storage::disk('s3')->get($attachment->path))->toStartWith('%PDF');
});

test('a consultant-entry user cannot create a cpa', function () {
    Storage::fake('s3');
    $user = createCpaUser(['consultant_submittals_entry']);

    $this->actingAs($user)->postJson('/cpa', cpaPayload())->assertForbidden();

    expect(Submittal::query()->where('type', 'cpa')->count())->toBe(0);
});

test('the cpa form omits the revision and the server defaults it to 00', function () {
    Storage::fake('s3');
    $user = createCpaUser(['contractor_submittals_entry']);

    $payload = cpaPayload();
    unset($payload['revision']);

    $this->actingAs($user)->postJson('/cpa', $payload)->assertCreated();

    expect(cpaRecord()->revision)->toBe('00');
});

test('the engineer representative action stamps the cpa and clears on un-action', function () {
    Storage::fake('s3');
    $requester = createCpaUser(['contractor_submittals_entry']);
    $approver = createCpaUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($requester)->postJson('/cpa', cpaPayload())->assertCreated();
    $cpa = cpaRecord();

    $this->actingAs($approver)
        ->putJson("/cpa/{$cpa->id}/action", [
            'engineer_comments' => 'Certified for payment.',
        ])
        ->assertOk()
        ->assertJsonPath('engineer_comments', 'Certified for payment.')
        ->assertJsonPath('actioner.name', $approver->name)
        ->assertJsonPath('can_action', false)
        ->assertJsonPath('can_unaction', true);

    $cpa->refresh();

    expect($cpa->actioned_by)->toBe($approver->id)
        ->and($cpa->actioned_at)->not->toBeNull();

    $this->actingAs($approver)
        ->postJson("/cpa/{$cpa->id}/unaction")
        ->assertOk()
        ->assertJsonPath('actioned_at', null)
        ->assertJsonPath('engineer_comments', '');

    expect($cpa->fresh()->actioned_at)->toBeNull();
});

test('updating a cpa recomputes totals and replaces the generated pdf', function () {
    Storage::fake('s3');
    $user = createCpaUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/cpa', cpaPayload())->assertCreated();
    $cpa = cpaRecord();
    $oldPath = $cpa->attachments()->sole()->path;

    $response = $this->actingAs($user)
        ->putJson("/cpa/{$cpa->id}", cpaPayload([
            'previous_paid' => '10000',
        ]))
        ->assertOk();

    // Net = 16150.675 - 10000 = 6150.675
    expect($response->json('net_payment'))->toBe('6150.675')
        ->and($response->json('amount_in_words'))->toBe('Six Thousand One Hundred Fifty Kuwaiti Dinar and 675 Fils')
        ->and($cpa->attachments()->count())->toBe(1);

    $attachment = $cpa->attachments()->sole();

    expect($oldPath)->toBe('attachments/cpa/CPA-ARKAN-BP1-UP-2026-001.pdf')
        ->and($attachment->path)->toBe($oldPath)
        ->and($cpa->fresh()->revision)->toBe('00');
});

test('a cpa can be regenerated and deleted', function () {
    Storage::fake('s3');
    $user = createCpaUser(['contractor_submittals_entry', 'delete_submittals']);

    $this->actingAs($user)->postJson('/cpa', cpaPayload())->assertCreated();
    $cpa = cpaRecord();
    $path = $cpa->attachments()->sole()->path;

    $this->actingAs($user)->postJson("/cpa/{$cpa->id}/regenerate")->assertOk();
    Storage::disk('s3')->assertExists($path);

    $this->actingAs($user)->deleteJson("/cpa/{$cpa->id}")->assertNoContent();

    expect(Submittal::query()->where('type', 'cpa')->count())->toBe(0);
    Storage::disk('s3')->assertMissing($path);
});

test('legacy kd fils pair records still expose collapsed amounts', function () {
    Storage::fake('s3');
    $user = createCpaUser(['contractor_submittals_entry']);

    $legacy = Submittal::create([
        'type' => 'cpa',
        'number' => '009',
        'revision' => '00',
        'date' => '2026-05-04',
        'template_data' => array_merge(submittalTemplateValues('cpa'), [
            'works_original_kd' => 10000,
            'works_original_fils' => 500,
            'previous_paid_kd' => 2000,
            'previous_paid_fils' => 0,
        ]),
        'created_by' => $user->id,
    ]);

    $response = $this->actingAs($user)->getJson('/cpa')->assertOk();

    expect($response->json('data.0.works_original'))->toBe('10000.500')
        ->and($response->json('data.0.previous_paid'))->toBe('2000.000')
        ->and($legacy->works_original)->toBe('10000.500');
});

test('cpa records are listed newest number first with actionable flags', function () {
    Storage::fake('s3');
    $user = createCpaUser(['contractor_submittals_entry', 'action_submittals']);

    $this->actingAs($user)->postJson('/cpa', cpaPayload(['cpa_number' => '002']))->assertCreated();
    $this->actingAs($user)->postJson('/cpa', cpaPayload(['cpa_number' => '010']))->assertCreated();

    $response = $this->actingAs($user)->getJson('/cpa')->assertOk();

    expect(collect($response->json('data'))->pluck('cpa_number')->all())->toBe(['010', '002'])
        ->and($response->json('data.0.can_action'))->toBeTrue()
        ->and($response->json('data.0.can_revise'))->toBeFalse()
        ->and($response->json('unactioned_count'))->toBe(2);
});
