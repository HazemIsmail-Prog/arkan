@php
    $entryFields = collect($schema['fields'] ?? [])
        ->filter(fn (array $field): bool => ($field['context'] ?? '') === 'entry')
        ->values();
    $itemFields = collect($schema['items']['fields'] ?? [])
        ->filter(fn (array $field): bool => ($field['context'] ?? '') === 'entry')
        ->values();
    $itemFieldsByKey = $itemFields->keyBy('key');
    $itemGroups = $schema['items']['groups'] ?? [];
    $hasItems = (bool) ($schema['has_items'] ?? false);
    $hasDescriptionField = collect($schema['fields'] ?? [])
        ->contains(fn (array $field): bool => ($field['request_key'] ?? $field['key'] ?? '') === 'description');
@endphp

<flux:modal name="{{ $type }}-form-modal" variant="flyout" x-on:close="form = getEmptyForm(); clearFormErrors()">
    <form @submit.prevent="submitForm" class="space-y-6" x-bind:disabled="submitting">
        <template x-if="form.id">
            <flux:heading size="lg">{{ __('Update :type', ['type' => $label]) }}</flux:heading>
        </template>
        <template x-if="!form.id">
            <flux:heading size="lg">{{ __('Create :type', ['type' => $label]) }}</flux:heading>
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

        @unless ($hasDescriptionField)
            <flux:field>
                <flux:label>{{ __('Description') }}</flux:label>
                <flux:textarea x-model="form.description" rows="3" />
                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('description')" x-text="errorFor('description')"></p>
            </flux:field>
        @endunless

        <div class="grid grid-cols-2 gap-4">
            @foreach ($entryFields as $field)
                @php
                    $key = $field['key'];
                    $labelText = __($field['label']['en'] ?? $key);
                    $inputType = $field['input_type'] ?? 'text';
                    $options = $field['options'] ?? [];
                    $isWide = in_array($inputType, ['textarea', 'multiselect'], true);
                @endphp
                <div @class(['col-span-2' => $isWide])>
                    @if ($inputType === 'textarea')
                        <flux:field>
                            <flux:label>{{ $labelText }}</flux:label>
                            <flux:textarea x-model="form.{{ $key }}" rows="3" :required="$field['required']" />
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $key }}')" x-text="errorFor('{{ $key }}')"></p>
                        </flux:field>
                    @elseif ($inputType === 'select')
                        <flux:select x-model="form.{{ $key }}" label="{{ $labelText }}" :required="$field['required']">
                            <option value="">{{ __('Select...') }}</option>
                            @foreach ($options as $value => $optionLabel)
                                <option value="{{ $value }}">{{ __($optionLabel) }}</option>
                            @endforeach
                        </flux:select>
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $key }}')" x-text="errorFor('{{ $key }}')"></p>
                    @elseif ($inputType === 'multiselect')
                        <flux:field>
                            <flux:label>{{ $labelText }}</flux:label>
                            <div class="grid grid-cols-2 gap-2 mt-1">
                                @foreach ($options as $value => $optionLabel)
                                    <label class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-300">
                                        <input type="checkbox" class="size-4 rounded border-zinc-300" x-model="form.{{ $key }}" value="{{ $value }}" />
                                        <span>{{ __($optionLabel) }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $key }}')" x-text="errorFor('{{ $key }}')"></p>
                        </flux:field>
                    @else
                        <flux:input x-model="form.{{ $key }}" type="{{ $inputType === 'date' ? 'date' : ($inputType === 'number' ? 'number' : 'text') }}" step="{{ $inputType === 'number' ? '0.001' : '1' }}" label="{{ $labelText }}" :required="$field['required']" />
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $key }}')" x-text="errorFor('{{ $key }}')"></p>
                    @endif
                </div>
            @endforeach
        </div>

        @if ($hasItems && $itemGroups !== [])
            @foreach ($itemGroups as $groupKey => $group)
                @php
                    $groupLabel = __($group['label']['en'] ?? $groupKey);
                    $groupFields = collect($group['fields'] ?? [])
                        ->map(fn (string $fieldKey) => $itemFieldsByKey->get($fieldKey))
                        ->filter()
                        ->values();
                @endphp
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <flux:heading size="sm">{{ $groupLabel }}</flux:heading>
                        <flux:button type="button" size="sm" variant="outline" @click="addItem('{{ $groupKey }}')" x-bind:disabled="groupIsFull('{{ $groupKey }}')">
                            {{ __('Add Row') }}
                        </flux:button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr>
                                    <th class="px-2 py-1 text-left">#</th>
                                    @foreach ($groupFields as $field)
                                        <th class="px-2 py-1 text-left">{{ __($field['label']['en'] ?? $field['key']) }}</th>
                                    @endforeach
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="entry in itemsForGroup('{{ $groupKey }}')" :key="entry.item.id || ('{{ $groupKey }}-' + entry.index)">
                                    <tr class="align-top">
                                        <td class="px-2 py-1" x-text="groupItemNumber('{{ $groupKey }}', entry.index)"></td>
                                        @foreach ($groupFields as $field)
                                            @php
                                                $key = $field['key'];
                                                $inputType = $field['input_type'] ?? 'text';
                                                $options = $field['options'] ?? [];
                                            @endphp
                                            <td class="px-2 py-1">
                                                @if ($inputType === 'textarea')
                                                    <flux:textarea x-model="entry.item.{{ $key }}" rows="2" />
                                                @elseif ($inputType === 'select')
                                                    <flux:select x-model="entry.item.{{ $key }}">
                                                        <option value="">-</option>
                                                        @foreach ($options as $value => $optionLabel)
                                                            <option value="{{ $value }}">{{ __($optionLabel) }}</option>
                                                        @endforeach
                                                    </flux:select>
                                                @else
                                                    <flux:input x-model="entry.item.{{ $key }}" type="{{ $inputType === 'number' ? 'number' : ($inputType === 'date' ? 'date' : 'text') }}" step="{{ $inputType === 'number' ? '0.001' : '1' }}" />
                                                @endif
                                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + entry.index + '.{{ $key }}')" x-text="errorFor('items.' + entry.index + '.{{ $key }}')"></p>
                                            </td>
                                        @endforeach
                                        <td class="px-2 py-1">
                                            <flux:button type="button" size="xs" variant="danger" @click="removeItem(entry.index)">{{ __('Remove') }}</flux:button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="groupItemError('{{ $groupKey }}')" x-text="groupItemError('{{ $groupKey }}')"></p>
                </div>
            @endforeach
            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items')" x-text="errorFor('items')"></p>
        @elseif ($hasItems)
            <div class="flex items-center justify-between">
                <flux:heading size="sm">{{ __('Items') }}</flux:heading>
                <flux:button type="button" size="sm" variant="outline" @click="addItem">{{ __('Add Item') }}</flux:button>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr>
                            <th class="px-2 py-1 text-left">#</th>
                            @foreach ($itemFields as $field)
                                <th class="px-2 py-1 text-left">{{ __($field['label']['en'] ?? $field['key']) }}</th>
                            @endforeach
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(item, index) in form.items" :key="item.id || ('new-' + index)">
                            <tr class="align-top">
                                <td class="px-2 py-1" x-text="index + 1"></td>
                                @foreach ($itemFields as $field)
                                    @php
                                        $key = $field['key'];
                                        $inputType = $field['input_type'] ?? 'text';
                                        $options = $field['options'] ?? [];
                                    @endphp
                                    <td class="px-2 py-1">
                                        @if ($inputType === 'textarea')
                                            <flux:textarea x-model="form.items[index].{{ $key }}" rows="2" />
                                        @elseif ($inputType === 'select')
                                            <flux:select x-model="form.items[index].{{ $key }}">
                                                <option value="">-</option>
                                                @foreach ($options as $value => $optionLabel)
                                                    <option value="{{ $value }}">{{ __($optionLabel) }}</option>
                                                @endforeach
                                            </flux:select>
                                        @else
                                            <flux:input x-model="form.items[index].{{ $key }}" type="{{ $inputType === 'number' ? 'number' : ($inputType === 'date' ? 'date' : 'text') }}" step="{{ $inputType === 'number' ? '0.001' : '1' }}" />
                                        @endif
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items.' + index + '.{{ $key }}')" x-text="errorFor('items.' + index + '.{{ $key }}')"></p>
                                    </td>
                                @endforeach
                                <td class="px-2 py-1">
                                    <flux:button type="button" size="xs" variant="danger" @click="removeItem(index)">{{ __('Remove') }}</flux:button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('items')" x-text="errorFor('items')"></p>
        @endif

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>
