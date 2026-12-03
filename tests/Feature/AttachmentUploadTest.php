<?php

use App\Models\Attachment;
use App\Models\Company;
use App\Models\User;
use App\Support\AttachmentTypes;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function createAttachmentUploadCompany(): Company
{
    return Company::create([
        'name_en' => 'Attachment Upload Company',
        'name_ar' => 'شركة رفع المرفقات',
    ]);
}

function createAttachmentUploadUser(): User
{
    return User::factory()->create(['company_id' => createAttachmentUploadCompany()->id]);
}

function attachmentUploadPayload(UploadedFile $file): array
{
    return [
        'description_en' => 'Test file',
        'description_ar' => 'ملف اختبار',
        'file' => $file,
        'attachable_type' => 'submittal',
        'attachable_id' => 1,
        'is_confidential' => false,
    ];
}

test('attachment uploads accept word excel zip xer and autocad files', function (string $name, string $mime) {
    Storage::fake('s3');
    $user = createAttachmentUploadUser();

    $this->actingAs($user)
        ->post('/attachments', attachmentUploadPayload(UploadedFile::fake()->create($name, 32, $mime)))
        ->assertOk()
        ->assertJsonPath('description', 'Test file');

    $attachment = Attachment::query()->sole();

    expect($attachment->path)
        ->toStartWith('attachments/submittal/')
        ->toContain($name);
})->with([
    'word document' => ['report.docx', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'],
    'legacy word document' => ['report.doc', 'application/msword'],
    'excel workbook' => ['sheet.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
    'legacy excel workbook' => ['sheet.xls', 'application/vnd.ms-excel'],
    'zip archive' => ['archive.zip', 'application/zip'],
    'primavera xer' => ['programme.xer', 'text/plain'],
    'autocad dwg' => ['drawing.dwg', 'application/octet-stream'],
    'autocad dwf' => ['drawing.dwf', 'application/octet-stream'],
]);

test('attachment uploads reject unsupported file types', function () {
    Storage::fake('s3');
    $user = createAttachmentUploadUser();

    $this->actingAs($user)
        ->post('/attachments', attachmentUploadPayload(UploadedFile::fake()->create('script.php', 8, 'text/plain')), [
            'Accept' => 'application/json',
        ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('file');

    expect(Attachment::query()->count())->toBe(0);
});

test('an existing attachment can be replaced with an autocad file', function () {
    Storage::fake('s3');
    $user = createAttachmentUploadUser();

    $this->actingAs($user)
        ->post('/attachments', attachmentUploadPayload(UploadedFile::fake()->create('old.pdf', 8, 'application/pdf')))
        ->assertOk();

    $attachment = Attachment::query()->sole();

    $this->actingAs($user)
        ->put("/attachments/{$attachment->id}", [
            'description_en' => 'Updated file',
            'description_ar' => 'ملف محدث',
            'file' => UploadedFile::fake()->create('plan.dwg', 16, 'application/octet-stream'),
            'is_confidential' => false,
        ])
        ->assertOk()
        ->assertJsonPath('description', 'Updated file');

    expect(Attachment::query()->sole()->path)->toContain('plan.dwg');
});

test('an attachment can be updated when the optional dates are empty', function () {
    Storage::fake('s3');
    $user = createAttachmentUploadUser();

    $this->actingAs($user)
        ->post('/attachments', attachmentUploadPayload(UploadedFile::fake()->create('dated.pdf', 8, 'application/pdf')))
        ->assertOk();

    $attachment = Attachment::query()->sole();
    $attachment->update(['expires_at' => '2026-12-31', 'notify_before' => 3]);

    $this->actingAs($user)
        ->put("/attachments/{$attachment->id}", [
            'description_en' => 'Updated file',
            'description_ar' => 'ملف محدث',
            'expires_at' => '',
            'notify_before' => '',
            'is_confidential' => false,
        ])
        ->assertOk()
        ->assertJsonPath('expires_at', null)
        ->assertJsonPath('notify_before', null);

    $attachment->refresh();

    expect($attachment->expires_at)->toBeNull()
        ->and($attachment->notify_before)->toBeNull();
});

test('the attachment file picker advertises the supported extensions', function () {
    $accept = AttachmentTypes::accept();

    expect($accept)
        ->toContain('.doc')
        ->toContain('.docx')
        ->toContain('.xls')
        ->toContain('.xlsx')
        ->toContain('.zip')
        ->toContain('.xer')
        ->toContain('.dwg')
        ->toContain('.dwf');
});
