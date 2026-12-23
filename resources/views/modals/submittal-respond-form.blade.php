<!-- response-stage modal, submitted before any action -->
<flux:modal name="{{ $type }}-respond-modal" variant="flyout" x-on:close="respondForm = getEmptyRespondForm(); clearFormErrors()">
    <form @submit.prevent="submitRespondForm" class="space-y-6" x-bind:disabled="respondSubmitting">
        <flux:heading size="lg">{{ __('Response') }} — {{ $label }}</flux:heading>

        <div
            x-show="hasFormErrors()"
            class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300"
            role="alert"
        >
            <p class="font-medium">{{ __('Please correct the highlighted fields.') }}</p>
            <ul class="mt-1 list-disc ps-5">
                <template x-for="(message, index) in formErrorMessages()" :key="index">
                    <li x-text="message"></li>
                </template>
            </ul>
        </div>

        @foreach ($fields as $field => $spec)
            @if (($spec['type'] ?? 'textarea') === 'select')
                <div>
                    <flux:select x-model="respondForm.{{ $field }}" label="{{ $spec['label'] }}">
                        <option value="">{{ $spec['placeholder'] ?? __('Select...') }}</option>
                        @foreach ($spec['options'] as $value => $optionLabel)
                            <option value="{{ $value }}">{{ $optionLabel }}</option>
                        @endforeach
                    </flux:select>
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $field }}')" x-text="errorFor('{{ $field }}')"></p>
                </div>
            @else
                <flux:field>
                    <flux:label>{{ $spec['label'] }}</flux:label>
                    <flux:textarea x-model="respondForm.{{ $field }}" rows="5" />
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $field }}')" x-text="errorFor('{{ $field }}')"></p>
                </flux:field>
            @endif
        @endforeach

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Submit Response') }}</flux:button>
        </div>
    </form>
</flux:modal>
