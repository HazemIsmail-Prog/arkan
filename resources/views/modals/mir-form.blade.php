<!-- modal -->
<flux:modal name="mir-form-modal" variant="flyout" x-on:close="form = getEmptyForm(); clearFormErrors()">
    <form @submit.prevent="submitForm" class="space-y-6" x-bind:disabled="submitting">
        <template x-if="form.id">
            <flux:heading size="lg">{{ __('Update MIR') }}</flux:heading>
        </template>
        <template x-if="!form.id">
            <flux:heading size="lg">{{ __('Create MIR') }}</flux:heading>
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
                <flux:input x-model="form.mir_number" label="{{ __('MIR Number') }}" required />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('mir_number')" x-text="errorFor('mir_number')"></p>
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
            <div class="col-span-2">
                <flux:field>
                    <flux:label>{{ __('Description of Material for Inspection') }}</flux:label>
                    <flux:textarea x-model="form.material_description" rows="4" />
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('material_description')" x-text="errorFor('material_description')"></p>
                </flux:field>
            </div>
            <div class="col-span-2">
                <flux:field>
                    <flux:label>{{ __('Material Shall Be Used For') }}</flux:label>
                    <flux:textarea x-model="form.material_used_for" rows="3" />
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('material_used_for')" x-text="errorFor('material_used_for')"></p>
                </flux:field>
            </div>
            <div>
                <flux:input x-model="form.approved_transmittal_no" label="{{ __('Approved Transmittal No.') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('approved_transmittal_no')" x-text="errorFor('approved_transmittal_no')"></p>
            </div>
            <div>
                <flux:input x-model="form.specification_reference" label="{{ __('Specification Reference') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('specification_reference')" x-text="errorFor('specification_reference')"></p>
            </div>
            <div>
                <flux:input x-model="form.tender_drawing_no" label="{{ __('Tender Drawing No.') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('tender_drawing_no')" x-text="errorFor('tender_drawing_no')"></p>
            </div>
            <div>
                <flux:input x-model="form.approved_shop_drawing_no" label="{{ __('Approved Shop Drawing No.') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('approved_shop_drawing_no')" x-text="errorFor('approved_shop_drawing_no')"></p>
            </div>
            <div class="col-span-2">
                <flux:input x-model="form.item_total_qty_required" label="{{ __('Item/Total Qty. Required') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('item_total_qty_required')" x-text="errorFor('item_total_qty_required')"></p>
            </div>
            <div>
                <flux:input x-model="form.preset_qty_delivered" label="{{ __('Present Qty. Delivered') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('preset_qty_delivered')" x-text="errorFor('preset_qty_delivered')"></p>
            </div>
            <div>
                <flux:input x-model="form.previous_qty_delivered" label="{{ __('Previous Qty. Delivered') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('previous_qty_delivered')" x-text="errorFor('previous_qty_delivered')"></p>
            </div>
            <div class="col-span-2">
                <flux:input x-model="form.total_qty_delivered_to_date" label="{{ __('Total Qty. Delivered to Date') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('total_qty_delivered_to_date')" x-text="errorFor('total_qty_delivered_to_date')"></p>
            </div>
        </div>

        <flux:heading size="sm">{{ __('Attachments') }}</flux:heading>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <flux:input x-model="form.attachment_reference" label="{{ __('Attachments') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('attachment_reference')" x-text="errorFor('attachment_reference')"></p>
            </div>
            <div>
                <flux:input x-model="form.test_mill_certificates" label="{{ __('Test/Mill Certificates') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('test_mill_certificates')" x-text="errorFor('test_mill_certificates')"></p>
            </div>
            <div>
                <flux:input x-model="form.copy_of_packing_list" label="{{ __('Copy of Packing List') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('copy_of_packing_list')" x-text="errorFor('copy_of_packing_list')"></p>
            </div>
            <div>
                <flux:input x-model="form.copy_of_purchase_order" label="{{ __('Copy of Purchase Order') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('copy_of_purchase_order')" x-text="errorFor('copy_of_purchase_order')"></p>
            </div>
            <div>
                <flux:input x-model="form.copy_of_invoice_customs" label="{{ __('Copy of Invoice Stamped by Customs') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('copy_of_invoice_customs')" x-text="errorFor('copy_of_invoice_customs')"></p>
            </div>
            <div>
                <flux:input x-model="form.other" label="{{ __('Other') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('other')" x-text="errorFor('other')"></p>
            </div>
            <div>
                <flux:input x-model="form.inspection_location" label="{{ __('Inspection Location') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('inspection_location')" x-text="errorFor('inspection_location')"></p>
            </div>
            <div>
                <flux:input x-model="form.inspection_date" type="date" label="{{ __('Date of Material Delivery') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('inspection_date')" x-text="errorFor('inspection_date')"></p>
            </div>
        </div>

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>
