document.addEventListener('alpine:init', () => {
    Alpine.data('drComponent', () => ({
        drs: [],
        nextDrNumber: window.submittalNextNumbers?.dr || '',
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

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchDrs();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                dr_number: '',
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
            if (group === 'work_in_progress') {
                return {
                    group,
                    cpm_act_no: '',
                    description: '',
                    location: '',
                    starting_date: '',
                    todays_date: '',
                    cumulative_percentage: '',
                    completion_date: '',
                };
            }

            if (group === 'material') {
                return {
                    group,
                    item_no: '',
                    description: '',
                    location: '',
                    qty: '',
                    units: '',
                    origin_manufacturer: '',
                };
            }

            if (group.startsWith('sub_machinery_') || group.startsWith('machinery_')) {
                return {
                    group,
                    description: '',
                    size: '',
                    no_on_site: '',
                    down_time: '',
                };
            }

            return {
                group,
                profession: '',
                no: '',
                description: '',
                description_no: '',
            };
        },

        getEmptyForm() {
            return {
                dr_number: this.nextDrNumber,
                revision: '00',
                date: '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '2401260',
                contractor: 'Unipiles Gen. Building Contracting',
                sub_contractor: '',
                shift: '',
                day: '',
                temperature: '',
                weather: [],
                wind: '',
                humidity: '',
                sea: '',
                engineer_comments: '',
                items: [
                    this.emptyItem('staff'),
                    this.emptyItem('labour'),
                    this.emptyItem('machinery_left'),
                    this.emptyItem('machinery_right'),
                    this.emptyItem('sub_staff'),
                    this.emptyItem('sub_labour'),
                    this.emptyItem('sub_machinery_left'),
                    this.emptyItem('sub_machinery_right'),
                    this.emptyItem('material'),
                    this.emptyItem('work_in_progress'),
                ],
            };
        },

        addItem(group = null) {
            const target = group || 'staff';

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
                .filter((entry) => (entry.item?.group || 'staff') === group);
        },

        groupItemCount(group) {
            return this.itemsForGroup(group).length;
        },

        groupIsFull(group) {
            const groups = window.submittalSchemaFor('dr').items?.groups || {};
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

        fetchDrs() {
            this.error = null;
            axios.get('/dr', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.drs = this.current_page === 1
                        ? response.data.data
                        : [...this.drs, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load DRs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchDrs();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('dr-form-modal').show();
        },

        showEditFormModal(dr) {
            this.form = {
                ...this.getEmptyForm(),
                ...dr,
                items: (dr.items || []).map((item) => ({
                    ...this.emptyItem(item.group || 'staff'),
                    ...item,
                })),
            };
            this.clearFormErrors();
            Flux.modal('dr-form-modal').show();
        },

        showCopyFormModal(dr) {
            this.form = {
                ...this.getEmptyForm(),
                ...dr,
                id: null,
                dr_number: this.nextDrNumber,
                revision: '00',
                date: window.trCurrentDate || dr.date || '',
                items: (dr.items || []).map((item) => ({
                    ...this.emptyItem(item.group || 'staff'),
                    ...item,
                    id: null,
                })),
            };
            this.clearFormErrors();
            Flux.modal('dr-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'dr');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateDr();
            } else {
                this.storeDr();
            }
        },

        advanceNextDrNumber(createdDrNumber) {
            const current = parseInt(this.nextDrNumber, 10) || 0;
            const created = parseInt(createdDrNumber, 10) || 0;

            this.nextDrNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeDr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/dr', this.form)
                .then(response => {
                    this.drs.unshift(response.data);
                    this.total++;
                    window.refreshSubmittalCounts?.();
                    this.advanceNextDrNumber(response.data.dr_number);
                    Flux.modal('dr-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create DR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateDr() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/dr/${this.form.id}`, this.form)
                .then(response => {
                    this.drs = this.drs.map(dr => dr.id === this.form.id ? response.data : dr);
                    Flux.modal('dr-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update DR.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this DR? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/dr/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate DR PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.drs = this.drs.map((item) => item.id === record.id ? record : item);
        },

        deleteDr(dr) {
            if (!confirm('Are you sure you want to delete this DR?')) {
                return;
            }
            this.deleting = dr.id;
            axios.delete(`/dr/${dr.id}`)
                .then(() => {
                    this.drs = this.drs.filter(item => item.id !== dr.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete DR.';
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

        formatDateOnly(value) {
            return window.formatSubmittalDateOnly(value);
        },

        formatTimeOnly(value) {
            return window.formatSubmittalTimeOnly(value);
        },

        getLastUpdatedAttachment(dr) {
            const attachments = dr.attachments || [];
            if (attachments.length === 0) {
                return dr.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(dr.updated_at).getTime());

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
            const index = this.drs.findIndex(dr => dr.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.drs[index] };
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

            this.drs.splice(index, 1, record);
        },
    }));
});
