document.addEventListener('alpine:init', () => {
    Alpine.data('ncrComponent', () => ({
        ncrs: [],
        nextNcrNumber: window.submittalNextNumbers?.ncr || '',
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
        ...window.submittalActionMixin('ncr', 'ncrs'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchNcrs();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                ncr_number: '',
                revision: '',
                date: '',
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
                ncr_number: this.nextNcrNumber,
                revision: '00',
                date: '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '',
                contractor: 'Unipiles Gen. Building Contracting',
                subject: '',
                area: '',
                reference: '',
                action_taken: '',
                contractor_response: '',
                engineer_comments: '',
            };
        },

        fetchNcrs() {
            this.error = null;
            axios.get('/ncr', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.ncrs = this.current_page === 1
                        ? response.data.data
                        : [...this.ncrs, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load NCRs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchNcrs();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('ncr-form-modal').show();
        },

        showEditFormModal(ncr) {
            this.form = {
                ...this.getEmptyForm(),
                ...ncr,
            };
            this.clearFormErrors();
            Flux.modal('ncr-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'ncr');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateNcr();
            } else {
                this.storeNcr();
            }
        },

        advanceNextNcrNumber(createdNcrNumber) {
            const current = parseInt(this.nextNcrNumber, 10) || 0;
            const created = parseInt(createdNcrNumber, 10) || 0;

            this.nextNcrNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeNcr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/ncr', this.form)
                .then(response => {
                    this.ncrs.unshift(response.data);
                    this.total++;
                    window.refreshSubmittalCounts?.();
                    this.advanceNextNcrNumber(response.data.ncr_number);
                    Flux.modal('ncr-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create NCR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateNcr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/ncr/${this.form.id}`, this.form)
                .then(response => {
                    this.ncrs = this.ncrs.map(ncr => ncr.id === this.form.id ? response.data : ncr);
                    Flux.modal('ncr-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update NCR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this NCR? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/ncr/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate NCR PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.ncrs = this.ncrs.map((item) => item.id === record.id ? record : item);
        },

        deleteNcr(ncr) {
            if (!confirm('Are you sure you want to delete this NCR?')) {
                return;
            }
            this.deleting = ncr.id;
            axios.delete(`/ncr/${ncr.id}`)
                .then(() => {
                    this.ncrs = this.ncrs.filter(item => item.id !== ncr.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete NCR.';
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

        getLastUpdatedAttachment(ncr) {
            const attachments = ncr.attachments || [];
            if (attachments.length === 0) {
                return ncr.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(ncr.updated_at).getTime());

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
            const index = this.ncrs.findIndex(ncr => ncr.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.ncrs[index] };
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

            this.ncrs.splice(index, 1, record);
        },
    }));
});
