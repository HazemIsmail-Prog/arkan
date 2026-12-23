<div class="flex gap-2 justify-end items-center">
    <template x-if="{{ $record }}.can_action">
        <flux:tooltip :content="__('Take Action')" position="top">
            <button
                type="button"
                class="submittal-icon-button text-emerald-500 dark:text-emerald-300"
                aria-label="{{ __('Take Action') }}"
                x-on:click="showActionFormModal({{ $record }})"
            >
                <flux:icon.check-circle class="size-4" />
            </button>
        </flux:tooltip>
    </template>

    @if(isset($onRespond))
        <template x-if="{{ $record }}.can_respond">
            <flux:tooltip :content="__('Respond')" position="top">
                <button
                    type="button"
                    class="submittal-icon-button text-indigo-500 dark:text-indigo-300"
                    aria-label="{{ __('Respond') }}"
                    x-on:click="{{ $onRespond }}"
                >
                    <flux:icon.chat-bubble-bottom-center-text class="size-4" />
                </button>
            </flux:tooltip>
        </template>
    @endif

    <template x-if="{{ $record }}.can_unaction">
        <flux:tooltip :content="__('Un-action')" position="top">
            <button
                type="button"
                class="submittal-icon-button text-amber-500 dark:text-amber-300"
                aria-label="{{ __('Un-action') }}"
                x-on:click="unactionSubmittal({{ $record }})"
                x-bind:class="{ 'opacity-50 pointer-events-none': unactioning === {{ $record }}.id }"
            >
                <flux:icon.arrow-uturn-left class="size-4" />
            </button>
        </flux:tooltip>
    </template>

    @if(auth()->user()->hasPermissionTo(\App\Support\SubmittalPermission::entryFor($record)))
        <template x-if="{{ $record }}.can_revise">
            <flux:tooltip :content="__('Create Revision')" position="top">
                <button
                    type="button"
                    class="submittal-icon-button text-green-500 dark:text-green-300"
                    aria-label="{{ __('Create Revision') }}"
                    x-on:click="{{ $onRevise ?? 'showRevisionFormModal('.$record.')' }}"
                >
                    <flux:icon.arrow-path-rounded-square class="size-4" />
                </button>
            </flux:tooltip>
        </template>

        @if(isset($onCopy))
            <flux:tooltip :content="__('Copy')" position="top">
                <button
                    type="button"
                    class="submittal-icon-button text-violet-500 dark:text-violet-300"
                    aria-label="{{ __('Copy') }}"
                    x-on:click="{{ $onCopy }}"
                >
                    <flux:icon.document-duplicate class="size-4" />
                </button>
            </flux:tooltip>
        @endif

        <template x-if="{{ $record }}.can_regenerate">
            <flux:tooltip :content="__('Regenerate PDF')" position="top">
                <button
                    type="button"
                    class="submittal-icon-button text-amber-500 dark:text-amber-300"
                    aria-label="{{ __('Regenerate PDF') }}"
                    x-on:click="regenerateSubmittal({{ $record }})"
                    x-bind:class="{ 'opacity-50 pointer-events-none': regenerating === {{ $record }}.id }"
                >
                    <flux:icon.document-arrow-down class="size-4" />
                </button>
            </flux:tooltip>
        </template>
    @endif

    <template x-if="{{ $record }}.can_update">
        <flux:tooltip :content="__('Edit')" position="top">
            <button
                type="button"
                class="submittal-icon-button text-blue-500 dark:text-blue-300"
                aria-label="{{ __('Edit') }}"
                x-on:click="{{ $onEdit ?? 'showEditFormModal('.$record.')' }}"
            >
                <flux:icon.pencil-square class="size-4" />
            </button>
        </flux:tooltip>
    </template>

    <template x-if="{{ $record }}.can_delete">
        <flux:tooltip :content="__('Delete')" position="top">
            <button
                type="button"
                class="submittal-icon-button text-red-500 dark:text-red-300"
                aria-label="{{ __('Delete') }}"
                x-on:click="{{ $onDelete ?? '' }}"
                x-bind:class="{ 'opacity-50 pointer-events-none': {{ $deleting ?? 'false' }} }"
            >
                <flux:icon.trash class="size-4" />
            </button>
        </flux:tooltip>
    </template>
</div>
