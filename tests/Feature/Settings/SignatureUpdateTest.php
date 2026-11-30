<?php

use App\Livewire\Settings\Signature;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

function createSignatureUser(array $attributes = []): User
{
    $company = Company::query()->forceCreate([
        'name_en' => 'Test Company',
        'name_ar' => 'Test Company',
    ]);

    return User::factory()->create(array_merge([
        'company_id' => $company->id,
    ], $attributes));
}

test('signature page is displayed', function () {
    $this->actingAs(createSignatureUser());

    $this->get('/settings/signature')->assertOk();
});

test('signature can be uploaded', function () {
    Storage::fake('public');

    $user = createSignatureUser();

    $this->actingAs($user);

    $file = UploadedFile::fake()->image('signature.png', 300, 100)->size(200);

    $response = Livewire::test(Signature::class)
        ->set('signature', $file)
        ->call('saveSignature');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->signature_path)->not->toBeNull();
    Storage::disk('public')->assertExists($user->signature_path);
});

test('signature must be a png image', function () {
    Storage::fake('public');

    $user = createSignatureUser();

    $this->actingAs($user);

    $file = UploadedFile::fake()->image('signature.jpg')->size(200);

    $response = Livewire::test(Signature::class)
        ->set('signature', $file)
        ->call('saveSignature');

    $response->assertHasErrors(['signature']);

    expect($user->refresh()->signature_path)->toBeNull();
});

test('replacing signature deletes old file', function () {
    Storage::fake('public');

    $user = createSignatureUser([
        'signature_path' => 'signatures/old/signature.png',
    ]);

    Storage::disk('public')->put('signatures/old/signature.png', 'old');

    $this->actingAs($user);

    $file = UploadedFile::fake()->image('new-signature.png', 300, 100)->size(200);

    $response = Livewire::test(Signature::class)
        ->set('signature', $file)
        ->call('saveSignature');

    $response->assertHasNoErrors();

    $user->refresh();

    Storage::disk('public')->assertMissing('signatures/old/signature.png');
    Storage::disk('public')->assertExists($user->signature_path);
});

test('signature can be removed', function () {
    Storage::fake('public');

    $user = createSignatureUser([
        'signature_path' => 'signatures/1/signature.png',
    ]);

    Storage::disk('public')->put('signatures/1/signature.png', 'content');

    $this->actingAs($user);

    $response = Livewire::test(Signature::class)
        ->call('removeSignature');

    $response->assertHasNoErrors();

    $user->refresh();

    expect($user->signature_path)->toBeNull();
    Storage::disk('public')->assertMissing('signatures/1/signature.png');
});
