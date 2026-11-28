document.addEventListener('alpine:init', () => {
    Alpine.data('mirComponent', () => ({
        mirs: [],
        nextMirNumber: window.mirNextNumber || '',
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
        ...window.submittalActionMixin('mir', 'mirs'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchMirs();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                mir_number: '',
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
                mir_number: this.nextMirNumber,
                revision: '00',
                date: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '',
                contractor: 'Unipiles Gen. Building Contracting',
                material_description: '',
                material_used_for: '',
                approved_transmittal_no: '',
                specification_reference: '',
                tender_drawing_no: '',
                approved_shop_drawing_no: '',
                item_total_qty_required: '',
                preset_qty_delivered: '',
                previous_qty_delivered: '',
                total_qty_delivered_to_date: '',
                attachment_reference: '',
                test_mill_certificates: '',
                copy_of_packing_list: '',
                copy_of_purchase_order: '',
                copy_of_invoice_customs: '',
                other: '',
                inspection_location: '',
                inspection_date: '',
            };
        },

        fetchMirs() {
            this.error = null;
            axios.get('/mir', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.mirs = this.current_page === 1
                        ? response.data.data
                        : [...this.mirs, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load MIRs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchMirs();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('mir-form-modal').show();
        },

        showEditFormModal(mir) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(mir),
            };
            this.clearFormErrors();
            Flux.modal('mir-form-modal').show();
        },

        nextRevision(revision) {
            const current = parseInt(revision, 10) || 0;

            return String(current + 1).padStart(2, '0');
        },

        showRevisionFormModal(mir) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(mir),
                id: null,
                mir_number: mir.mir_number,
                revision: this.nextRevision(mir.revision),
            };
            this.clearFormErrors();
            Flux.modal('mir-form-modal').show();
        },

        submitForm() {
            if (this.form.id) {
                this.updateMir();
            } else {
                this.storeMir();
            }
        },

        advanceNextMirNumber(createdMirNumber) {
            const current = parseInt(this.nextMirNumber, 10) || 0;
            const created = parseInt(createdMirNumber, 10) || 0;

            this.nextMirNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeMir() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/mir', this.form)
                .then(response => {
                    this.mirs.unshift(response.data);
                    this.total++;
                    this.advanceNextMirNumber(response.data.mir_number);
                    Flux.modal('mir-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create MIR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateMir() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/mir/${this.form.id}`, this.form)
                .then(response => {
                    this.mirs = this.mirs.map(mir => mir.id === this.form.id ? response.data : mir);
                    Flux.modal('mir-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update MIR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        deleteMir(mir) {
            if (!confirm('Are you sure you want to delete this MIR?')) {
                return;
            }
            this.deleting = mir.id;
            axios.delete(`/mir/${mir.id}`)
                .then(() => {
                    this.mirs = this.mirs.filter(item => item.id !== mir.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete MIR.';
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

        getLastUpdatedAttachment(mir) {
            const attachments = mir.attachments || [];
            if (attachments.length === 0) {
                return mir.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(mir.updated_at).getTime());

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
            if (attachment.attachable_type !== 'mir') {
                return;
            }
            const index = this.mirs.findIndex(mir => mir.id === parseInt(attachment.attachable_id));
            if (index === -1) {
                return;
            }
            if (!this.mirs[index].attachments) {
                this.mirs[index].attachments = [];
            }
            const attachmentIndex = this.mirs[index].attachments.findIndex(item => item.id === attachment.id);

            if (action === 'deleted') {
                if (attachmentIndex !== -1) {
                    this.mirs[index].attachments.splice(attachmentIndex, 1);
                }
                return;
            }
            if (attachmentIndex !== -1) {
                this.mirs[index].attachments[attachmentIndex] = attachment;
            } else {
                this.mirs[index].attachments.push(attachment);
            }
        },
    }))
});
