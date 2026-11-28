<!-- modal -->
<flux:modal name="form-modal" variant="flyout" x-on:close="form = getEmptyForm(); clearFormErrors()">
    <form @submit.prevent="submitForm" class="space-y-6" x-bind:disabled="submitting">
        <template x-if="form.id">
            <flux:heading size="lg">{{ __('Update TR') }}</flux:heading>
        </template>
        <template x-if="!form.id">
            <flux:heading size="lg">{{ __('Create TR') }}</flux:heading>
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
                <flux:input x-model="form.tr_number" label="{{ __('TR Number') }}" required />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('tr_number')" x-text="errorFor('tr_number')"></p>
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
                <flux:input x-model="form.consultant" label="{{ __('Consultant') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('consultant')" x-text="errorFor('consultant')"></p>
            </div>
            <div>
                <flux:input x-model="form.contractor" label="{{ __('Contractor') }}" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('contractor')" x-text="errorFor('contractor')"></p>
            </div>
        </div>

        <flux:heading size="sm">{{ __('Items') }}</flux:heading>
        <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items')" x-text="errorFor('items')"></p>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>{{ __('Qty.') }}</th>
                        <th>{{ __('Draw., Spec., or BOQ. Ref.') }}</th>
                        <th>{{ __('Item Seq. No.') }}</th>
                        <th>{{ __('Description') }}</th>
                        <th>{{ __('Type') }}</th>
                        <th>{{ __('Submitted for') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <template x-for="(item, index) in form.items" :key="index">
                        <tr>
                            <td class="whitespace-nowrap" x-text="index + 1"></td>
                            <td>
                                <flux:input x-model="form.items[index].qty" />
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.qty')" x-text="errorFor('items.' + index + '.qty')"></p>
                            </td>
                            <td>
                                <flux:input x-model="form.items[index].reference" />
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.reference')" x-text="errorFor('items.' + index + '.reference')"></p>
                            </td>
                            <td>
                                <flux:input x-model="form.items[index].item_seq" />
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.item_seq')" x-text="errorFor('items.' + index + '.item_seq')"></p>
                            </td>
                            <td>
                                <flux:input x-model="form.items[index].description" />
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.description')" x-text="errorFor('items.' + index + '.description')"></p>
                            </td>
                            <td>
                                <flux:select x-model="form.items[index].type">
                                    <option value="">-</option>
                                    <template x-for="(label, code) in options.type" :key="code">
                                        <option x-bind:value="code" x-text="`${code} - ${label}`"></option>
                                    </template>
                                </flux:select>
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.type')" x-text="errorFor('items.' + index + '.type')"></p>
                            </td>
                            <td>
                                <flux:select x-model="form.items[index].submitted_for">
                                    <option value="">-</option>
                                    <template x-for="(label, code) in options.submitted_for" :key="code">
                                        <option x-bind:value="code" x-text="`${code} - ${label}`"></option>
                                    </template>
                                </flux:select>
                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.submitted_for')" x-text="errorFor('items.' + index + '.submitted_for')"></p>
                            </td>
                            <td>
                                <flux:icon.trash
                                    class="size-4 text-red-500 dark:text-red-300 cursor-pointer"
                                    x-on:click="removeItem(index)"
                                    x-bind:class="{ 'opacity-30 pointer-events-none': form.items.length <= 1 }"
                                />
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <div class="flex items-center justify-between mt-2">
                <flux:button
                    type="button"
                    variant="outline"
                    @click="addItem"
                    x-bind:disabled="form.items.length >= 7"
                >
                    {{ __('Add Item') }}
                </flux:button>
                <span class="text-xs text-zinc-500" x-text="`${form.items.length} / 7`"></span>
            </div>
        </div>

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>
