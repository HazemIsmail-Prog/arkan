document.addEventListener('alpine:init', () => {
    Alpine.data('irComponent', () => ({
        irs: [],
        nextIrNumber: window.irNextNumber || '',
        current_page: 1,
        last_page: 1,
        per_page: 100,
        total: 0,
        form: {},
        submitting: false,
        deleting: null,
        filters: {},
        error: null,
        formErrors: {},
        ...window.submittalActionMixin('ir', 'irs'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchIrs();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                ir_number: '',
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
                ir_number: this.nextIrNumber,
                revision: '00',
                date: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '',
                contractor: 'Unipiles Gen. Building Contracting',
                inspection_time_hour: '',
                inspection_time_minute: '',
                inspection_date: '',
                description: '',
                attachment_reference: '',
                ir_no_electrical: '',
                ir_no_ff_ph: '',
                ir_no_hvac: '',
                ir_no_special_roofing: '',
                ir_no_other_work: '',
            };
        },

        fetchIrs() {
            this.error = null;
            axios.get('/ir', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.irs = this.current_page === 1
                        ? response.data.data
                        : [...this.irs, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load IRs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchIrs();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('ir-form-modal').show();
        },

        showEditFormModal(ir) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(ir),
            };
            this.clearFormErrors();
            Flux.modal('ir-form-modal').show();
        },

        nextRevision(revision) {
            const current = parseInt(revision, 10) || 0;

            return String(current + 1).padStart(2, '0');
        },

        showRevisionFormModal(ir) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(ir),
                id: null,
                ir_number: ir.ir_number,
                revision: this.nextRevision(ir.revision),
            };
            this.clearFormErrors();
            Flux.modal('ir-form-modal').show();
        },

        submitForm() {
            if (this.form.id) {
                this.updateIr();
            } else {
                this.storeIr();
            }
        },

        advanceNextIrNumber(createdIrNumber) {
            const current = parseInt(this.nextIrNumber, 10) || 0;
            const created = parseInt(createdIrNumber, 10) || 0;

            this.nextIrNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeIr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/ir', this.form)
                .then(response => {
                    this.irs.unshift(response.data);
                    this.total++;
                    this.advanceNextIrNumber(response.data.ir_number);
                    Flux.modal('ir-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create IR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateIr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/ir/${this.form.id}`, this.form)
                .then(response => {
                    this.irs = this.irs.map(ir => ir.id === this.form.id ? response.data : ir);
                    Flux.modal('ir-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update IR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        deleteIr(ir) {
            if (!confirm('Are you sure you want to delete this IR?')) {
                return;
            }
            this.deleting = ir.id;
            axios.delete(`/ir/${ir.id}`)
                .then(() => {
                    this.irs = this.irs.filter(item => item.id !== ir.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete IR.';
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

        getLastUpdatedAttachment(ir) {
            const attachments = ir.attachments || [];
            if (attachments.length === 0) {
                return ir.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(ir.updated_at).getTime());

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
            if (attachment.attachable_type !== 'ir') {
                return;
            }
            const index = this.irs.findIndex(ir => ir.id === parseInt(attachment.attachable_id));
            if (index === -1) {
                return;
            }
            if (!this.irs[index].attachments) {
                this.irs[index].attachments = [];
            }
            const attachmentIndex = this.irs[index].attachments.findIndex(item => item.id === attachment.id);

            if (action === 'deleted') {
                if (attachmentIndex !== -1) {
                    this.irs[index].attachments.splice(attachmentIndex, 1);
                }
                return;
            }
            if (attachmentIndex !== -1) {
                this.irs[index].attachments[attachmentIndex] = attachment;
            } else {
                this.irs[index].attachments.push(attachment);
            }
        },
    }))
});
