document.addEventListener('alpine:init', () => {
    Alpine.data('cpaComponent', () => ({
        cpas: [],
        nextCpaNumber: window.submittalNextNumbers?.cpa || '',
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
        ...window.submittalActionMixin('cpa', 'cpas'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchCpas();
            });
            this.$watch('form', () => this.syncAmountInWords(), { deep: true });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                cpa_number: '',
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
                cpa_number: this.nextCpaNumber,
                revision: '00',
                date: '',
                description: '',
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                engineer: 'Pace',
                contract_no: '2401260',
                contractor: 'Unipiles Gen. Building Contracting',
                period_ending: '',
                contract_value: '',
                provisional_sums: '',
                variation_add: '',
                variation_om: '',
                date_of_contract: '',
                date_of_enterprise: '',
                contract_period: '',
                extension_of_time: '',
                completion_date: '',
                works_original: '',
                works_provisional: '',
                works_variation: '',
                material_on_site: '',
                retention: '',
                original_advance: '',
                advance_repayment: '',
                balance_repaid: '',
                bank_guarantee_release: '',
                bank_guarantee_no: '',
                additions_omissions: '',
                certificate_no_prev: '',
                previous_paid: '',
                amount_in_words: '',
            };
        },

        fetchCpas() {
            this.error = null;
            axios.get('/cpa', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.cpas = this.current_page === 1
                        ? response.data.data
                        : [...this.cpas, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load CPAs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchCpas();
        },

        amountFils(value) {
            if (value === null || value === undefined || String(value).trim() === '') {
                return 0;
            }

            return Math.round(parseFloat(value) * 1000);
        },

        spellNumber(number) {
            const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
            const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
            const scales = ['', 'Thousand', 'Million', 'Billion', 'Trillion'];

            if (number === 0) {
                return 'Zero';
            }

            const spellChunk = (chunk) => {
                const parts = [];
                const hundreds = Math.floor(chunk / 100);
                const remainder = chunk % 100;

                if (hundreds > 0) {
                    parts.push(`${ones[hundreds]} Hundred`);
                }

                if (remainder >= 20) {
                    parts.push(tens[Math.floor(remainder / 10)] + (remainder % 10 ? ` ${ones[remainder % 10]}` : ''));
                } else if (remainder > 0) {
                    parts.push(ones[remainder]);
                }

                return parts.join(' ');
            };

            const words = [];
            let scale = 0;

            while (number > 0) {
                const chunk = number % 1000;

                if (chunk !== 0) {
                    words.unshift(spellChunk(chunk) + (scales[scale] ? ` ${scales[scale]}` : ''));
                }

                number = Math.floor(number / 1000);
                scale += 1;
            }

            return words.join(' ');
        },

        filsToWords(fils) {
            if (fils === 0) {
                return 'Zero Kuwaiti Dinar and 000 Fils';
            }

            const sign = fils < 0 ? 'Minus ' : '';
            const absolute = Math.abs(fils);

            return `${sign}${this.spellNumber(Math.floor(absolute / 1000))} Kuwaiti Dinar and ${String(absolute % 1000).padStart(3, '0')} Fils`;
        },

        syncAmountInWords() {
            const form = this.form || {};
            const subTotal = ['works_original', 'works_provisional', 'works_variation', 'material_on_site']
                .reduce((sum, field) => sum + this.amountFils(form[field]), 0);
            const retentionEntered = this.amountFils(form.retention);
            const retention = retentionEntered !== 0 ? retentionEntered : Math.round(subTotal * 0.10);
            const certificateTotal = subTotal
                - retention
                + this.amountFils(form.original_advance)
                - this.amountFils(form.advance_repayment)
                + this.amountFils(form.balance_repaid)
                + this.amountFils(form.bank_guarantee_release)
                + this.amountFils(form.additions_omissions);
            const netPayment = certificateTotal - this.amountFils(form.previous_paid);

            this.form.amount_in_words = this.filsToWords(netPayment);
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.syncAmountInWords();
            this.clearFormErrors();
            Flux.modal('cpa-form-modal').show();
        },

        showEditFormModal(cpa) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(cpa),
            };
            this.syncAmountInWords();
            this.clearFormErrors();
            Flux.modal('cpa-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'cpa');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateCpa();
            } else {
                this.storeCpa();
            }
        },

        advanceNextCpaNumber(createdCpaNumber) {
            const current = parseInt(this.nextCpaNumber, 10) || 0;
            const created = parseInt(createdCpaNumber, 10) || 0;

            this.nextCpaNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeCpa() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/cpa', this.form)
                .then(response => {
                    this.cpas.unshift(response.data);
                    this.total++;
                    window.refreshSubmittalCounts?.();
                    this.advanceNextCpaNumber(response.data.cpa_number);
                    Flux.modal('cpa-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create CPA.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateCpa() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/cpa/${this.form.id}`, this.form)
                .then(response => {
                    this.cpas = this.cpas.map(cpa => cpa.id === this.form.id ? response.data : cpa);
                    Flux.modal('cpa-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update CPA.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this CPA? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/cpa/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate CPA PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.cpas = this.cpas.map((item) => item.id === record.id ? record : item);
        },

        deleteCpa(cpa) {
            if (!confirm('Are you sure you want to delete this CPA?')) {
                return;
            }
            this.deleting = cpa.id;
            axios.delete(`/cpa/${cpa.id}`)
                .then(() => {
                    this.cpas = this.cpas.filter(item => item.id !== cpa.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete CPA.';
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

        getLastUpdatedAttachment(cpa) {
            const attachments = cpa.attachments || [];
            if (attachments.length === 0) {
                return cpa.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(cpa.updated_at).getTime());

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
            const index = this.cpas.findIndex(cpa => cpa.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.cpas[index] };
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

            this.cpas.splice(index, 1, record);
        },
    }));
});
