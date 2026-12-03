<flux:modal name="attachment-form-modal" variant="flyout" x-on:close="$store.attachments.resetForm()">
    <script>
        window.attachmentCompanies = @json($companies ?? []);
    </script>
    <form @submit.prevent="$store.attachments.submitForm" class="space-y-6" x-bind:disabled="$store.attachments.submitting">
        <template x-if="$store.attachments.form.id">
            <div>
                <flux:heading size="lg">{{ __('Update Attachment') }}</flux:heading>
            </div>
        </template>
        <template x-if="!$store.attachments.form.id">
            <div>
                <flux:heading size="lg">{{ __('Create Attachment') }}</flux:heading>
            </div>
        </template>
        <flux:input id="fileInput" x-on:change="$store.attachments.handleFileSelect" type="file" accept="{{ \App\Support\AttachmentTypes::accept() }}" />
        <flux:input x-model="$store.attachments.form.description_en" label="{{ __('Description (English)') }}" />
        <flux:input x-model="$store.attachments.form.description_ar" label="{{ __('Description (Arabic)') }}" />
        <div class="flex gap-2">
            <flux:input x-model="$store.attachments.form.expires_at" label="{{ __('Expiration Date') }}" type="date" />
            <flux:input x-model="$store.attachments.form.notify_before" label="{{ __('Notify Before') }}" type="number" />
        </div>

        <flux:field variant="inline">
                        <flux:switch
                        x-bind:checked="$store.attachments.form.is_confidential"
                        x-on:change="(event) => { 
                            if(event.target.checked) 
                            { 
                                $store.attachments.form.is_confidential = 1; 
                            } else { 
                                $store.attachments.form.is_confidential = 0; 
                            }
                        }" />
                        <flux:label>{{ __('Confidential') }}</flux:label>
                    </flux:field>

        <flux:field variant="inline">
            <flux:switch
                x-bind:checked="$store.attachments.form.is_actioned"
                x-on:change="(event) => {
                    $store.attachments.form.is_actioned = event.target.checked;
                }" />
            <flux:label>{{ __('Actioned') }}</flux:label>
        </flux:field>

        <flux:field variant="inline">
            <flux:switch
                x-bind:checked="$store.attachments.form.visible_to_all"
                x-on:change="(event) => {
                    $store.attachments.form.visible_to_all = event.target.checked;

                    if (event.target.checked) {
                        $store.attachments.form.visible_companies = [];
                    }
                }" />
            <flux:label>{{ __('Visible to all companies') }}</flux:label>
        </flux:field>

        <template x-if="!$store.attachments.form.visible_to_all">
            <flux:fieldset>
                <flux:legend>{{ __('Visible to companies') }}</flux:legend>
                <div class="max-h-48 space-y-3 overflow-y-auto rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                    <template x-for="company in $store.attachments.companies" :key="company.id">
                        <flux:field variant="inline">
                            <flux:switch
                                x-bind:checked="$store.attachments.form.visible_companies.includes(company.id)"
                                x-on:change="(event) => {
                                    if (event.target.checked) {
                                        if (! $store.attachments.form.visible_companies.includes(company.id)) {
                                            $store.attachments.form.visible_companies.push(company.id);
                                        }
                                    } else {
                                        $store.attachments.form.visible_companies = $store.attachments.form.visible_companies.filter((id) => id !== company.id);
                                    }
                                }" />
                            <flux:label x-text="company.name"></flux:label>
                        </flux:field>
                    </template>
                </div>
                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ __('Select the companies that can see this attachment.') }}</p>
            </flux:fieldset>
        </template>
        
        <div class="flex justify-end">
            <flux:button type="submit" variant="primary" x-bind:disabled="$store.attachments.submitting">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>