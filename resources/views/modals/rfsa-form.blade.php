<!-- modal -->
<flux:modal name="rfsa-form-modal" variant="flyout" x-on:close="form = getEmptyForm(); clearFormErrors()">
    <form @submit.prevent="submitForm" class="space-y-6" x-bind:disabled="submitting">
        <template x-if="form.id">
            <flux:heading size="lg">{{ __('Update RFSA') }}</flux:heading>
        </template>
        <template x-if="!form.id">
            <flux:heading size="lg">{{ __('Create RFSA') }}</flux:heading>
        </template>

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

        <div class="grid grid-cols-2 gap-4">
            <div>
                <flux:input x-model="form.rfsa_number" label="{{ __('RFSA Number') }}" required />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('rfsa_number')" x-text="errorFor('rfsa_number')"></p>
            </div>
            <div>
                <flux:input x-model="form.revision" label="{{ __('Revision') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('revision')" x-text="errorFor('revision')"></p>
            </div>
            <div>
                <flux:input x-model="form.date" type="date" label="{{ __('Date') }}" required />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('date')" x-text="errorFor('date')"></p>
            </div>
            <div>
                <flux:input x-model="form.contract_no" label="{{ __('Contract No.') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('contract_no')" x-text="errorFor('contract_no')"></p>
            </div>
            <div class="col-span-2">
                <flux:input x-model="form.project_title" label="{{ __('Project Title') }}" required />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('project_title')" x-text="errorFor('project_title')"></p>
            </div>
            <div>
                <flux:input x-model="form.engineer" label="{{ __('Engineer') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('engineer')" x-text="errorFor('engineer')"></p>
            </div>
            <div>
                <flux:input x-model="form.contractor" label="{{ __('Contractor') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('contractor')" x-text="errorFor('contractor')"></p>
            </div>
        </div>

        <flux:heading size="sm">{{ __('Sub-Contractor Details') }}</flux:heading>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <flux:input x-model="form.subcontractor" label="{{ __('Sub-Contractor') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('subcontractor')" x-text="errorFor('subcontractor')"></p>
            </div>
            <div>
                <flux:input x-model="form.specification_ref" label="{{ __('Specification Ref.') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('specification_ref')" x-text="errorFor('specification_ref')"></p>
            </div>
            <div class="col-span-2">
                <flux:input x-model="form.job_description" label="{{ __('Job Description') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('job_description')" x-text="errorFor('job_description')"></p>
            </div>
            <div class="col-span-2">
                <flux:field>
                    <flux:label>{{ __('Address') }}</flux:label>
                    <flux:textarea x-model="form.address" rows="3" />
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('address')" x-text="errorFor('address')"></p>
                </flux:field>
            </div>
        </div>

        <flux:heading size="sm">{{ __('Attachments') }}</flux:heading>
        <div class="grid grid-cols-2 gap-2">
            <template x-for="option in [
                {value: 'commercial_register', label: '{{ __('Commercial Register') }}'},
                {value: 'base_contract', label: '{{ __('Base Contract') }}'},
                {value: 'experience', label: '{{ __('Experience') }}'},
                {value: 'financial_status', label: '{{ __('Financial Status') }}'},
                {value: 'current_work', label: '{{ __('Current Work') }}'},
                {value: 'others', label: '{{ __('Others') }}'},
            ]" :key="option.value">
                <label class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-300">
                    <input type="checkbox" class="size-4 rounded border-zinc-300" x-model="form.attachment_types" :value="option.value" />
                    <span x-text="option.label"></span>
                </label>
            </template>
            <div class="col-span-2">
                <flux:input x-model="form.other_attachments" label="{{ __('Other Attachments') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('other_attachments')" x-text="errorFor('other_attachments')"></p>
            </div>
        </div>

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>
