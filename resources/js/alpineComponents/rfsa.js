document.addEventListener('alpine:init', () => {
    Alpine.data('rfsaComponent', () => ({
        rfsas: [],
        unactionedCount: window.submittalUnactionedCounts?.rfsa ?? 0,
        nextRfsaNumber: window.submittalNextNumbers?.rfsa || '',
        current_page: 1,
        last_page: 1,
        per_page: 100,
        total: 0,
        form: {},
        submitting: false,
        deleting: null,
        regenerating: null,
        filters: {},
        error: null,
        formErrors: {},
        ...window.submittalActionMixin('rfsa', 'rfsas'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchRfsas();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                rfsa_number: '',
                revision: '',
                date: '',
                unactioned_only: false,
                sort: 'id',
                sort_direction: 'desc',
            };
        },

        setSorting(column) {
            if (this.filters.sort === column) {
                this.filters.sort_direction = this.filters.sort_direction === 'asc' ? 'desc' : 'asc';
            } else {
                this.filters.sort = column;
                this.filters.sort_direction = 'asc';
            }
        },

        clearFilters() {
            this.filters = this.getEmptyFilters();
        },

        clearFormErrors() {
            this.formErrors = {};
        },

        setFormErrors(error, fallbackMessage) {
            const data = error.response?.data ?? {};
            const errors = data.errors && typeof data.errors === 'object' ? data.errors : {};

            this.formErrors = Object.fromEntries(
                Object.entries(errors).map(([field, messages]) => [
                    field,
                    Array.isArray(messages) ? messages : [messages],
                ])
            );

            this.error = Object.keys(this.formErrors).length > 0
                ? null
                : data.error || data.message || fallbackMessage;
        },

        errorFor(field) {
            const messages = this.formErrors[field] || [];

            return Array.isArray(messages) ? (messages[0] || '') : messages;
        },

        formErrorMessages() {
            return Object.values(this.formErrors).flat();
        },

        hasFormErrors() {
            return this.formErrorMessages().length > 0;
        },

        getEmptyForm() {
            return {
                rfsa_number: this.nextRfsaNumber,
                revision: '00',
                date: '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '2401260',
                contractor: 'Unipiles Gen. Building Contracting',
                subcontractor: '',
                specification_ref: '',
                job_description: '',
                address: '',
                attachment_types: [],
                other_attachments: '',
            };
        },

        fetchRfsas() {
            this.error = null;
            axios.get('/rfsa', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.rfsas = this.current_page === 1
                        ? response.data.data
                        : [...this.rfsas, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                    if (response.data.unactioned_count !== undefined) {
                        this.unactionedCount = response.data.unactioned_count;
                    }
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load RFSAs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchRfsas();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('rfsa-form-modal').show();
        },

        showEditFormModal(rfsa) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(rfsa),
            };
            this.clearFormErrors();
            Flux.modal('rfsa-form-modal').show();
        },

        nextRevision(revision) {
            const current = parseInt(revision, 10) || 0;

            return String(current + 1).padStart(2, '0');
        },

        showRevisionFormModal(rfsa) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(rfsa),
                id: null,
                rfsa_number: rfsa.rfsa_number,
                revision: this.nextRevision(rfsa.revision),
            };
            this.clearFormErrors();
            Flux.modal('rfsa-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'rfsa');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateRfsa();
            } else {
                this.storeRfsa();
            }
        },

        advanceNextRfsaNumber(createdRfsaNumber) {
            const current = parseInt(this.nextRfsaNumber, 10) || 0;
            const created = parseInt(createdRfsaNumber, 10) || 0;

            this.nextRfsaNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeRfsa() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/rfsa', this.form)
                .then(response => {
                    this.rfsas.unshift(response.data);
                    this.total++;
                    if (typeof this.unactionedCount === 'number') {
                        this.unactionedCount++;
                    }
                    window.refreshSubmittalCounts?.();
                    this.advanceNextRfsaNumber(response.data.rfsa_number);
                    Flux.modal('rfsa-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create RFSA.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateRfsa() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/rfsa/${this.form.id}`, this.form)
                .then(response => {
                    this.rfsas = this.rfsas.map(rfsa => rfsa.id === this.form.id ? response.data : rfsa);
                    Flux.modal('rfsa-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update RFSA.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this RFSA? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/rfsa/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate RFSA PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.rfsas = this.rfsas.map((item) => item.id === record.id ? record : item);
        },

        deleteRfsa(rfsa) {
            if (!confirm('Are you sure you want to delete this RFSA?')) {
                return;
            }
            this.deleting = rfsa.id;
            axios.delete(`/rfsa/${rfsa.id}`)
                .then(() => {
                    this.rfsas = this.rfsas.filter(item => item.id !== rfsa.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete RFSA.';
                    console.error(error);
                })
                .finally(() => {
                    this.deleting = null;
                });
        },

        formatDate(date) {
            if (!date) {
                return '';
            }

            const [year, month, day] = String(date).slice(0, 10).split('-');

            if (!year || !month || !day) {
                return date;
            }

            return `${day}-${month}-${year}`;
        },

        getLastUpdatedAttachment(rfsa) {
            const attachments = rfsa.attachments || [];
            if (attachments.length === 0) {
                return rfsa.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(rfsa.updated_at).getTime());

            return new Date(max).toISOString();
        },

        handleAttachmentUpdatedEvent(event) {
            this.patchAttachment(event.detail, 'updated');
        },

        handleAttachmentAddedEvent(event) {
            this.patchAttachment(event.detail, 'added');
        },

        handleAttachmentDeletedEvent(event) {
            this.patchAttachment(event.detail, 'deleted');
        },

        patchAttachment(attachment, action) {
            if (String(attachment.attachable_type) !== 'submittal') {
                return;
            }

            const attachableId = parseInt(attachment.attachable_id);
            const index = this.rfsas.findIndex(rfsa => rfsa.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.rfsas[index] };
            const attachments = [...(record.attachments || [])];
            const attachmentIndex = attachments.findIndex(item => item.id === attachment.id);

            if (action === 'deleted') {
                record.attachments = attachments.filter(item => item.id !== attachment.id);
            } else if (attachmentIndex !== -1) {
                attachments[attachmentIndex] = attachment;
                record.attachments = attachments;
            } else {
                record.attachments = [...attachments, attachment];
            }

            this.rfsas.splice(index, 1, record);
        },
    }))
});
