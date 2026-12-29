document.addEventListener('alpine:init', () => {
    Alpine.data('otComponent', () => ({
        ots: [],
        nextOtNumber: window.submittalNextNumbers?.ot || '',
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
        ...window.submittalActionMixin('ot', 'ots'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchOts();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                ot_number: '',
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


        emptyItem(group) {
            if (group === 'staff') {
                return {
                    group,
                    position_no: '',
                    position: '',
                    name: '',
                    overtime_from: '',
                    overtime_to: '',
                    hours: '',
                };
            }

            return {
                group,
                description: '',
                location: '',
                engineer_in_charge: '',
                date_of_ot: '',
                expected_hours: '',
            };
        },

        getEmptyItems() {
            return [this.emptyItem('request')];
        },

        addItem(group = null) {
            const target = group || 'request';

            if (! Array.isArray(this.form.items)) {
                this.form.items = [];
            }

            this.form.items.push(this.emptyItem(target));
        },

        removeItem(index) {
            if (! Array.isArray(this.form.items)) {
                return;
            }

            this.form.items.splice(index, 1);
        },

        itemsForGroup(group) {
            return (Array.isArray(this.form.items) ? this.form.items : [])
                .map((item, index) => ({ item, index }))
                .filter((entry) => (entry.item?.group || 'request') === group);
        },

        groupItemCount(group) {
            return this.itemsForGroup(group).length;
        },

        groupIsFull(group) {
            const groups = window.submittalSchemaFor('ot').items?.groups || {};
            const max = Number(groups[group]?.max || 0);

            return max > 0 && this.groupItemCount(group) >= max;
        },

        groupItemNumber(group, index) {
            return this.itemsForGroup(group)
                .findIndex((entry) => entry.index === index) + 1;
        },

        groupItemError(group) {
            const errors = this.formErrors[`items.${group}`] || [];

            return Array.isArray(errors) ? (errors[0] || '') : errors;
        },

        normalizeItems(items) {
            const source = Array.isArray(items) ? items.filter((item) => (item?.group || 'request') === 'request') : [];

            if (source.length === 0) {
                return this.getEmptyItems();
            }

            return source.map((item) => ({ ...this.emptyItem('request'), ...item, group: 'request' }));
        },

        getEmptyForm() {
            return {
                ot_number: this.nextOtNumber,
                revision: '00',
                date: '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '2401260',
                contractor: 'Unipiles Gen. Building Contracting',
                overtime_reason: '',
                items: this.getEmptyItems(),
            };
        },

        fetchOts() {
            this.error = null;
            axios.get('/ot', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.ots = this.current_page === 1
                        ? response.data.data
                        : [...this.ots, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load OTs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchOts();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('ot-form-modal').show();
        },

        showEditFormModal(ot) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(ot),
            };
            this.clearFormErrors();
            Flux.modal('ot-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'ot');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateOt();
            } else {
                this.storeOt();
            }
        },

        advanceNextOtNumber(createdOtNumber) {
            const current = parseInt(this.nextOtNumber, 10) || 0;
            const created = parseInt(createdOtNumber, 10) || 0;

            this.nextOtNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeOt() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/ot', this.form)
                .then(response => {
                    this.ots.unshift(response.data);
                    this.total++;
                    window.refreshSubmittalCounts?.();
                    this.advanceNextOtNumber(response.data.ot_number);
                    Flux.modal('ot-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create OT.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateOt() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/ot/${this.form.id}`, this.form)
                .then(response => {
                    this.ots = this.ots.map(ot => ot.id === this.form.id ? response.data : ot);
                    Flux.modal('ot-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update OT.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this OT? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/ot/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate OT PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.ots = this.ots.map((item) => item.id === record.id ? record : item);
        },

        deleteOt(ot) {
            if (!confirm('Are you sure you want to delete this OT?')) {
                return;
            }
            this.deleting = ot.id;
            axios.delete(`/ot/${ot.id}`)
                .then(() => {
                    this.ots = this.ots.filter(item => item.id !== ot.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete OT.';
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

        getLastUpdatedAttachment(ot) {
            const attachments = ot.attachments || [];
            if (attachments.length === 0) {
                return ot.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(ot.updated_at).getTime());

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
            const index = this.ots.findIndex(ot => ot.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.ots[index] };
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

            this.ots.splice(index, 1, record);
        },
    }));
});
