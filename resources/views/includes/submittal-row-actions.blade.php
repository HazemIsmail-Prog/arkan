<div class="flex gap-1 justify-end items-center">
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

    @if(auth()->user()->hasPermissionTo(\App\Support\SubmittalPermission::ENTRY))
        <template x-if="{{ $record }}.can_revise">
            <flux:tooltip :content="__('Create Revision')" position="top">
                <button
                    type="button"
                    class="submittal-icon-button text-green-500 dark:text-green-300"
                    aria-label="{{ __('Create Revision') }}"
                    x-on:click="showRevisionFormModal({{ $record }})"
                >
                    <flux:icon.arrow-path-rounded-square class="size-4" />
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
                x-on:click="showEditFormModal({{ $record }})"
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
                x-on:click="{{ $deleteMethod }}({{ $record }})"
                x-bind:class="{ 'opacity-50 pointer-events-none': deleting === {{ $record }}.id }"
            >
                <flux:icon.trash class="size-4" />
            </button>
        </flux:tooltip>
    </template>
</div>
