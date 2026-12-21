<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use App\Services\Submittals\SubmittalReportRenderer;
use App\Support\SubmittalSchema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

function descriptionTestCompany(): Company
{
    return Company::create([
        'name_en' => 'Description Test Company',
        'name_ar' => 'شركة اختبار الوصف',
    ]);
}

function descriptionTestUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => descriptionTestCompany()->id]);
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

function descriptionTestTrPayload(array $overrides = []): array
{
    return array_merge([
        'tr_number' => '006',
        'revision' => '00',
        'date' => '2026-04-14',
        'description' => 'Ground floor shop drawings.',
        'project_title' => 'Test Project',
        'consultant' => 'Pace',
        'contract_no' => 'CTR-1',
        'contractor' => 'Unipiles',
        'items' => [
            [
                'qty' => '2',
                'reference' => 'DWG-01',
                'item_seq' => '1',
                'description' => 'Shop drawing',
                'type' => 'SD',
                'submitted_for' => '1',
            ],
        ],
    ], $overrides);
}

function descriptionTestTr(string $number = '006'): Submittal
{
    return Submittal::query()
        ->where('type', 'tr')
        ->where('number', $number)
        ->firstOrFail();
}

test('a submittal description is stored on the record, not in the template data', function () {
    Storage::fake('s3');
    $user = descriptionTestUser(['contractor_submittals_entry']);

    $response = $this->actingAs($user)
        ->postJson('/tr', descriptionTestTrPayload())
        ->assertCreated()
        ->assertJsonPath('description', 'Ground floor shop drawings.');

    $tr = descriptionTestTr();

    expect($tr->description)->toBe('Ground floor shop drawings.')
        ->and(array_key_exists('description', $tr->template_data))->toBeFalse()
        ->and($tr->getTemplateValue('description'))->toBeNull()
        ->and($response->json('template_data.description'))->toBeNull();
});

test('the data-entry form updates the description without changing the template data', function () {
    Storage::fake('s3');
    $user = descriptionTestUser(['contractor_submittals_entry']);

    $this->actingAs($user)->postJson('/tr', descriptionTestTrPayload())->assertCreated();
    $tr = descriptionTestTr();

    $this->actingAs($user)
        ->putJson("/tr/{$tr->id}", descriptionTestTrPayload([
            'description' => 'Revised ground floor shop drawings.',
            'items' => [
                [
                    'id' => null,
                    'qty' => '3',
                    'reference' => 'DWG-02',
                    'item_seq' => '1',
                    'description' => 'Revised shop drawing',
                    'type' => 'SD',
                    'submitted_for' => '1',
                ],
            ],
        ]))
        ->assertOk()
        ->assertJsonPath('description', 'Revised ground floor shop drawings.');

    $tr->refresh();

    expect($tr->description)->toBe('Revised ground floor shop drawings.')
        ->and(array_key_exists('description', $tr->template_data))->toBeFalse();
});

test('the pdf report includes the description column and record text', function () {
    $user = descriptionTestUser(['view_all_submittals']);
    $definition = app(SubmittalSchema::class)->definition('tr');

    Submittal::create([
        'type' => 'tr',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'description' => "First line\nSecond line",
        'template_data' => app(SubmittalSchema::class)->templateDefaults('tr'),
        'created_by' => $user->id,
    ]);

    $renderer = app(SubmittalReportRenderer::class);
    $request = Request::create('/tr/report', 'GET');
    $records = $renderer->records($request, $definition);

    $html = (new ReflectionMethod($renderer, 'buildHtml'))
        ->invoke($renderer, $definition, $records, []);

    expect($html)->toContain('Description')
        ->toContain('First line<br />')
        ->toContain('Second line');
});

test('the submittal form exposes the description field', function () {
    $this->actingAs(descriptionTestUser(['view_all_submittals']))
        ->get('/tr')
        ->assertOk()
        ->assertSee('x-model="form.description"', false);
});
