<!-- approver-only action modal -->
<flux:modal name="{{ $type }}-action-modal" variant="flyout" x-on:close="actionForm = getEmptyActionForm(); clearFormErrors()">
    <form @submit.prevent="submitActionForm" class="space-y-6" x-bind:disabled="actionSubmitting">
        <flux:heading size="lg">{{ __('Take Action') }} — {{ $label }}</flux:heading>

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

        @foreach ($actionItemGroups ?? [] as $group)
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <flux:heading size="sm">{{ __($group['label']) }}</flux:heading>
                    <flux:button type="button" size="sm" variant="outline" @click="addActionItem('{{ $group['key'] }}')" x-bind:disabled="actionGroupIsFull('{{ $group['key'] }}')">
                        {{ __('Add Row') }}
                    </flux:button>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr>
                                <th class="px-2 py-1 text-left">#</th>
                                @foreach ($group['fields'] as $field)
                                    <th class="px-2 py-1 text-left">{{ __($field['label']) }}</th>
                                @endforeach
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="entry in actionItemsForGroup('{{ $group['key'] }}')" :key="entry.item.id || ('{{ $group['key'] }}-' + entry.index)">
                                <tr class="align-top">
                                    <td class="px-2 py-1" x-text="entry.index + 1"></td>
                                    @foreach ($group['fields'] as $field)
                                        <td class="px-2 py-1">
                                            @if ($field['type'] === 'select')
                                                <flux:select x-model="actionForm.items[entry.index].{{ $field['key'] }}">
                                                    <option value="">-</option>
                                                    @foreach ($field['options'] as $value => $optionLabel)
                                                        <option value="{{ $value }}">{{ __($optionLabel) }}</option>
                                                    @endforeach
                                                </flux:select>
                                            @elseif ($field['type'] === 'number')
                                                <flux:input x-model="actionForm.items[entry.index].{{ $field['key'] }}" type="number" />
                                            @else
                                                <flux:input x-model="actionForm.items[entry.index].{{ $field['key'] }}" type="text" />
                                            @endif
                                            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + entry.index + '.{{ $field['key'] }}')" x-text="errorFor('items.' + entry.index + '.{{ $field['key'] }}')"></p>
                                        </td>
                                    @endforeach
                                    <td class="px-2 py-1">
                                        <flux:button type="button" size="xs" variant="danger" @click="removeActionItem(entry.index)">{{ __('Remove') }}</flux:button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.{{ $group['key'] }}')" x-text="errorFor('items.{{ $group['key'] }}')"></p>
            </div>
        @endforeach

        @if (! empty($showItems))
            <flux:heading size="sm">{{ __('Items') }}</flux:heading>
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
                            <th>{{ __('Action') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in actionForm.items" :key="item.id || index">
                            <tr>
                                <td class="whitespace-nowrap" x-text="index + 1"></td>
                                <td x-text="item.qty"></td>
                                <td x-text="item.reference"></td>
                                <td x-text="item.item_seq"></td>
                                <td x-text="item.description"></td>
                                <td x-text="item.type"></td>
                                <td x-text="item.submitted_for"></td>
                                <td>
                                    <flux:select x-model="actionForm.items[index].action">
                                        <option value="">-</option>
                                        @foreach ($itemActionOptions as $code => $label)
                                            <option value="{{ $code }}">{{ __($label) }}</option>
                                        @endforeach
                                    </flux:select>
                                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.action')" x-text="errorFor('items.' + index + '.action')"></p>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        @endif

        @foreach ($fields as $field => $spec)
            @if (($spec['type'] ?? 'textarea') === 'select')
                <div>
                    <flux:select x-model="actionForm.{{ $field }}" label="{{ $spec['label'] }}">
                        <option value="">{{ $spec['placeholder'] ?? __('Select approval') }}</option>
                        @foreach ($spec['options'] as $value => $optionLabel)
                            <option value="{{ $value }}">{{ $optionLabel }}</option>
                        @endforeach
                    </flux:select>
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $field }}')" x-text="errorFor('{{ $field }}')"></p>
                </div>
            @else
                <flux:field>
                    <flux:label>{{ $spec['label'] }}</flux:label>
                    <flux:textarea x-model="actionForm.{{ $field }}" rows="5" />
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $field }}')" x-text="errorFor('{{ $field }}')"></p>
                </flux:field>
            @endif
        @endforeach

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Submit Action') }}</flux:button>
        </div>
    </form>
</flux:modal>
