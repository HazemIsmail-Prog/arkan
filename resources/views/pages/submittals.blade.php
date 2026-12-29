<x-layouts.app :title="__('Submittals')">

    @php
        $actionSubmittals = auth()->user()->hasPermissionTo(\App\Support\SubmittalPermission::ACTION);
        $canViewSubmittals = collect(\App\Support\SubmittalPermission::viewScopes())
            ->contains(fn ($permission) => auth()->user()->hasPermissionTo($permission));
        $canViewSubmittalAttachments = collect(\App\Support\SubmittalPermission::attachmentViewScopes())
            ->contains(fn ($permission) => auth()->user()->hasPermissionTo($permission));
        $activeType = $activeType ?? 'tr';
        $entryPermission = \App\Support\SubmittalPermission::entryFor($activeType);
        $entrySubmittals = auth()->user()->hasPermissionTo($entryPermission);
        $activeSchema = $submittalSchemas[$activeType] ?? [];
        $activeLabel = __($activeSchema['label'] ?? strtoupper($activeType));
        $actionable = (bool) ($activeSchema['action_enabled'] ?? true);
        $tabs = [
            'tr' => ['label' => __('TR'), 'panel' => 'tr-tab-panel', 'heading' => __('Transmittal')],
            'ir' => ['label' => __('IR'), 'panel' => 'ir-tab-panel', 'heading' => __('Inspection Request')],
            'rfssa' => ['label' => __('RFSSA'), 'panel' => 'rfssa-tab-panel', 'heading' => __('Request for Site Specific Approval')],
            'rfsa' => ['label' => __('RFSA'), 'panel' => 'rfsa-tab-panel', 'heading' => __('Request for Sub-contractor Approval')],
            'mir' => ['label' => __('MIR'), 'panel' => 'mir-tab-panel', 'heading' => __('Material Inspection Request')],
            'dr' => ['label' => __('DR'), 'panel' => 'dr-tab-panel', 'heading' => __("Contractor's Daily Report")],
            'ncr' => ['label' => __('NCR'), 'panel' => 'ncr-tab-panel', 'heading' => __('Non-Conformance Report')],
            'svn' => ['label' => __('SVN'), 'panel' => 'svn-tab-panel', 'heading' => __('Safety, Health, and Environment Violation Notice')],
            'ot' => ['label' => __('OT'), 'panel' => 'ot-tab-panel', 'heading' => __("Contractor's Request to Work Outside Normal Working Hours")],
            'cpa' => ['label' => __('CPA'), 'panel' => 'cpa-tab-panel', 'heading' => __("Contractor's Payment Application")],
            'hse' => ['label' => __('HSE'), 'panel' => 'hse-tab-panel', 'heading' => __('Project Monthly HSE Statistics Report')],
        ];
    @endphp
    <script>
        window.submittalSchemas = @json($submittalSchemas);
        window.submittalNextNumbers = @json($submittalNextNumbers);
        window.submittalUnactionedCounts = @json($submittalUnactionedCounts ?? []);
        window.submittalOptions = @json($submittalOptions);
        window.trCurrentDate = @json(now()->toDateString());
        window.canTakeSubmittalsAction = @json($actionSubmittals);
    </script>

    <div>
        <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-semibold">{{ __('Submittals') }}</h2>
            </div>

            <div role="tablist" class="flex flex-wrap items-center gap-x-6 gap-y-2 border-b border-zinc-200 dark:border-zinc-700">
                @foreach ($tabs as $type => $tab)
                    @if($canViewSubmittals)
                        <a
                            href="{{ route($type.'.index') }}"
                            role="tab"
                            aria-controls="{{ $tab['panel'] }}"
                            aria-selected="{{ $activeType === $type ? 'true' : 'false' }}"
                            @class([
                                'inline-flex items-center gap-2 px-3 pt-2 pb-3 text-sm font-medium border-b-2 -mb-px',
                                'border-blue-500 text-blue-600 dark:text-blue-400' => $activeType === $type,
                                'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400' => $activeType !== $type,
                            ])
                        >
                            <span>{{ $tab['label'] }}</span>
                            <span
                                data-submittal-tab-count="{{ $type }}"
                                class="inline-flex min-w-5 items-center justify-center rounded-full bg-red-100 px-1.5 py-0.5 text-[11px] font-semibold leading-none text-red-700 dark:bg-red-900/40 dark:text-red-200"
                                @style(['display: none' => ($submittalUnactionedCounts[$type] ?? 0) === 0])
                            >{{ $submittalUnactionedCounts[$type] ?? 0 }}</span>
                        </a>
                    @endif
                @endforeach
            </div>

            @if($canViewSubmittals)
                <div id="{{ $tabs[$activeType]['panel'] }}" role="tabpanel" class="flex flex-col gap-4">
                    <div
                        class="flex flex-col gap-5"
                        @if($activeType === 'tr') x-data="trComponent()"
                        @elseif($activeType === 'ir') x-data="irComponent()"
                        @elseif($activeType === 'rfssa') x-data="rfssaComponent()"
                        @elseif($activeType === 'rfsa') x-data="rfsaComponent()"
                        @elseif($activeType === 'mir') x-data="mirComponent()"
                        @elseif($activeType === 'dr') x-data="drComponent()"
                        @elseif($activeType === 'ncr') x-data="ncrComponent()"
                        @elseif($activeType === 'svn') x-data="svnComponent()"
                        @elseif($activeType === 'ot') x-data="otComponent()"
                        @elseif($activeType === 'cpa') x-data="cpaComponent()"
                        @elseif($activeType === 'hse') x-data="hseComponent()"
                        @endif
                        x-on:attachment-updated.window="handleAttachmentUpdatedEvent"
                        x-on:attachment-added.window="handleAttachmentAddedEvent"
                        x-on:attachment-deleted.window="handleAttachmentDeletedEvent"
                    >
                        @if($activeType === 'hse')
                            @include('modals.hse-form', ['type' => $activeType, 'label' => $activeLabel, 'schema' => $activeSchema])
                        @else
                            @include('modals.submittal-form', ['type' => $activeType, 'label' => $activeLabel, 'schema' => $activeSchema])
                        @endif
                        @if($entrySubmittals && ($activeSchema['respond_enabled'] ?? false))
                            @include('modals.submittal-respond-form', [
                                'type' => $activeType,
                                'label' => $activeLabel,
                                'fields' => $submittalRespondForms[$activeType]['fields'],
                            ])
                        @endif
                        @if($actionSubmittals && $actionable)
                            @include('modals.submittal-action-form', [
                                'type' => $activeType,
                                'label' => $activeLabel,
                                'showItems' => $submittalActionForms[$activeType]['show_items'],
                                'itemActionOptions' => $submittalActionForms[$activeType]['item_action_options'],
                                'actionItemGroups' => $submittalActionForms[$activeType]['action_item_groups'] ?? [],
                                'fields' => $submittalActionForms[$activeType]['fields'],
                            ])
                        @endif

                        <template x-if="error">
                            <div class="rounded-lg bg-red-100 px-4 py-2 text-sm text-red-700 dark:bg-red-950 dark:text-red-300" x-text="error"></div>
                        </template>

                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <h3 class="text-lg font-semibold">
                                    {{ $tabs[$activeType]['heading'] }} <span class="text-gray-500 text-xs" x-text="total"></span>
                                </h3>
                                @if($actionable)
                                    <span x-show="unactionedCount > 0" x-cloak class="inline-flex items-center rounded-full bg-red-100 px-2.5 py-1 text-xs font-medium text-red-700 dark:bg-red-900/40 dark:text-red-200">
                                        <span x-text="unactionedCount"></span>
                                        <span class="ms-1">{{ __('unactioned') }}</span>
                                    </span>
                                @endif
                            </div>
                            <div class="flex items-center gap-3">
                                <flux:button
                                    variant="outline"
                                    type="button"
                                    icon="document-arrow-down"
                                    @click="exportReport"
                                >
                                    {{ __('Export PDF') }}
                                </flux:button>
                                @if($entrySubmittals)
                                    <flux:button variant="primary" @click="showCreateFormModal">
                                        {{ __('Create :type', ['type' => $activeLabel]) }}
                                    </flux:button>
                                @endif
                            </div>
                        </div>

                        <div class="flex flex-col gap-4">
                            <div class="table-container">
                                <table>
                                    <thead>
                                        @if($activeType === 'tr')
                                            <tr>
                                                <th>{{ __('TR #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.tr_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-800">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'ir')
                                            <tr>
                                                <th>{{ __('IR #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.ir_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-800">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'rfssa')
                                            <tr>
                                                <th>{{ __('RFSSA #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.rfssa_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-800">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'rfsa')
                                            <tr>
                                                <th>{{ __('RFSA #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.rfsa_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-800">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'mir')
                                            <tr>
                                                <th>{{ __('MIR #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.mir_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-800">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'dr')
                                            <tr>
                                                <th>{{ __('DR #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.dr_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'ncr')
                                            <tr>
                                                <th>{{ __('NCR #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.ncr_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-300">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'ot')
                                            <tr>
                                                <th>{{ __('OT #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.ot_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-300">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'cpa')
                                            <tr>
                                                <th>{{ __('CPA #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.cpa_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-300">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'hse')
                                            <tr>
                                                <th>{{ __('HSE #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.hse_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @elseif($activeType === 'svn')
                                            <tr>
                                                <th>{{ __('SVN #') }}</th><th>{{ __('Rev') }}</th><th>{{ __('Date') }}</th>
                                                <th>{{ __('Description') }}</th>
                                                <th>{{ __('Created By') }}</th><th>{{ __('Actioned By') }}</th><th></th>
                                            </tr>
                                            <tr>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.svn_number" /></th>
                                                <th><flux:input size="xs" placeholder="{{ __('Filter...') }}" x-model.debounce="filters.revision" /></th>
                                                <th><flux:input size="xs" type="date" x-model="filters.date" /></th>
                                                <th></th>
                                                <th></th>
                                                <th>
                                                    <label class="inline-flex items-center gap-2 text-xs font-normal text-zinc-600 dark:text-zinc-300">
                                                        <input type="checkbox" x-model="filters.unactioned_only" class="rounded border-zinc-300 text-blue-600 shadow-sm focus:ring-blue-500 dark:border-zinc-600 dark:bg-zinc-300">
                                                        <span>{{ __('Unactioned only') }}</span>
                                                    </label>
                                                </th>
                                                <th><flux:button variant="outline" @click="clearFilters">{{ __('Clear Filters') }}</flux:button></th>
                                            </tr>
                                        @endif
                                    </thead>
                                    <tbody>
                                        @if($activeType === 'tr')
                                            <template x-if="trs.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No TRs found.') }}</td></tr></template>
                                            <template x-for="tr in trs" :key="tr.id + getLastUpdatedAttachment(tr)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="tr.display_number"></td>
                                                    <td x-text="tr.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(tr.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="tr.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="tr.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="tr.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(tr.created_at)"></span>
                                                                <span x-text="formatTimeOnly(tr.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="tr.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="tr.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="tr.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(tr.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(tr.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('tr', tr)" x-text="window.submittalStatusLabel('tr', tr)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="tr.can_view_attachment">
                                                                <div x-data="{ attachable: tr, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'tr', 'onRevise' => 'showRevisionFormModal(tr)', 'onEdit' => 'showEditFormModal(tr)', 'onDelete' => 'deleteTr(tr)', 'deleting' => 'deleting === tr.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'ir')
                                            <template x-if="irs.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No IRs found.') }}</td></tr></template>
                                            <template x-for="ir in irs" :key="ir.id + getLastUpdatedAttachment(ir)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="ir.display_number"></td>
                                                    <td x-text="ir.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(ir.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="ir.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="ir.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="ir.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(ir.created_at)"></span>
                                                                <span x-text="formatTimeOnly(ir.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="ir.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="ir.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="ir.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(ir.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(ir.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('ir', ir)" x-text="window.submittalStatusLabel('ir', ir)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="ir.can_view_attachment">
                                                                <div x-data="{ attachable: ir, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'ir', 'onRevise' => 'showRevisionFormModal(ir)', 'onEdit' => 'showEditFormModal(ir)', 'onDelete' => 'deleteIr(ir)', 'deleting' => 'deleting === ir.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'rfssa')
                                            <template x-if="rfssas.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No RFSSAs found.') }}</td></tr></template>
                                            <template x-for="rfssa in rfssas" :key="rfssa.id + getLastUpdatedAttachment(rfssa)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="rfssa.display_number"></td>
                                                    <td x-text="rfssa.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(rfssa.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="rfssa.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="rfssa.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="rfssa.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(rfssa.created_at)"></span>
                                                                <span x-text="formatTimeOnly(rfssa.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="rfssa.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="rfssa.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="rfssa.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(rfssa.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(rfssa.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('rfssa', rfssa)" x-text="window.submittalStatusLabel('rfssa', rfssa)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="rfssa.can_view_attachment">
                                                                <div x-data="{ attachable: rfssa, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'rfssa', 'onRevise' => 'showRevisionFormModal(rfssa)', 'onEdit' => 'showEditFormModal(rfssa)', 'onDelete' => 'deleteRfssa(rfssa)', 'deleting' => 'deleting === rfssa.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'rfsa')
                                            <template x-if="rfsas.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No RFSAs found.') }}</td></tr></template>
                                            <template x-for="rfsa in rfsas" :key="rfsa.id + getLastUpdatedAttachment(rfsa)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="rfsa.display_number"></td>
                                                    <td x-text="rfsa.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(rfsa.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="rfsa.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="rfsa.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="rfsa.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(rfsa.created_at)"></span>
                                                                <span x-text="formatTimeOnly(rfsa.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="rfsa.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="rfsa.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="rfsa.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(rfsa.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(rfsa.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('rfsa', rfsa)" x-text="window.submittalStatusLabel('rfsa', rfsa)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="rfsa.can_view_attachment">
                                                                <div x-data="{ attachable: rfsa, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'rfsa', 'onRevise' => 'showRevisionFormModal(rfsa)', 'onEdit' => 'showEditFormModal(rfsa)', 'onDelete' => 'deleteRfsa(rfsa)', 'deleting' => 'deleting === rfsa.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'mir')
                                            <template x-if="mirs.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No MIRs found.') }}</td></tr></template>
                                            <template x-for="mir in mirs" :key="mir.id + getLastUpdatedAttachment(mir)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="mir.display_number"></td>
                                                    <td x-text="mir.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(mir.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="mir.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="mir.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="mir.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(mir.created_at)"></span>
                                                                <span x-text="formatTimeOnly(mir.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="mir.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="mir.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="mir.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(mir.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(mir.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('mir', mir)" x-text="window.submittalStatusLabel('mir', mir)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="mir.can_view_attachment">
                                                                <div x-data="{ attachable: mir, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'mir', 'onRevise' => 'showRevisionFormModal(mir)', 'onEdit' => 'showEditFormModal(mir)', 'onDelete' => 'deleteMir(mir)', 'deleting' => 'deleting === mir.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'dr')
                                            <template x-if="drs.length === 0"><tr><td colspan="6" class="text-center text-gray-400 py-8">{{ __('No DRs found.') }}</td></tr></template>
                                            <template x-for="dr in drs" :key="dr.id + getLastUpdatedAttachment(dr)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="dr.display_number"></td>
                                                    <td x-text="dr.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(dr.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="dr.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="dr.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="dr.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(dr.created_at)"></span>
                                                                <span x-text="formatTimeOnly(dr.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="dr.can_view_attachment">
                                                                <div x-data="{ attachable: dr, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'dr', 'onRevise' => 'showRevisionFormModal(dr)', 'onCopy' => 'showCopyFormModal(dr)', 'onEdit' => 'showEditFormModal(dr)', 'onDelete' => 'deleteDr(dr)', 'deleting' => 'deleting === dr.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'ncr')
                                            <template x-if="ncrs.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No NCRs found.') }}</td></tr></template>
                                            <template x-for="ncr in ncrs" :key="ncr.id + getLastUpdatedAttachment(ncr)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="ncr.display_number"></td>
                                                    <td x-text="ncr.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(ncr.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="ncr.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="ncr.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="ncr.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(ncr.created_at)"></span>
                                                                <span x-text="formatTimeOnly(ncr.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="ncr.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="ncr.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="ncr.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(ncr.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(ncr.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('ncr', ncr)" x-text="window.submittalStatusLabel('ncr', ncr)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="ncr.can_view_attachment">
                                                                <div x-data="{ attachable: ncr, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'ncr', 'onRevise' => 'showRevisionFormModal(ncr)', 'onRespond' => 'showRespondFormModal(ncr)', 'onEdit' => 'showEditFormModal(ncr)', 'onDelete' => 'deleteNcr(ncr)', 'deleting' => 'deleting === ncr.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'ot')
                                            <template x-if="ots.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No OTs found.') }}</td></tr></template>
                                            <template x-for="ot in ots" :key="ot.id + getLastUpdatedAttachment(ot)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="ot.display_number"></td>
                                                    <td x-text="ot.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(ot.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="ot.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="ot.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="ot.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(ot.created_at)"></span>
                                                                <span x-text="formatTimeOnly(ot.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="ot.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="ot.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="ot.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(ot.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(ot.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('ot', ot)" x-text="window.submittalStatusLabel('ot', ot)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="ot.can_view_attachment">
                                                                <div x-data="{ attachable: ot, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'ot', 'onRevise' => 'showRevisionFormModal(ot)', 'onEdit' => 'showEditFormModal(ot)', 'onDelete' => 'deleteOt(ot)', 'deleting' => 'deleting === ot.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'cpa')
                                            <template x-if="cpas.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No CPAs found.') }}</td></tr></template>
                                            <template x-for="cpa in cpas" :key="cpa.id + getLastUpdatedAttachment(cpa)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="cpa.display_number"></td>
                                                    <td x-text="cpa.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(cpa.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="cpa.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="cpa.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="cpa.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(cpa.created_at)"></span>
                                                                <span x-text="formatTimeOnly(cpa.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="cpa.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="cpa.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="cpa.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(cpa.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(cpa.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('cpa', cpa)" x-text="window.submittalStatusLabel('cpa', cpa)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="cpa.can_view_attachment">
                                                                <div x-data="{ attachable: cpa, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'cpa', 'onRevise' => 'showRevisionFormModal(cpa)', 'onEdit' => 'showEditFormModal(cpa)', 'onDelete' => 'deleteCpa(cpa)', 'deleting' => 'deleting === cpa.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'hse')
                                            <template x-if="hses.length === 0"><tr><td colspan="6" class="text-center text-gray-400 py-8">{{ __('No HSEs found.') }}</td></tr></template>
                                            <template x-for="hse in hses" :key="hse.id + getLastUpdatedAttachment(hse)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="hse.display_number"></td>
                                                    <td x-text="hse.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(hse.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="hse.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="hse.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="hse.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(hse.created_at)"></span>
                                                                <span x-text="formatTimeOnly(hse.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="hse.can_view_attachment">
                                                                <div x-data="{ attachable: hse, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'hse', 'onRevise' => 'showRevisionFormModal(hse)', 'onEdit' => 'showEditFormModal(hse)', 'onDelete' => 'deleteHse(hse)', 'deleting' => 'deleting === hse.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @elseif($activeType === 'svn')
                                            <template x-if="svns.length === 0"><tr><td colspan="7" class="text-center text-gray-400 py-8">{{ __('No SVNs found.') }}</td></tr></template>
                                            <template x-for="svn in svns" :key="svn.id + getLastUpdatedAttachment(svn)">
                                                <tr>
                                                    <td class="whitespace-nowrap" x-text="svn.display_number"></td>
                                                    <td x-text="svn.revision"></td>
                                                    <td class="whitespace-nowrap" x-text="formatDate(svn.date)"></td>
                                                    <td class="align-top whitespace-pre-line" x-text="svn.description || '—'"></td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="svn.creator?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="svn.creator?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs text-zinc-500 dark:text-zinc-400">
                                                                <span class="font-medium text-zinc-600 dark:text-zinc-300" x-text="formatDateOnly(svn.created_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(svn.created_at)"></span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="align-top">
                                                        <div class="min-w-44 py-1">
                                                            <div class="text-sm font-medium text-zinc-900 dark:text-zinc-100" x-text="svn.actioner?.name || '—'"></div>
                                                            <div class="text-[11px] font-medium uppercase tracking-[0.08em] text-zinc-400 dark:text-zinc-500" x-text="svn.actioner?.company_name || ''"></div>
                                                            <div class="mt-2 flex flex-col text-xs" x-show="svn.actioned_at">
                                                                <span class="font-medium text-emerald-700 dark:text-emerald-300" x-text="formatDateOnly(svn.actioned_at)"></span>
                                                                <span class="text-zinc-500 dark:text-zinc-400" x-text="formatTimeOnly(svn.actioned_at)"></span>
                                                            </div>
                                                            <span class="mt-2 inline-flex w-fit items-center rounded-full px-2.5 py-1 text-xs font-medium" :class="window.submittalStatusClass('svn', svn)" x-text="window.submittalStatusLabel('svn', svn)"></span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="flex flex-col items-end gap-2">
                                                            <template x-if="svn.can_view_attachment">
                                                                <div x-data="{ attachable: svn, attachable_type: 'submittal' }">
                                                                    @include('includes.attachments-list')
                                                                </div>
                                                            </template>
                                                            <div class="flex gap-1 justify-end items-center">
                                                                @include('includes.submittal-row-actions', ['record' => 'svn', 'onRevise' => 'showRevisionFormModal(svn)', 'onRespond' => 'showRespondFormModal(svn)', 'onEdit' => 'showEditFormModal(svn)', 'onDelete' => 'deleteSvn(svn)', 'deleting' => 'deleting === svn.id'])
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </template>
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                            <flux:button
                                variant="outline"
                                @click="loadMore"
                                x-bind:disabled="current_page === last_page"
                                x-show="current_page < last_page"
                            >
                                {{ __('Load More') }}
                            </flux:button>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @include('modals.attachment-form')

</x-layouts.app>
