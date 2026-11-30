<section class="w-full">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Signature')" :subheading="__('Upload your signature image to use it later')">
        <form wire:submit="saveSignature" class="my-6 w-full space-y-6">
            @if (auth()->user()->signature_url)
                <div class="space-y-2">
                    <flux:text>{{ __('Current signature') }}</flux:text>
                    <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-900">
                        <img src="{{ auth()->user()->signature_url }}" alt="{{ __('Signature') }}" class="max-h-32 w-auto">
                    </div>
                </div>
            @endif

            <div class="space-y-2">
                <flux:input wire:model="signature" :label="__('Signature image')" type="file" accept="image/png" />
                <flux:text>{{ __('PNG only, max 1 MB.') }}</flux:text>

                @error('signature')
                    <flux:text class="!text-red-600 !dark:text-red-400">{{ $message }}</flux:text>
                @enderror

                <div wire:loading wire:target="signature">
                    <flux:text>{{ __('Uploading...') }}</flux:text>
                </div>

                @if ($signature && ! $errors->has('signature'))
                    <div class="space-y-2">
                        <flux:text>{{ __('Preview') }}</flux:text>
                        <div class="rounded-lg border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-700 dark:bg-zinc-900">
                            <img src="{{ $signature->temporaryUrl() }}" alt="{{ __('Signature preview') }}" class="max-h-32 w-auto">
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <flux:button variant="primary" type="submit" wire:loading.attr="disabled" wire:target="saveSignature,signature">
                    {{ __('Save') }}
                </flux:button>

                @if (auth()->user()->signature_path)
                    <flux:button variant="danger" type="button" wire:click="removeSignature" wire:confirm="{{ __('Remove your signature?') }}" wire:loading.attr="disabled" wire:target="removeSignature">
                        {{ __('Remove') }}
                    </flux:button>
                @endif

                <x-action-message class="me-3" on="signature-updated">
                    {{ __('Saved.') }}
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>
