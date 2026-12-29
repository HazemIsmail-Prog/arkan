document.addEventListener('alpine:init', () => {
    Alpine.data('rfssaComponent', () => ({
        rfssas: [],
        unactionedCount: window.submittalUnactionedCounts?.rfssa ?? 0,
        nextRfssaNumber: window.submittalNextNumbers?.rfssa || '',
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
        ...window.submittalActionMixin('rfssa', 'rfssas'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchRfssas();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                rfssa_number: '',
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
                rfssa_number: this.nextRfssaNumber,
                revision: '00',
                date: '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '2401260',
                contractor: 'Unipiles Gen. Building Contracting',
                name: '',
                profession: '',
                position_in_document: '',
                years_of_experience: '',
                membership_status: '',
                requested_commencement_date: '',
                contractor_comments: '',
            };
        },

        fetchRfssas() {
            this.error = null;
            axios.get('/rfssa', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.rfssas = this.current_page === 1
                        ? response.data.data
                        : [...this.rfssas, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                    if (response.data.unactioned_count !== undefined) {
                        this.unactionedCount = response.data.unactioned_count;
                    }
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load RFSSAs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchRfssas();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('rfssa-form-modal').show();
        },

        showEditFormModal(rfssa) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(rfssa),
            };
            this.clearFormErrors();
            Flux.modal('rfssa-form-modal').show();
        },

        nextRevision(revision) {
            const current = parseInt(revision, 10) || 0;

            return String(current + 1).padStart(2, '0');
        },

        showRevisionFormModal(rfssa) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(rfssa),
                id: null,
                rfssa_number: rfssa.rfssa_number,
                revision: this.nextRevision(rfssa.revision),
            };
            this.clearFormErrors();
            Flux.modal('rfssa-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'rfssa');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateRfssa();
            } else {
                this.storeRfssa();
            }
        },

        advanceNextRfssaNumber(createdRfssaNumber) {
            const current = parseInt(this.nextRfssaNumber, 10) || 0;
            const created = parseInt(createdRfssaNumber, 10) || 0;

            this.nextRfssaNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeRfssa() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/rfssa', this.form)
                .then(response => {
                    this.rfssas.unshift(response.data);
                    this.total++;
                    if (typeof this.unactionedCount === 'number') {
                        this.unactionedCount++;
                    }
                    window.refreshSubmittalCounts?.();
                    this.advanceNextRfssaNumber(response.data.rfssa_number);
                    Flux.modal('rfssa-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create RFSSA.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateRfssa() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/rfssa/${this.form.id}`, this.form)
                .then(response => {
                    this.rfssas = this.rfssas.map(rfssa => rfssa.id === this.form.id ? response.data : rfssa);
                    Flux.modal('rfssa-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update RFSSA.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this RFSSA? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/rfssa/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate RFSSA PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.rfssas = this.rfssas.map((item) => item.id === record.id ? record : item);
        },

        deleteRfssa(rfssa) {
            if (!confirm('Are you sure you want to delete this RFSSA?')) {
                return;
            }
            this.deleting = rfssa.id;
            axios.delete(`/rfssa/${rfssa.id}`)
                .then(() => {
                    this.rfssas = this.rfssas.filter(item => item.id !== rfssa.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete RFSSA.';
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

        getLastUpdatedAttachment(rfssa) {
            const attachments = rfssa.attachments || [];
            if (attachments.length === 0) {
                return rfssa.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(rfssa.updated_at).getTime());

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
            const index = this.rfssas.findIndex(rfssa => rfssa.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.rfssas[index] };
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

            this.rfssas.splice(index, 1, record);
        },
    }))
});
