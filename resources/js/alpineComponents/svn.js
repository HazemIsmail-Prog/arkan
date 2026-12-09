document.addEventListener('alpine:init', () => {
    Alpine.data('svnComponent', () => ({
        svns: [],
        nextSvnNumber: window.submittalNextNumbers?.svn || '',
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
        ...window.submittalActionMixin('svn', 'svns'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchSvns();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                svn_number: '',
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

        getEmptyItem() {
            return {
                id: null,
                description: '',
                action_code: '',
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

            return source.map(item => ({ ...this.getEmptyItem(), ...item }));
        },

        getEmptyForm() {
            return {
                svn_number: this.nextSvnNumber,
                revision: '00',
                date: '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '',
                contractor: 'Unipiles Gen. Building Contracting',
                location: '',
                action_taken: '',
                contractor_response: '',
                engineer_comments: '',
                items: this.getEmptyItems(),
            };
        },

        fetchSvns() {
            this.error = null;
            axios.get('/svn', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.svns = this.current_page === 1
                        ? response.data.data
                        : [...this.svns, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load SVNs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchSvns();
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.clearFormErrors();
            Flux.modal('svn-form-modal').show();
        },

        showEditFormModal(svn) {
            this.form = {
                ...this.getEmptyForm(),
                ...svn,
                items: this.normalizeItems(svn.items),
            };
            this.clearFormErrors();
            Flux.modal('svn-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'svn');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateSvn();
            } else {
                this.storeSvn();
            }
        },

        advanceNextSvnNumber(createdSvnNumber) {
            const current = parseInt(this.nextSvnNumber, 10) || 0;
            const created = parseInt(createdSvnNumber, 10) || 0;

            this.nextSvnNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeSvn() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/svn', this.form)
                .then(response => {
                    this.svns.unshift(response.data);
                    this.total++;
                    window.refreshSubmittalCounts?.();
                    this.advanceNextSvnNumber(response.data.svn_number);
                    Flux.modal('svn-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create SVN.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateSvn() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/svn/${this.form.id}`, this.form)
                .then(response => {
                    this.svns = this.svns.map(svn => svn.id === this.form.id ? response.data : svn);
                    Flux.modal('svn-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update SVN.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this SVN? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/svn/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate SVN PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.svns = this.svns.map((item) => item.id === record.id ? record : item);
        },

        deleteSvn(svn) {
            if (!confirm('Are you sure you want to delete this SVN?')) {
                return;
            }
            this.deleting = svn.id;
            axios.delete(`/svn/${svn.id}`)
                .then(() => {
                    this.svns = this.svns.filter(item => item.id !== svn.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete SVN.';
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

        getLastUpdatedAttachment(svn) {
            const attachments = svn.attachments || [];
            if (attachments.length === 0) {
                return svn.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(svn.updated_at).getTime());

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
            const index = this.svns.findIndex(svn => svn.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.svns[index] };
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

            this.svns.splice(index, 1, record);
        },
    }));
});
