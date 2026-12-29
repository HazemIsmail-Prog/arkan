document.addEventListener('alpine:init', () => {
    Alpine.store('attachments', {
        submitting: false,
        deleting: null,
        form: {},

        getEmptyForm() {
            return {
                id: null,
                attachable_type: null,
                attachable_id: null,
                description_ar: '',
                description_en: '',
                expires_at: null,
                notify_before: null,
                file: null,
                files: [],
                is_confidential: false,
                is_actioned: false,
                visible_to_all: true,
                visible_companies: [],
            };
        },

        get companies() {
            return window.attachmentCompanies || [];
        },

        resetForm() {
            Alpine.store('attachments').form = Alpine.store('attachments').getEmptyForm();
            // clear file input
            const fileInput = document.getElementById('fileInput');
            if (fileInput) fileInput.value = null;
        },

        handleFileSelect(event) {
            const selected = Array.from(event.target.files || []);
            Alpine.store('attachments').form.files = selected;
            Alpine.store('attachments').form.file = selected[0] || null;
            const fileName = selected[0]?.name;
            Alpine.store('attachments').form.description_en = fileName?.substring(0, fileName.lastIndexOf('.')) || fileName;
            Alpine.store('attachments').form.description_ar = fileName?.substring(0, fileName.lastIndexOf('.')) || fileName;
        },

        showCreateFormModal(attachable_type, attachable_id) {
            Alpine.store('attachments').form = Alpine.store('attachments').getEmptyForm();
            Alpine.store('attachments').form.attachable_type = attachable_type;
            Alpine.store('attachments').form.attachable_id = attachable_id;
            Flux.modal('attachment-form-modal').show();
        },

        showEditFormModal(attachment) {
            const visibleCompanies = Array.isArray(attachment.visible_companies)
                ? attachment.visible_companies.map((id) => Number(id))
                : [];

            Alpine.store('attachments').form = {
                ...attachment,
                visible_to_all: visibleCompanies.length === 0,
                visible_companies: visibleCompanies,
            };
            Flux.modal('attachment-form-modal').show();
        },

        submitForm() {
            if (Alpine.store('attachments').form.id) {
                Alpine.store('attachments').updateAttachment();
            } else {
                Alpine.store('attachments').storeAttachment();
            }
        },

        appendVisibility(formData) {
            const form = Alpine.store('attachments').form;

            // Callers that bypass the modal (for example Project Settings,
            // which only sets attachable_type/id) leave visible_to_all
            // unset; treat that as the default "visible to all".
            const visibleToAll = form.visible_to_all == null ? true : Boolean(form.visible_to_all);

            formData.append('visible_to_all', visibleToAll ? 1 : 0);

            if (visibleToAll) {
                return;
            }

            (form.visible_companies || []).forEach((companyId) => {
                formData.append('visible_companies[]', companyId);
            });
        },

        async storeAttachment() {
            const store = Alpine.store('attachments');
            const form = store.form;
            const files = form.files?.length ? form.files : (form.file ? [form.file] : []);

            if (!files.length) {
                return;
            }

            store.submitting = true;
            const uploaded = [];

            try {
                // Upload sequentially so each file is stored as its own
                // attachment (the endpoint accepts a single file).
                for (const file of files) {
                    const formData = new FormData();
                    // With multiple files each keeps its own filename as
                    // description; a single upload uses the form values.
                    const baseName = file.name?.substring(0, file.name.lastIndexOf('.')) || file.name;
                    const multiple = files.length > 1;
                    formData.append('description_ar', multiple ? baseName : form.description_ar);
                    formData.append('description_en', multiple ? baseName : form.description_en);
                    if (form.expires_at) {
                        formData.append('expires_at', form.expires_at);
                    }
                    if (form.notify_before) {
                        formData.append('notify_before', form.notify_before);
                    }
                    formData.append('file', file);
                    formData.append('attachable_type', form.attachable_type);
                    formData.append('attachable_id', form.attachable_id);
                    formData.append('is_confidential', form.is_confidential ? 1 : 0);
                    formData.append('is_actioned', form.is_actioned ? 1 : 0);
                    store.appendVisibility(formData);
                    try {
                        const response = await axios.post('/attachments', formData, {
                            headers: {
                                'Content-Type': 'multipart/form-data'
                            }
                        });
                        uploaded.push(response.data);
                    } catch (error) {
                        console.error(error);
                    }
                }
            } finally {
                store.submitting = false;
            }

            if (!uploaded.length) {
                return;
            }

            const fileInput = document.getElementById('fileInput');
            if (fileInput) fileInput.value = null;
            store.form.files = [];
            store.form.file = null;
            uploaded.forEach((attachment) => {
                window.dispatchEvent(new CustomEvent('attachment-added', { detail: attachment }));
            });
            Flux.modal('attachment-form-modal').close();
        },

        updateAttachment() {
            Alpine.store('attachments').submitting = true;
            const formData = new FormData();
            const form = Alpine.store('attachments').form;
            formData.append('description_ar', form.description_ar);
            formData.append('description_en', form.description_en);
            formData.append('expires_at', form.expires_at ?? '');
            formData.append('notify_before', form.notify_before ?? '');
            if (form.file) {
                formData.append('file', form.file);
            }
            formData.append('attachable_type', form.attachable_type);
            formData.append('attachable_id', form.attachable_id);
            formData.append('is_confidential', form.is_confidential ? 1 : 0);
            formData.append('is_actioned', form.is_actioned ? 1 : 0);
            Alpine.store('attachments').appendVisibility(formData);
            formData.append('_method', 'PUT');

            axios.post(`/attachments/${form.id}`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data'
                }
            })
                .then(response => {
                    window.dispatchEvent(new CustomEvent('attachment-updated', { detail: response.data }));
                    Flux.modal('attachment-form-modal').close();
                })
                .catch(error => {
                    console.error(error);
                })
                .finally(() => {
                    Alpine.store('attachments').submitting = false;
                });
        },


        deleteAttachment(attachment) {
            if(!confirm('Are you sure you want to delete this attachment?')) {
                return;
            }
            Alpine.store('attachments').deleting = attachment.id;

            axios.delete(`/attachments/${attachment.id}`)
                .then(response => {
                    window.dispatchEvent(new CustomEvent('attachment-deleted', { detail: response.data }));
                })
                .catch(error => {
                    console.error(error);
                })
                .finally(() => {
                    Alpine.store('attachments').deleting = null;
                });
        },

    });
});
