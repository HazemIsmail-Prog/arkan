<div class="flex gap-2 justify-end items-center">
    <div class="flex-1 flex flex-col gap-2">
        <template x-for="attachment in attachable.attachments" :key="attachment.id">
            <div
                class="attachment-card"
                x-bind:class="{'expired': attachment.is_expired, 'notify': attachment.notify_now, 'actioned': attachment.is_actioned}"
            >
                <template x-if="attachment.is_actioned">
                    <span class="attachment-actioned-badge" aria-label="{{ __('Actioned') }}">
                        <flux:icon.check-circle class="size-3.5" />
                        {{ __('Actioned') }}
                    </span>
                </template>
                <template x-if="attachment.is_confidential">
                    <flux:tooltip :content="__('Confidential')" position="top">
                        <span class="inline-flex size-8 items-center justify-center" aria-label="{{ __('Confidential') }}">
                            <flux:icon.lock-closed class="size-4 text-yellow-500" />
                        </span>
                    </flux:tooltip>
                </template>
                <a :href="`/attachments/${attachment.encrypted_id}`" target="_blank">
                    <p class="whitespace-pre-wrap" x-text="attachment.description"></p>
                    <p class="text-[8px]" x-text="attachment.formatted_expires_at"></p>
                </a>
                <template x-if="attachable.can_update_attachment">
                    <flux:tooltip :content="__('Edit Attachment')" position="top">
                        <button
                            type="button"
                            class="submittal-icon-button text-blue-500 dark:text-blue-300"
                            aria-label="{{ __('Edit Attachment') }}"
                            x-on:click="$store.attachments.showEditFormModal(attachment)"
                        >
                            <flux:icon.pencil-square class="size-4" />
                        </button>
                    </flux:tooltip>
                </template>
                <template x-if="attachable.can_delete_attachment">
                    <flux:tooltip :content="__('Delete Attachment')" position="top">
                        <button
                            type="button"
                            class="submittal-icon-button text-red-500 dark:text-red-300"
                            aria-label="{{ __('Delete Attachment') }}"
                            x-on:click="$store.attachments.deleteAttachment(attachment)"
                        >
                            <flux:icon.trash class="size-4" />
                        </button>
                    </flux:tooltip>
                </template>
            </div>
        </template>
    </div>
    <template x-if="attachable.can_create_attachment">
        <flux:tooltip :content="__('Add Attachment')" position="top">
            <button
                type="button"
                class="submittal-icon-button text-green-500 dark:text-green-300"
                aria-label="{{ __('Add Attachment') }}"
                x-on:click="$store.attachments.showCreateFormModal(attachable_type, attachable.id)"
            >
                <flux:icon.plus class="size-4" />
            </button>
        </flux:tooltip>
    </template>
</div>
