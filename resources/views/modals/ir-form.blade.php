<!-- modal -->
<flux:modal name="ir-form-modal" variant="flyout" x-on:close="form = getEmptyForm(); clearFormErrors()">
    <form @submit.prevent="submitForm" class="space-y-6" x-bind:disabled="submitting">
        <template x-if="form.id">
            <flux:heading size="lg">{{ __('Update IR') }}</flux:heading>
        </template>
        <template x-if="!form.id">
            <flux:heading size="lg">{{ __('Create IR') }}</flux:heading>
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
                <flux:input x-model="form.ir_number" label="{{ __('IR Number') }}" required />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('ir_number')" x-text="errorFor('ir_number')"></p>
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

        <flux:heading size="sm">{{ __('Inspection Details') }}</flux:heading>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <flux:input x-model="form.inspection_time_hour" label="{{ __('Inspection Time (Hour)') }}" placeholder="09" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('inspection_time_hour')" x-text="errorFor('inspection_time_hour')"></p>
            </div>
            <div>
                <flux:input x-model="form.inspection_time_minute" label="{{ __('Inspection Time (Minute)') }}" placeholder="30" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('inspection_time_minute')" x-text="errorFor('inspection_time_minute')"></p>
            </div>
            <div>
                <flux:input x-model="form.inspection_date" type="date" label="{{ __('Inspection Date') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('inspection_date')" x-text="errorFor('inspection_date')"></p>
            </div>
            <div>
                <flux:input x-model="form.attachment_reference" label="{{ __('Attachments') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('attachment_reference')" x-text="errorFor('attachment_reference')"></p>
            </div>
            <div class="col-span-2">
                <flux:field>
                    <flux:label>{{ __('Description') }}</flux:label>
                    <flux:textarea x-model="form.description" rows="4" />
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('description')" x-text="errorFor('description')"></p>
                </flux:field>
            </div>
        </div>

        <flux:heading size="sm">{{ __('Coordination IR Numbers') }}</flux:heading>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <flux:input x-model="form.ir_no_electrical" label="{{ __('Electrical Work') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('ir_no_electrical')" x-text="errorFor('ir_no_electrical')"></p>
            </div>
            <div>
                <flux:input x-model="form.ir_no_ff_ph" label="{{ __('FF & PH Work') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('ir_no_ff_ph')" x-text="errorFor('ir_no_ff_ph')"></p>
            </div>
            <div>
                <flux:input x-model="form.ir_no_hvac" label="{{ __('HVAC Work') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('ir_no_hvac')" x-text="errorFor('ir_no_hvac')"></p>
            </div>
            <div>
                <flux:input x-model="form.ir_no_special_roofing" label="{{ __('Special Roofing Work') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('ir_no_special_roofing')" x-text="errorFor('ir_no_special_roofing')"></p>
            </div>
            <div>
                <flux:input x-model="form.ir_no_other_work" label="{{ __('Other Work') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('ir_no_other_work')" x-text="errorFor('ir_no_other_work')"></p>
            </div>
        </div>

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>
