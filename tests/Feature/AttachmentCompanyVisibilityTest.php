<?php

use App\Models\Attachment;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function attachmentVisibilityCompany(string $name): Company
{
    return Company::create([
        'name_en' => $name,
        'name_ar' => $name,
    ]);
}

function attachmentVisibilityUser(Company $company, array $permissionNames = []): User
{
    $user = User::factory()->create(['company_id' => $company->id]);

    $permissions = collect($permissionNames)->map(fn (string $name): Permission => Permission::firstOrCreate(
        ['name' => $name],
        ['description_en' => $name, 'description_ar' => $name]
    ));

    $user->permissions()->attach($permissions->pluck('id')->unique()->all());
    $user->clearCache();

    return $user;
}

function attachmentVisibilitySubmittal(User $creator): Submittal
{
    return Submittal::create([
        'type' => 'tr',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => [],
        'created_by' => $creator->id,
    ]);
}

function attachmentVisibilityAttachment(Submittal $submittal, ?array $companyIds = null, string $description = 'Scoped attachment'): Attachment
{
    return $submittal->allAttachments()->create([
        'description_en' => $description,
        'description_ar' => $description,
        'path' => 'attachments/submittal/'.$description.'.pdf',
        'visible_companies' => $companyIds,
    ]);
}

test('an attachment can be restricted to selected companies', function () {
    Storage::fake('s3');
    $owner = attachmentVisibilityCompany('Owner Company');
    $viewer = attachmentVisibilityCompany('Viewer Company');
    $user = attachmentVisibilityUser($owner);

    $this->actingAs($user)
        ->post('/attachments', [
            'description_en' => 'Restricted file',
            'description_ar' => 'Restricted file',
            'file' => UploadedFile::fake()->create('scope.pdf', 8, 'application/pdf'),
            'attachable_type' => 'submittal',
            'attachable_id' => 1,
            'is_confidential' => false,
            'visible_to_all' => 0,
            'visible_companies' => [$viewer->id],
        ])
        ->assertOk()
        ->assertJsonPath('visible_companies.0', $viewer->id);

    expect(Attachment::query()->sole()->visible_companies)->toBe([$viewer->id]);
});

test('attachments default to all companies and restrictions can be cleared', function () {
    Storage::fake('s3');
    $owner = attachmentVisibilityCompany('Owner Company');
    $viewer = attachmentVisibilityCompany('Viewer Company');
    $user = attachmentVisibilityUser($owner);

    $this->actingAs($user)
        ->post('/attachments', [
            'description_en' => 'Shared file',
            'description_ar' => 'Shared file',
            'file' => UploadedFile::fake()->create('shared.pdf', 8, 'application/pdf'),
            'attachable_type' => 'submittal',
            'attachable_id' => 1,
            'is_confidential' => false,
        ])
        ->assertOk()
        ->assertJsonPath('visible_companies', null);

    $attachment = Attachment::query()->sole();

    $this->actingAs($user)
        ->put("/attachments/{$attachment->id}", [
            'description_en' => 'Shared file',
            'description_ar' => 'Shared file',
            'is_confidential' => false,
            'visible_to_all' => 0,
            'visible_companies' => [$viewer->id],
        ])
        ->assertOk();

    expect($attachment->fresh()->visible_companies)->toBe([$viewer->id]);

    $this->actingAs($user)
        ->put("/attachments/{$attachment->id}", [
            'description_en' => 'Shared file',
            'description_ar' => 'Shared file',
            'is_confidential' => false,
            'visible_to_all' => 1,
        ])
        ->assertOk();

    expect($attachment->fresh()->visible_companies)->toBeNull();
});

test('attachments are only listed for the companies they are visible to', function () {
    $companyA = attachmentVisibilityCompany('Company A');
    $companyB = attachmentVisibilityCompany('Company B');
    $userA = attachmentVisibilityUser($companyA, ['view_all_submittals']);
    $userB = attachmentVisibilityUser($companyB, ['view_all_submittals']);
    $submittal = attachmentVisibilitySubmittal($userA);

    $visibleToGivenCompany = attachmentVisibilityAttachment($submittal, [$companyB->id], 'Only B');
    $visibleToEveryone = attachmentVisibilityAttachment($submittal, null, 'Everyone');

    $this->actingAs($userA)
        ->getJson('/tr')
        ->assertOk()
        ->assertJsonCount(1, 'data.0.attachments')
        ->assertJsonPath('data.0.attachments.0.id', $visibleToEveryone->id);

    $this->actingAs($userB)
        ->getJson('/tr')
        ->assertOk()
        ->assertJsonCount(2, 'data.0.attachments');

    $this->actingAs($userB);

    expect($submittal->attachments()->pluck('id')->all())
        ->toContain($visibleToGivenCompany->id, $visibleToEveryone->id);
});

test('a restricted attachment cannot be downloaded by another company', function () {
    Storage::fake('s3');
    $companyA = attachmentVisibilityCompany('Company A');
    $companyB = attachmentVisibilityCompany('Company B');
    $userA = attachmentVisibilityUser($companyA);
    $userB = attachmentVisibilityUser($companyB);
    $submittal = attachmentVisibilitySubmittal($userA);
    $attachment = attachmentVisibilityAttachment($submittal, [$companyB->id]);

    Storage::disk('s3')->put($attachment->path, 'attachment contents');

    $url = '/attachments/'.$attachment->encrypted_id;

    $this->actingAs($userA)->get($url)->assertForbidden();
    $this->actingAs($userB)->get($url)->assertOk();
});

test('simple uploads without visibility fields default to all companies', function () {
    Storage::fake('s3');
    $company = attachmentVisibilityCompany('Settings Company');
    $user = attachmentVisibilityUser($company);

    $this->actingAs($user)
        ->post('/attachments', [
            'description_en' => 'Project logo',
            'description_ar' => 'Project logo',
            'file' => UploadedFile::fake()->image('logo.png'),
            'attachable_type' => 'setting',
            'attachable_id' => 1,
            // Mirrors the Project Settings uploader, which does not send
            // any visibility fields.
        ])
        ->assertOk()
        ->assertJsonPath('visible_companies', null);

    expect(Attachment::query()->sole()->visible_companies)->toBeNull();
});

test('project settings uploads do not require visible companies', function () {
    Storage::fake('s3');
    $company = attachmentVisibilityCompany('Settings Company');
    $user = attachmentVisibilityUser($company);

    // The old Project Settings uploader sent visible_to_all=0 with no
    // companies selected, which used to fail validation.
    $this->actingAs($user)
        ->post('/attachments', [
            'description_en' => 'Project logo',
            'description_ar' => 'Project logo',
            'file' => UploadedFile::fake()->image('logo.png'),
            'attachable_type' => 'setting',
            'attachable_id' => 1,
            'visible_to_all' => 0,
        ])
        ->assertOk()
        ->assertJsonPath('visible_companies', null);

    expect(Attachment::query()->sole()->visible_companies)->toBeNull();
});

test('restricted attachments still require at least one company', function () {
    Storage::fake('s3');
    $company = attachmentVisibilityCompany('Settings Company');
    $user = attachmentVisibilityUser($company);

    $this->actingAs($user)
        ->postJson('/attachments', [
            'description_en' => 'Restricted file',
            'description_ar' => 'Restricted file',
            'file' => UploadedFile::fake()->create('scope.pdf', 8, 'application/pdf'),
            'attachable_type' => 'submittal',
            'attachable_id' => 1,
            'visible_to_all' => 0,
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('visible_companies');

    expect(Attachment::query()->count())->toBe(0);
});

test('the attachment form lists companies for visibility', function () {
    $company = attachmentVisibilityCompany('Visible Company');
    $user = attachmentVisibilityUser($company, ['view_all_submittals']);

    $this->actingAs($user)
        ->get('/tr')
        ->assertOk()
        ->assertSee('window.attachmentCompanies', false)
        ->assertSee('Visible Company')
        ->assertSee('Visible to all companies');
});
