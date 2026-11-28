<x-layouts.app :title="__('Submittals')">

    @php
        $trOptions = config('tr-template.options');
        $entrySubmittals = auth()->user()->hasPermissionTo(\App\Support\SubmittalPermission::ENTRY);
        $actionSubmittals = auth()->user()->hasPermissionTo(\App\Support\SubmittalPermission::ACTION);
        $canViewSubmittals = collect(\App\Support\SubmittalPermission::viewScopes())
            ->contains(fn ($permission) => auth()->user()->hasPermissionTo($permission));
        $canViewSubmittalAttachments = collect(\App\Support\SubmittalPermission::attachmentViewScopes())
            ->contains(fn ($permission) => auth()->user()->hasPermissionTo($permission));
    @endphp
    <script>
        window.trOptions = @json($trOptions);
        window.trNextNumber = @json($nextTrNumber);
        window.trCurrentDate = @json(now()->toDateString());
        window.canTakeSubmittalsAction = @json($actionSubmittals);
        window.irNextNumber = @json($nextIrNumber);
        window.rfssaNextNumber = @json($nextRfssaNumber);
        window.rfsaNextNumber = @json($nextRfsaNumber);
        window.mirNextNumber = @json($nextMirNumber);
        window.submittalsDefaultTab = @json(
            request()->routeIs('mir.*')
                ? 'mir'
                : (request()->routeIs('rfsa.*')
                    ? 'rfsa'
                    : (request()->routeIs('rfssa.*')
                        ? 'rfssa'
                        : (request()->routeIs('ir.*') ? 'ir' : 'tr')))
        );
    </script>

    <div x-data="submittalsComponent()">
        <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

            <!-- header -->
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-2xl font-semibold">{{ __('Submittals') }}</h2>
            </div>

            <!-- tabs -->
            <div role="tablist" class="flex items-center gap-4 border-b border-zinc-200 dark:border-zinc-700">
                @if($canViewSubmittals)
                    <button
                        type="button"
                        role="tab"
                        aria-controls="tr-tab-panel"
                        x-bind:aria-selected="activeTab === 'tr'"
                        x-on:click="activeTab = 'tr'"
                        class="px-1 pb-2 text-sm font-medium border-b-2 -mb-px"
                        x-bind:class="activeTab === 'tr'
                            ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                            : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400'"
                    >
                        {{ __('TR') }}
                    </button>
                @endif
                @if($canViewSubmittals)
                    <button
                        type="button"
                        role="tab"
                        aria-controls="ir-tab-panel"
                        x-bind:aria-selected="activeTab === 'ir'"
                        x-on:click="activeTab = 'ir'"
                        class="px-1 pb-2 text-sm font-medium border-b-2 -mb-px"
                        x-bind:class="activeTab === 'ir'
                            ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                            : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400'"
                    >
                        {{ __('IR') }}
                    </button>
                @endif
                @if($canViewSubmittals)
                    <button
                        type="button"
                        role="tab"
                        aria-controls="rfssa-tab-panel"
                        x-bind:aria-selected="activeTab === 'rfssa'"
                        x-on:click="activeTab = 'rfssa'"
                        class="px-1 pb-2 text-sm font-medium border-b-2 -mb-px"
                        x-bind:class="activeTab === 'rfssa'
                            ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                            : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400'"
                    >
                        {{ __('RFSSA') }}
                    </button>
                @endif
                @if($canViewSubmittals)
                    <button
                        type="button"
                        role="tab"
                        aria-controls="rfsa-tab-panel"
                        x-bind:aria-selected="activeTab === 'rfsa'"
                        x-on:click="activeTab = 'rfsa'"
                        class="px-1 pb-2 text-sm font-medium border-b-2 -mb-px"
                        x-bind:class="activeTab === 'rfsa'
                            ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                            : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400'"
                    >
                        {{ __('RFSA') }}
                    </button>
                @endif
                @if($canViewSubmittals)
                    <button
                        type="button"
                        role="tab"
                        aria-controls="mir-tab-panel"
                        x-bind:aria-selected="activeTab === 'mir'"
                        x-on:click="activeTab = 'mir'"
                        class="px-1 pb-2 text-sm font-medium border-b-2 -mb-px"
                        x-bind:class="activeTab === 'mir'
                            ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                            : 'border-transparent text-zinc-500 hover:text-zinc-700 dark:text-zinc-400'"
                    >
                        {{ __('MIR') }}
                    </button>
                @endif
            </div>

            @if($canViewSubmittals)
                <div id="tr-tab-panel" role="tabpanel" x-show="activeTab === 'tr'" class="flex flex-col gap-4">
                    <div
                        x-data="trComponent()"
                        x-on:attachment-updated.window="handleAttachmentUpdatedEvent"
                        x-on:attachment-added.window="handleAttachmentAddedEvent"
                        x-on:attachment-deleted.window="handleAttachmentDeletedEvent"
                    >
                        @include('modals.tr-form')
                        @if($actionSubmittals)
                            @include('modals.submittal-action-form', [
                                'type' => 'tr',
                                'label' => __('TR'),
                                'showItems' => true,
                                'itemActionOptions' => config('tr-template.options.action'),
                                'fields' => [
                                    'engineer_approval_comments' => [
                                        'label' => __("Engineer's Representative Approval / Comments"),
                                    ],
                                ],
                            ])
                        @endif

                        <template x-if="error">
                            <div class="rounded-lg bg-red-100 px-4 py-2 text-sm text-red-700 dark:bg-red-950 dark:text-red-300" x-text="error"></div>
                        </template>

                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">
                                {{ __('Transmittal') }} <span class="text-gray-500 text-xs" x-text="total"></span>
                            </h3>
                            @if($entrySubmittals)
                                <flux:button variant="primary" @click="showCreateFormModal">
                                    {{ __('Create TR') }}
                                </flux:button>
                            @endif
                        </div>

                        <!-- tr table -->
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                            <div x-on:click="setSorting('tr_number')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'tr_number' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'tr_number' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'tr_number'" />
                                                <div>{{ __('TR Number') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('revision')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'revision'" />
                                                <div>{{ __('Revision') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('date')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'date'" />
                                                <div>{{ __('Date') }}</div>
                                            </div>
                                        </th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Actioned By') }}</th>
                                        @if($canViewSubmittalAttachments)
                                            <th>{{ __('Attachments') }}</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th><flux:input x-model="filters.tr_number" /></th>
                                        <th><flux:input x-model="filters.revision" /></th>
                                        <th><flux:input x-model="filters.date" type="date" /></th>
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <flux:button variant="outline" @click="clearFilters">
                                                {{ __('Clear Filters') }}
                                            </flux:button>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="trs.length === 0">
                                        <tr>
                                            <td colspan="7" class="text-center text-gray-400 py-8">
                                                {{ __('No TRs found.') }}
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-for="tr in trs" :key="tr.id + getLastUpdatedAttachment(tr)">
                                        <tr>
                                            <td class="whitespace-nowrap" x-text="tr.tr_number"></td>
                                            <td x-text="tr.revision"></td>
                                            <td class="whitespace-nowrap" x-text="formatDate(tr.date)"></td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="tr.creator?.name || '—'"></div>
                                                <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(tr.created_at)"></div>
                                            </td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="tr.actioner?.name || '—'"></div>
                                                <template x-if="tr.actioned_at">
                                                    <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(tr.actioned_at)"></div>
                                                </template>
                                            </td>
                                            <td>
                                                <template x-if="tr.can_view_attachment">
                                                    <div x-data="{attachable: tr, attachable_type: 'tr'}">
                                                        <div class="flex flex-col gap-2">
                                                            @include('includes.attachments-list')
                                                        </div>
                                                    </div>
                                                </template>
                                            </td>
                                            <td>
                                                @include('includes.submittal-row-actions', [
                                                    'record' => 'tr',
                                                    'deleteMethod' => 'deleteTr',
                                                ])
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex justify-end mt-4">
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

            @if($canViewSubmittals)
                <div id="ir-tab-panel" role="tabpanel" x-show="activeTab === 'ir'" class="flex flex-col gap-4">
                    <div
                        x-data="irComponent()"
                        x-on:attachment-updated.window="handleAttachmentUpdatedEvent"
                        x-on:attachment-added.window="handleAttachmentAddedEvent"
                        x-on:attachment-deleted.window="handleAttachmentDeletedEvent"
                    >
                        @include('modals.ir-form')
                        @if($actionSubmittals)
                            @include('modals.submittal-action-form', [
                                'type' => 'ir',
                                'label' => __('IR'),
                                'fields' => [
                                    'approval' => [
                                        'type' => 'select',
                                        'label' => __('Approval'),
                                        'options' => [
                                            'approved' => __('Approved'),
                                            'not_approved' => __('Not Approved'),
                                            'approved_as_noted' => __('Approved, as Noted'),
                                        ],
                                    ],
                                    'engineer_comments' => [
                                        'label' => __("Engineer Representative's Comments"),
                                    ],
                                ],
                            ])
                        @endif

                        <template x-if="error">
                            <div class="rounded-lg bg-red-100 px-4 py-2 text-sm text-red-700 dark:bg-red-950 dark:text-red-300" x-text="error"></div>
                        </template>

                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">
                                {{ __('Inspection Request') }} <span class="text-gray-500 text-xs" x-text="total"></span>
                            </h3>
                            @if($entrySubmittals)
                                <flux:button variant="primary" @click="showCreateFormModal">
                                    {{ __('Create IR') }}
                                </flux:button>
                            @endif
                        </div>

                        <!-- ir table -->
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                            <div x-on:click="setSorting('ir_number')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'ir_number' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'ir_number' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'ir_number'" />
                                                <div>{{ __('IR Number') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('revision')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'revision'" />
                                                <div>{{ __('Revision') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('date')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'date'" />
                                                <div>{{ __('Date') }}</div>
                                            </div>
                                        </th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Actioned By') }}</th>
                                        @if($canViewSubmittalAttachments)
                                            <th>{{ __('Attachments') }}</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th><flux:input x-model="filters.ir_number" /></th>
                                        <th><flux:input x-model="filters.revision" /></th>
                                        <th><flux:input x-model="filters.date" type="date" /></th>
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <flux:button variant="outline" @click="clearFilters">
                                                {{ __('Clear Filters') }}
                                            </flux:button>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="irs.length === 0">
                                        <tr>
                                            <td colspan="7" class="text-center text-gray-400 py-8">
                                                {{ __('No IRs found.') }}
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-for="ir in irs" :key="ir.id + getLastUpdatedAttachment(ir)">
                                        <tr>
                                            <td class="whitespace-nowrap" x-text="ir.ir_number"></td>
                                            <td x-text="ir.revision"></td>
                                            <td class="whitespace-nowrap" x-text="formatDate(ir.date)"></td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="ir.creator?.name || '—'"></div>
                                                <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(ir.created_at)"></div>
                                            </td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="ir.actioner?.name || '—'"></div>
                                                <template x-if="ir.actioned_at">
                                                    <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(ir.actioned_at)"></div>
                                                </template>
                                            </td>
                                            <td>
                                                <template x-if="ir.can_view_attachment">
                                                    <div x-data="{attachable: ir, attachable_type: 'ir'}">
                                                        <div class="flex flex-col gap-2">
                                                            @include('includes.attachments-list')
                                                        </div>
                                                    </div>
                                                </template>
                                            </td>
                                            <td>
                                                @include('includes.submittal-row-actions', [
                                                    'record' => 'ir',
                                                    'deleteMethod' => 'deleteIr',
                                                ])
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex justify-end mt-4">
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

            @if($canViewSubmittals)
                <div id="rfssa-tab-panel" role="tabpanel" x-show="activeTab === 'rfssa'" class="flex flex-col gap-4">
                    <div
                        x-data="rfssaComponent()"
                        x-on:attachment-updated.window="handleAttachmentUpdatedEvent"
                        x-on:attachment-added.window="handleAttachmentAddedEvent"
                        x-on:attachment-deleted.window="handleAttachmentDeletedEvent"
                    >
                        @include('modals.rfssa-form')
                        @if($actionSubmittals)
                            @include('modals.submittal-action-form', [
                                'type' => 'rfssa',
                                'label' => __('RFSSA'),
                                'fields' => [
                                    'approval' => [
                                        'type' => 'select',
                                        'label' => __('Approval'),
                                        'options' => [
                                            'approved' => __('Approved'),
                                            'approved_as_noted' => __('Approved, as Noted'),
                                            'not_approved' => __('Not Approved'),
                                            'incomplete_data_resubmit' => __('Incomplete Data, Resubmit'),
                                        ],
                                    ],
                                    'engineer_comments' => [
                                        'label' => __("Engineer Representative's/Client's Comments"),
                                    ],
                                ],
                            ])
                        @endif

                        <template x-if="error">
                            <div class="rounded-lg bg-red-100 px-4 py-2 text-sm text-red-700 dark:bg-red-950 dark:text-red-300" x-text="error"></div>
                        </template>

                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">
                                {{ __('Request for Site Specific Approval') }} <span class="text-gray-500 text-xs" x-text="total"></span>
                            </h3>
                            @if($entrySubmittals)
                                <flux:button variant="primary" @click="showCreateFormModal">
                                    {{ __('Create RFSSA') }}
                                </flux:button>
                            @endif
                        </div>

                        <!-- rfssa table -->
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                            <div x-on:click="setSorting('rfssa_number')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'rfssa_number' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'rfssa_number' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'rfssa_number'" />
                                                <div>{{ __('RFSSA Number') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('revision')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'revision'" />
                                                <div>{{ __('Revision') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('date')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'date'" />
                                                <div>{{ __('Date') }}</div>
                                            </div>
                                        </th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Actioned By') }}</th>
                                        @if($canViewSubmittalAttachments)
                                            <th>{{ __('Attachments') }}</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th><flux:input x-model="filters.rfssa_number" /></th>
                                        <th><flux:input x-model="filters.revision" /></th>
                                        <th><flux:input x-model="filters.date" type="date" /></th>
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <flux:button variant="outline" @click="clearFilters">
                                                {{ __('Clear Filters') }}
                                            </flux:button>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="rfssas.length === 0">
                                        <tr>
                                            <td colspan="7" class="text-center text-gray-400 py-8">
                                                {{ __('No RFSSAs found.') }}
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-for="rfssa in rfssas" :key="rfssa.id + getLastUpdatedAttachment(rfssa)">
                                        <tr>
                                            <td class="whitespace-nowrap" x-text="rfssa.rfssa_number"></td>
                                            <td x-text="rfssa.revision"></td>
                                            <td class="whitespace-nowrap" x-text="formatDate(rfssa.date)"></td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="rfssa.creator?.name || '—'"></div>
                                                <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(rfssa.created_at)"></div>
                                            </td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="rfssa.actioner?.name || '—'"></div>
                                                <template x-if="rfssa.actioned_at">
                                                    <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(rfssa.actioned_at)"></div>
                                                </template>
                                            </td>
                                            <td>
                                                <template x-if="rfssa.can_view_attachment">
                                                    <div x-data="{attachable: rfssa, attachable_type: 'rfssa'}">
                                                        <div class="flex flex-col gap-2">
                                                            @include('includes.attachments-list')
                                                        </div>
                                                    </div>
                                                </template>
                                            </td>
                                            <td>
                                                @include('includes.submittal-row-actions', [
                                                    'record' => 'rfssa',
                                                    'deleteMethod' => 'deleteRfssa',
                                                ])
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex justify-end mt-4">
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

            @if($canViewSubmittals)
                <div id="rfsa-tab-panel" role="tabpanel" x-show="activeTab === 'rfsa'" class="flex flex-col gap-4">
                    <div
                        x-data="rfsaComponent()"
                        x-on:attachment-updated.window="handleAttachmentUpdatedEvent"
                        x-on:attachment-added.window="handleAttachmentAddedEvent"
                        x-on:attachment-deleted.window="handleAttachmentDeletedEvent"
                    >
                        @include('modals.rfsa-form')
                        @if($actionSubmittals)
                            @include('modals.submittal-action-form', [
                                'type' => 'rfsa',
                                'label' => __('RFSA'),
                                'fields' => [
                                    'approval' => [
                                        'type' => 'select',
                                        'label' => __('Approval'),
                                        'options' => [
                                            'approved' => __('Approved'),
                                            'approved_as_noted' => __('Approved, as Noted'),
                                            'approved_as_noted_resubmit' => __('Approved as Noted, Resubmit'),
                                            'information_required' => __('Information Required'),
                                            'for_information' => __('For Information'),
                                            'not_approved' => __('Not Approved'),
                                        ],
                                    ],
                                    'engineer_response' => [
                                        'label' => __("Engineer Representative's Response"),
                                    ],
                                ],
                            ])
                        @endif

                        <template x-if="error">
                            <div class="rounded-lg bg-red-100 px-4 py-2 text-sm text-red-700 dark:bg-red-950 dark:text-red-300" x-text="error"></div>
                        </template>

                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">
                                {{ __('Request for Subcontractor Approval') }} <span class="text-gray-500 text-xs" x-text="total"></span>
                            </h3>
                            @if($entrySubmittals)
                                <flux:button variant="primary" @click="showCreateFormModal">
                                    {{ __('Create RFSA') }}
                                </flux:button>
                            @endif
                        </div>

                        <!-- rfsa table -->
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                            <div x-on:click="setSorting('rfsa_number')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'rfsa_number' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'rfsa_number' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'rfsa_number'" />
                                                <div>{{ __('RFSA Number') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('revision')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'revision'" />
                                                <div>{{ __('Revision') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('date')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'date'" />
                                                <div>{{ __('Date') }}</div>
                                            </div>
                                        </th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Actioned By') }}</th>
                                        @if($canViewSubmittalAttachments)
                                            <th>{{ __('Attachments') }}</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th><flux:input x-model="filters.rfsa_number" /></th>
                                        <th><flux:input x-model="filters.revision" /></th>
                                        <th><flux:input x-model="filters.date" type="date" /></th>
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <flux:button variant="outline" @click="clearFilters">
                                                {{ __('Clear Filters') }}
                                            </flux:button>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="rfsas.length === 0">
                                        <tr>
                                            <td colspan="7" class="text-center text-gray-400 py-8">
                                                {{ __('No RFSAs found.') }}
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-for="rfsa in rfsas" :key="rfsa.id + getLastUpdatedAttachment(rfsa)">
                                        <tr>
                                            <td class="whitespace-nowrap" x-text="rfsa.rfsa_number"></td>
                                            <td x-text="rfsa.revision"></td>
                                            <td class="whitespace-nowrap" x-text="formatDate(rfsa.date)"></td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="rfsa.creator?.name || '—'"></div>
                                                <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(rfsa.created_at)"></div>
                                            </td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="rfsa.actioner?.name || '—'"></div>
                                                <template x-if="rfsa.actioned_at">
                                                    <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(rfsa.actioned_at)"></div>
                                                </template>
                                            </td>
                                            <td>
                                                <template x-if="rfsa.can_view_attachment">
                                                    <div x-data="{attachable: rfsa, attachable_type: 'rfsa'}">
                                                        <div class="flex flex-col gap-2">
                                                            @include('includes.attachments-list')
                                                        </div>
                                                    </div>
                                                </template>
                                            </td>
                                            <td>
                                                @include('includes.submittal-row-actions', [
                                                    'record' => 'rfsa',
                                                    'deleteMethod' => 'deleteRfsa',
                                                ])
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex justify-end mt-4">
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

            @if($canViewSubmittals)
                <div id="mir-tab-panel" role="tabpanel" x-show="activeTab === 'mir'" class="flex flex-col gap-4">
                    <div
                        x-data="mirComponent()"
                        x-on:attachment-updated.window="handleAttachmentUpdatedEvent"
                        x-on:attachment-added.window="handleAttachmentAddedEvent"
                        x-on:attachment-deleted.window="handleAttachmentDeletedEvent"
                    >
                        @include('modals.mir-form')
                        @if($actionSubmittals)
                            @include('modals.submittal-action-form', [
                                'type' => 'mir',
                                'label' => __('MIR'),
                                'fields' => [
                                    'engineer_approval_comments' => [
                                        'label' => __("Engineer Representative's Approval/Comments"),
                                    ],
                                ],
                            ])
                        @endif

                        <template x-if="error">
                            <div class="rounded-lg bg-red-100 px-4 py-2 text-sm text-red-700 dark:bg-red-950 dark:text-red-300" x-text="error"></div>
                        </template>

                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold">
                                {{ __('Material Inspection Request') }} <span class="text-gray-500 text-xs" x-text="total"></span>
                            </h3>
                            @if($entrySubmittals)
                                <flux:button variant="primary" @click="showCreateFormModal">
                                    {{ __('Create MIR') }}
                                </flux:button>
                            @endif
                        </div>

                        <!-- mir table -->
                        <div class="table-container">
                            <table>
                                <thead>
                                    <tr>
                                        <th>
                                            <div x-on:click="setSorting('mir_number')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'mir_number' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'mir_number' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'mir_number'" />
                                                <div>{{ __('MIR Number') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('revision')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'revision' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'revision'" />
                                                <div>{{ __('Revision') }}</div>
                                            </div>
                                        </th>
                                        <th>
                                            <div x-on:click="setSorting('date')" class="flex items-center gap-1 cursor-pointer">
                                                <flux:icon.bars-arrow-down class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'desc'" />
                                                <flux:icon.bars-arrow-up class="size-4" x-show="filters.sort === 'date' && filters.sort_direction === 'asc'" />
                                                <flux:icon.arrows-up-down class="size-4" x-show="filters.sort !== 'date'" />
                                                <div>{{ __('Date') }}</div>
                                            </div>
                                        </th>
                                        <th>{{ __('Created By') }}</th>
                                        <th>{{ __('Actioned By') }}</th>
                                        @if($canViewSubmittalAttachments)
                                            <th>{{ __('Attachments') }}</th>
                                        @else
                                            <th></th>
                                        @endif
                                        <th></th>
                                    </tr>
                                    <tr>
                                        <th><flux:input x-model="filters.mir_number" /></th>
                                        <th><flux:input x-model="filters.revision" /></th>
                                        <th><flux:input x-model="filters.date" type="date" /></th>
                                        <th></th>
                                        <th></th>
                                        <th>
                                            <flux:button variant="outline" @click="clearFilters">
                                                {{ __('Clear Filters') }}
                                            </flux:button>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-if="mirs.length === 0">
                                        <tr>
                                            <td colspan="7" class="text-center text-gray-400 py-8">
                                                {{ __('No MIRs found.') }}
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-for="mir in mirs" :key="mir.id + getLastUpdatedAttachment(mir)">
                                        <tr>
                                            <td class="whitespace-nowrap" x-text="mir.mir_number"></td>
                                            <td x-text="mir.revision"></td>
                                            <td class="whitespace-nowrap" x-text="formatDate(mir.date)"></td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="mir.creator?.name || '—'"></div>
                                                <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(mir.created_at)"></div>
                                            </td>
                                            <td class="whitespace-nowrap">
                                                <div x-text="mir.actioner?.name || '—'"></div>
                                                <template x-if="mir.actioned_at">
                                                    <div class="text-[10px] text-gray-400" x-text="window.formatSubmittalDateTime(mir.actioned_at)"></div>
                                                </template>
                                            </td>
                                            <td>
                                                <template x-if="mir.can_view_attachment">
                                                    <div x-data="{attachable: mir, attachable_type: 'mir'}">
                                                        <div class="flex flex-col gap-2">
                                                            @include('includes.attachments-list')
                                                        </div>
                                                    </div>
                                                </template>
                                            </td>
                                            <td>
                                                @include('includes.submittal-row-actions', [
                                                    'record' => 'mir',
                                                    'deleteMethod' => 'deleteMir',
                                                ])
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex justify-end mt-4">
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

            <!-- attachment modal -->
            @include('modals.attachment-form')
        </div>
    </div>

</x-layouts.app>
