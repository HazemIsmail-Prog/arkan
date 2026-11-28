<!-- modal -->
<flux:modal name="rfssa-form-modal" variant="flyout" x-on:close="form = getEmptyForm(); clearFormErrors()">
    <form @submit.prevent="submitForm" class="space-y-6" x-bind:disabled="submitting">
        <template x-if="form.id">
            <flux:heading size="lg">{{ __('Update RFSSA') }}</flux:heading>
        </template>
        <template x-if="!form.id">
            <flux:heading size="lg">{{ __('Create RFSSA') }}</flux:heading>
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
                <flux:input x-model="form.rfssa_number" label="{{ __('RFSSA Number') }}" required />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('rfssa_number')" x-text="errorFor('rfssa_number')"></p>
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

        <flux:heading size="sm">{{ __('Staff Details') }}</flux:heading>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <flux:input x-model="form.name" label="{{ __('Name') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('name')" x-text="errorFor('name')"></p>
            </div>
            <div>
                <flux:input x-model="form.profession" label="{{ __('Profession') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('profession')" x-text="errorFor('profession')"></p>
            </div>
            <div>
                <flux:input x-model="form.position_in_document" label="{{ __('Position in Document') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('position_in_document')" x-text="errorFor('position_in_document')"></p>
            </div>
            <div>
                <flux:input x-model="form.years_of_experience" label="{{ __('No. of Years of Experience') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('years_of_experience')" x-text="errorFor('years_of_experience')"></p>
            </div>
            <div>
                <flux:select x-model="form.membership_status" label="{{ __('KSE Membership') }}">
                    <option value="">{{ __('Select membership status') }}</option>
                    <option value="valid">{{ __('Valid') }}</option>
                    <option value="not_valid">{{ __('Not Valid') }}</option>
                </flux:select>
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('membership_status')" x-text="errorFor('membership_status')"></p>
            </div>
            <div>
                <flux:input x-model="form.requested_commencement_date" type="date" label="{{ __('Requested Date of Commencement') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('requested_commencement_date')" x-text="errorFor('requested_commencement_date')"></p>
            </div>
            <div class="col-span-2">
                <flux:field>
                    <flux:label>{{ __("Contractor's Comments") }}</flux:label>
                    <flux:textarea x-model="form.contractor_comments" rows="5" />
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('contractor_comments')" x-text="errorFor('contractor_comments')"></p>
                </flux:field>
            </div>
        </div>

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>
