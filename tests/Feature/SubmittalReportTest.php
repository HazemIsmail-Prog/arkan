<?php

use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use App\Services\Submittals\SubmittalListing;
use App\Services\Submittals\SubmittalReportRenderer;
use App\Support\SubmittalSchema;
use Illuminate\Http\Request;

function reportCompany(): Company
{
    return Company::create([
        'name_en' => 'Report Test Company',
        'name_ar' => 'شركة اختبار التقرير',
    ]);
}

function reportUser(array $permissionNames): User
{
    $user = User::factory()->create(['company_id' => reportCompany()->id]);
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

function reportSubmittal(
    string $type,
    string $number,
    string $date,
    string $revision = '00',
    ?User $creator = null,
    ?User $actioner = null,
    ?string $actionedAt = null
): Submittal {
    return Submittal::create([
        'type' => $type,
        'number' => $number,
        'revision' => $revision,
        'date' => $date,
        'template_data' => app(SubmittalSchema::class)->templateDefaults($type),
        'created_by' => $creator?->id,
        'actioned_by' => $actioner?->id,
        'actioned_at' => $actionedAt,
    ]);
}

function reportRecords(string $type, array $filters): array
{
    $request = Request::create('/'.$type.'/report', 'GET', ['filters' => $filters]);

    return app(SubmittalReportRenderer::class)
        ->records($request, app(SubmittalSchema::class)->definition($type))
        ->pluck('number', 'id')
        ->all();
}

test('guests are redirected from the submittal report', function () {
    $this->get('/tr/report')->assertRedirect('/login');
});

test('users without submittal permission cannot download the report', function () {
    $this->actingAs(User::factory()->create(['company_id' => reportCompany()->id]))
        ->get('/tr/report')
        ->assertForbidden();
});

test('the submittal report is downloaded as a pdf', function () {
    $user = reportUser(['view_all_submittals']);
    reportSubmittal('tr', '007', '2026-04-14', creator: $user);

    $response = $this->actingAs($user)
        ->get('/tr/report')
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertDownload('TR-Submittals-Report-'.now()->format('Y-m-d').'.pdf');

    expect($response->getContent())->toStartWith('%PDF');
});

test('types without action columns can also be exported', function () {
    $user = reportUser(['view_all_submittals']);
    reportSubmittal('dr', '006', '2026-04-14', creator: $user);

    $this->actingAs($user)
        ->get('/dr/report')
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertDownload('DR-Submittals-Report-'.now()->format('Y-m-d').'.pdf');
});

test('the report only includes the active type and filtered records', function () {
    $user = reportUser(['view_all_submittals']);

    $matching = reportSubmittal('tr', '007', '2026-04-14', creator: $user);
    reportSubmittal('tr', '008', '2026-04-15', creator: $user);
    reportSubmittal('dr', '007', '2026-04-14', creator: $user);

    expect(reportRecords('tr', ['tr_number' => '007']))->toBe([$matching->id => '007']);
});

test('the report reflects the active sort and defaults to number then revision', function () {
    $user = reportUser(['view_all_submittals']);

    reportSubmittal('tr', '002', '2026-04-14', creator: $user);
    reportSubmittal('tr', '010', '2026-04-15', revision: '01', creator: $user);
    reportSubmittal('tr', '010', '2026-04-15', creator: $user);

    expect(array_values(reportRecords('tr', [])))->toBe(['010', '010', '002'])
        ->and(array_values(reportRecords('tr', ['sort' => 'id', 'sort_direction' => 'desc'])))
        ->toBe(['010', '010', '002'])
        ->and(array_values(reportRecords('tr', ['sort' => 'number', 'sort_direction' => 'asc'])))
        ->toBe(['002', '010', '010']);
});

test('the report shows the active filters and sort in its summary', function () {
    $definition = app(SubmittalSchema::class)->definition('tr');
    $request = Request::create('/tr/report', 'GET', [
        'filters' => [
            'tr_number' => '007',
            'revision' => '01',
            'date' => '2026-04-14',
            'unactioned_only' => true,
            'sort' => 'date',
            'sort_direction' => 'asc',
        ],
    ]);

    $summary = app(SubmittalListing::class)
        ->filterSummary($request, $definition);

    $values = collect($summary)->pluck('value', 'label')->all();

    expect($values)->toMatchArray([
        'Number' => '007',
        'Revision' => '01',
        'Date' => '2026-04-14',
        'Unactioned only' => 'Yes',
        'Sort' => 'Date (Ascending)',
    ]);
});

test('the report status shows the approval label when available', function () {
    $user = reportUser(['view_all_submittals']);
    $definition = app(SubmittalSchema::class)->definition('ir');
    $renderer = app(SubmittalReportRenderer::class);

    $approved = reportSubmittal('ir', '001', '2026-04-14', creator: $user, actioner: $user, actionedAt: '2026-04-15 10:00:00');
    $approved->forceFill(['template_data' => array_merge($approved->template_data, ['approval' => 'approved_as_noted'])])->save();

    $notApproved = reportSubmittal('ir', '002', '2026-04-14', creator: $user, actioner: $user, actionedAt: '2026-04-15 10:00:00');
    $notApproved->forceFill(['template_data' => array_merge($notApproved->template_data, ['approval' => 'not_approved'])])->save();

    $pending = reportSubmittal('ir', '003', '2026-04-14', creator: $user);

    $trActioned = reportSubmittal('tr', '004', '2026-04-14', creator: $user, actioner: $user, actionedAt: '2026-04-15 10:00:00');
    $trDefinition = app(SubmittalSchema::class)->definition('tr');

    expect($renderer->statusLabel($definition, $approved))->toBe('Approved, as Noted')
        ->and($renderer->statusLabel($definition, $notApproved))->toBe('Not Approved')
        ->and($renderer->statusLabel($definition, $pending))->toBe('Pending')
        ->and($renderer->statusLabel($trDefinition, $trActioned))->toBe('Actioned');
});

test('the submittal page exposes the export button', function () {
    $this->actingAs(reportUser(['view_all_submittals']))
        ->get('/tr')
        ->assertOk()
        ->assertSee('Export PDF');
});
