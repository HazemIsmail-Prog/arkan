<?php

namespace App\Livewire\Settings;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class Signature extends Component
{
    use WithFileUploads;

    public $signature;

    public function saveSignature(): void
    {
        $validated = $this->validate([
            'signature' => ['required', 'image', 'mimes:png', 'max:1024'],
        ]);

        $user = Auth::user();

        if ($user->signature_path && Storage::disk('public')->exists($user->signature_path)) {
            Storage::disk('public')->delete($user->signature_path);
        }

        $path = $validated['signature']->store('signatures/'.$user->id, 'public');

        $user->forceFill(['signature_path' => $path])->save();

        $this->reset('signature');
        $this->dispatch('signature-updated');
    }

    public function removeSignature(): void
    {
        $user = Auth::user();

        if ($user->signature_path && Storage::disk('public')->exists($user->signature_path)) {
            Storage::disk('public')->delete($user->signature_path);
        }

        $user->forceFill(['signature_path' => null])->save();

        $this->reset('signature');
        $this->dispatch('signature-updated');
    }
}
