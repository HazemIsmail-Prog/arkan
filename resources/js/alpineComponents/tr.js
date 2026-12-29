document.addEventListener('alpine:init', () => {
    Alpine.data('trComponent', () => ({
        trs: [],
        unactionedCount: window.submittalUnactionedCounts?.tr ?? 0,
        nextTrNumber: window.submittalNextNumbers?.tr || '',
        activeTab: 'tr',
        current_page: 1,
        last_page: 1,
        per_page: 100,
        total: 0,
        form: {},
        options: {},
        submitting: false,
        deleting: null,
        filters: {},
        regenerating: null,
        error: null,
        formErrors: {},
        ...window.submittalActionMixin('tr', 'trs'),

        init() {
            this.form = this.getEmptyForm();
            this.options = window.submittalOptions?.tr || this.getFallbackOptions();
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchTrs();
            });
            this.filters = this.getEmptyFilters();
        },

        getFallbackOptions() {
            return {
                type: {
                    SD: 'Shop Drawings', TS: 'Test Report', CT: 'Certificates', MC: 'Mock-up',
                    SM: 'Sample', RM: 'Re-Measurement', OT: 'Other', MD: "Manufacturer's Data",
                    GT: 'Guarantee', VT: 'Variation', SC: 'Structural Calculations', AB: 'As Built',
                },
                submitted_for: { 1: 'Approval', 2: 'Your Information' },
                action: {
                    A: 'Approved', B: 'Approved as Noted', BR: 'Approved as noted, Resubmit',
                    C: 'Not Approved', DR: 'Information Required', D: 'For Information Only',
                },
            };
        },

        getEmptyFilters() {
            return {
                tr_number: '',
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

        getEmptyItem() {
            return {
                id: null,
                qty: '',
                reference: '',
                item_seq: '',
                description: '',
                type: '',
                submitted_for: '',
            };
        },

        getEmptyItems() {
            return [this.getEmptyItem()];
        },

        addItem() {
            if (this.form.items.length >= 7) {
                return;
            }
            this.form.items.push(this.getEmptyItem());
        },

        removeItem(index) {
            if (this.form.items.length <= 1) {
                return;
            }
            this.form.items.splice(index, 1);
        },

        normalizeItems(items) {
            const source = Array.isArray(items) ? items.slice(0, 7) : [];

            if (source.length === 0) {
                return this.getEmptyItems();
            }

            return source.map(item => {
                const dataItem = { ...item };
                delete dataItem.action;

                return { ...this.getEmptyItem(), ...dataItem };
            });
        },

        getEmptyForm() {
            return {
                tr_number: this.nextTrNumber,
                revision: '00',
                date: window.trCurrentDate || '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                consultant: 'Pace',
                contract_no: '2401260',
                contractor: 'Unipiles Gen. Building Contracting',
                items: this.getEmptyItems(),
            };
        },

        fetchTrs() {
            this.error = null;
            axios.get('/tr', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.trs = this.current_page === 1
                        ? response.data.data
                        : [...this.trs, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                    if (response.data.unactioned_count !== undefined) {
                        this.unactionedCount = response.data.unactioned_count;
                    }
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load TRs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchTrs();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('tr-form-modal').show();
        },

        showEditFormModal(tr) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(tr),
                items: this.normalizeItems(tr.items),
            };
            this.clearFormErrors();
            Flux.modal('tr-form-modal').show();
        },

        nextRevision(revision) {
            const current = parseInt(revision, 10) || 0;

            return String(current + 1).padStart(2, '0');
        },

        showRevisionFormModal(tr) {
            if (! tr.can_revise) {
                return;
            }

            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(tr),
                id: null,
                revision_source_id: tr.id,
                tr_number: tr.tr_number,
                revision: this.nextRevision(tr.revision),
                items: this.normalizeItems(tr.items),
            };
            this.clearFormErrors();
            Flux.modal('tr-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'tr');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateTr();
            } else {
                this.storeTr();
            }
        },

        advanceNextTrNumber(createdTrNumber) {
            const current = parseInt(this.nextTrNumber, 10) || 0;
            const created = parseInt(createdTrNumber, 10) || 0;

            this.nextTrNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeTr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/tr', this.form)
                .then(response => {
                    this.trs.unshift(response.data);
                    this.total++;
                    if (typeof this.unactionedCount === 'number') {
                        this.unactionedCount++;
                    }
                    window.refreshSubmittalCounts?.();
                    this.advanceNextTrNumber(response.data.tr_number);
                    Flux.modal('tr-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create TR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateTr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/tr/${this.form.id}`, this.form)
                .then(response => {
                    this.trs = this.trs.map(tr => tr.id === this.form.id ? response.data : tr);
                    Flux.modal('tr-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update TR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this TR? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/tr/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate TR PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.trs = this.trs.map((item) => item.id === record.id ? record : item);
        },

        deleteTr(tr) {
            if (!confirm('Are you sure you want to delete this TR?')) {
                return;
            }
            this.deleting = tr.id;
            axios.delete(`/tr/${tr.id}`)
                .then(() => {
                    this.trs = this.trs.filter(item => item.id !== tr.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete TR.';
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

        getLastUpdatedAttachment(tr) {
            const attachments = tr.attachments || [];
            if (attachments.length === 0) {
                return tr.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(tr.updated_at).getTime());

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
            const index = this.trs.findIndex(tr => tr.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.trs[index] };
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

            this.trs.splice(index, 1, record);
        },
    }))
});
