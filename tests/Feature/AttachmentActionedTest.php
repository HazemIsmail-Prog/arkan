<?php

use App\Models\Attachment;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Submittal;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function attachmentActionedCompany(): Company
{
    return Company::create([
        'name_en' => 'Actioned Company',
        'name_ar' => 'شركة الإجراءات',
    ]);
}

function attachmentActionedUser(Company $company): User
{
    $user = User::factory()->create(['company_id' => $company->id]);
    $permission = Permission::firstOrCreate(
        ['name' => 'view_all_submittals'],
        ['description_en' => 'View all submittals', 'description_ar' => 'عرض جميع الطلبات']
    );

    $user->permissions()->attach($permission->id);
    $user->clearCache();

    return $user;
}

function attachmentActionedPayload(UploadedFile $file, array $overrides = []): array
{
    return array_merge([
        'description_en' => 'Actioned file',
        'description_ar' => 'Actioned file',
        'file' => $file,
        'attachable_type' => 'submittal',
        'attachable_id' => 1,
        'is_confidential' => false,
    ], $overrides);
}

test('attachments default to not actioned and can be flagged when uploaded', function () {
    Storage::fake('s3');
    $user = attachmentActionedUser(attachmentActionedCompany());

    $this->actingAs($user)
        ->post('/attachments', attachmentActionedPayload(
            UploadedFile::fake()->create('plain.pdf', 8, 'application/pdf')
        ))
        ->assertOk()
        ->assertJsonPath('is_actioned', false);

    expect(Attachment::query()->sole()->is_actioned)->toBeFalse();

    $this->actingAs($user)
        ->post('/attachments', attachmentActionedPayload(
            UploadedFile::fake()->create('done.pdf', 8, 'application/pdf'),
            ['is_actioned' => true]
        ))
        ->assertOk()
        ->assertJsonPath('is_actioned', true);

    expect(Attachment::query()->latest('id')->first()->is_actioned)->toBeTrue();
});

test('the actioned flag can be changed without replacing the file', function () {
    Storage::fake('s3');
    $user = attachmentActionedUser(attachmentActionedCompany());

    $this->actingAs($user)->post('/attachments', attachmentActionedPayload(
        UploadedFile::fake()->create('toggle.pdf', 8, 'application/pdf')
    ))->assertOk();

    $attachment = Attachment::query()->sole();
    $path = $attachment->path;

    $this->actingAs($user)
        ->put("/attachments/{$attachment->id}", [
            'description_en' => 'Actioned file',
            'description_ar' => 'Actioned file',
            'is_confidential' => false,
            'is_actioned' => true,
        ])
        ->assertOk()
        ->assertJsonPath('is_actioned', true);

    $attachment->refresh();

    expect($attachment->is_actioned)->toBeTrue()
        ->and($attachment->path)->toBe($path);
});

test('the attachment form and list expose the actioned flag', function () {
    Storage::fake('s3');
    $company = attachmentActionedCompany();
    $user = attachmentActionedUser($company);
    $submittal = Submittal::create([
        'type' => 'tr',
        'number' => '001',
        'revision' => '00',
        'date' => '2026-04-14',
        'template_data' => [],
        'created_by' => $user->id,
    ]);

    $submittal->allAttachments()->create([
        'description_en' => 'Already handled',
        'description_ar' => 'Already handled',
        'path' => 'attachments/submittal/Already handled.pdf',
        'is_actioned' => true,
    ]);

    $this->actingAs($user)
        ->get('/tr')
        ->assertOk()
        ->assertSee('form.is_actioned', false)
        ->assertSee('attachment.is_actioned', false)
        ->assertSee('attachment-actioned-badge', false)
        ->assertSee('Actioned');
});
