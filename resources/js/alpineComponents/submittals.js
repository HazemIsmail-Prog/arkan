// Shared helpers for the Submittals page (all five tabs).
window.formatSubmittalDateTime = (value) => {
    if (!value) {
        return '—';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return value;
    }

    const pad = (number) => String(number).padStart(2, '0');

    return `${pad(date.getDate())}-${pad(date.getMonth() + 1)}-${date.getFullYear()} ${pad(date.getHours())}:${pad(date.getMinutes())}`;
};

window.formatSubmittalDateOnly = (value) => {
    if (!value) {
        return '—';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return String(value).slice(0, 10);
    }

    const pad = (number) => String(number).padStart(2, '0');

    return `${pad(date.getDate())}-${pad(date.getMonth() + 1)}-${date.getFullYear()}`;
};

window.formatSubmittalTimeOnly = (value) => {
    if (!value) {
        return '';
    }

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return '';
    }

    const pad = (number) => String(number).padStart(2, '0');

    return `${pad(date.getHours())}:${pad(date.getMinutes())}`;
};

window.submittalStatus = (type, record) => {
    const approval = record?.approval ? String(record.approval) : '';
    const labels = window.submittalOptions?.[type]?.approval || {};

    if (approval && labels[approval]) {
        const tone = approval.includes('noted') || approval.includes('resubmit') || approval.includes('information')
            ? 'amber'
            : (approval.includes('not') ? 'red' : 'emerald');

        return { label: labels[approval], tone };
    }

    if (approval) {
        return { label: approval, tone: 'zinc' };
    }

    return record?.actioned_at
        ? { label: 'Actioned', tone: 'emerald' }
        : { label: 'Pending', tone: 'red' };
};

window.submittalStatusLabel = (type, record) => window.submittalStatus(type, record).label;

window.submittalStatusClass = (type, record) => ({
    emerald: 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300',
    red: 'bg-red-50 text-red-700 dark:bg-red-900/40 dark:text-red-200',
    amber: 'bg-amber-50 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300',
    zinc: 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300',
}[window.submittalStatus(type, record).tone]);

window.submittalSchemaFor = (type) => window.submittalSchemas?.[type] || {
    fields: [],
    items: { fields: [] },
    rules: { all: {}, action: {} },
};

window.submittalFieldsFor = (type, context) => {
    const fields = window.submittalSchemaFor(type).fields || [];

    return context ? fields.filter((field) => field.context === context) : fields;
};

// Fields owned by the approver-only "Take Action" form, derived from schema.
window.submittalActionFieldsFor = (type) => window.submittalFieldsFor(type, 'action').map((field) => field.key);

// Fields owned by the response form submitted before any action, derived from schema.
window.submittalRespondFieldsFor = (type) => window.submittalFieldsFor(type, 'respond').map((field) => field.key);

window.submittalActionItemFieldsFor = (type) => {
    const fields = window.submittalSchemaFor(type).items?.fields || [];

    return fields.filter((field) => field.context === 'action').map((field) => field.key);
};

window.submittalRespondItemFieldsFor = (type) => {
    const fields = window.submittalSchemaFor(type).items?.fields || [];

    return fields.filter((field) => field.context === 'respond').map((field) => field.key);
};

window.submittalActionItemGroupsFor = (type) => window.submittalSchemas?.[type]?.action_item_groups || [];

window.submittalItemDisplayFieldsFor = (type) => {
    const fields = window.submittalSchemaFor(type).items?.fields || [];

    return fields.filter((field) => field.context === 'entry').map((field) => field.key);
};

window.submittalValidationRulesFor = (type, mode = 'all') => {
    const rules = window.submittalSchemaFor(type).rules || {};

    return rules[mode] || {};
};

const submittalRuleList = (rule) => (Array.isArray(rule) ? rule : String(rule || '').split('|'));

const submittalIsEmpty = (value) => value === null
    || value === undefined
    || value === ''
    || (Array.isArray(value) && value.length === 0);

const submittalValidateValue = (value, rules) => {
    const list = submittalRuleList(rules);
    const required = list.some((rule) => rule === 'required');
    const nullable = list.some((rule) => ['nullable', 'sometimes'].includes(rule));

    if (submittalIsEmpty(value)) {
        if (required) {
            return 'This field is required.';
        }

        return nullable ? null : null;
    }

    for (const rule of list) {
        if (rule.startsWith('max:')) {
            const max = Number(rule.split(':')[1]);
            const length = Array.isArray(value) ? value.length : String(value).length;

            if (length > max) {
                return `This value must not exceed ${max} characters/items.`;
            }
        }

        if (rule === 'date' && Number.isNaN(new Date(value).getTime())) {
            return 'This value must be a valid date.';
        }

        if (rule === 'numeric' && Number.isNaN(Number(value))) {
            return 'This value must be a number.';
        }

        if (rule.startsWith('in:')) {
            const allowed = rule.slice(3).split(',');
            const values = Array.isArray(value) ? value : [value];

            if (!values.every((item) => allowed.includes(String(item)))) {
                return 'The selected value is invalid.';
            }
        }
    }

    return null;
};

// Client-side validation uses the same schema-derived rules as the backend.
window.validateSubmittalForm = (form, type, mode = 'all') => {
    const rules = window.submittalValidationRulesFor(type, mode);
    const errors = {};
    const items = Array.isArray(form.items) ? form.items : [];

    Object.entries(rules).forEach(([field, rule]) => {
        if (field.startsWith('items.*.')) {
            const itemField = field.slice('items.*.'.length);
            items.forEach((item, index) => {
                const message = submittalValidateValue(item?.[itemField], rule);

                if (message) {
                    errors[`items.${index}.${itemField}`] = [message];
                }
            });

            return;
        }

        if (field === 'items') {
            const message = submittalValidateValue(items, rule);

            if (message) {
                errors.items = [message];
            }

            return;
        }

        const message = submittalValidateValue(form[field], rule);

        if (message) {
            errors[field] = [message];
        }
    });

    const itemSchema = window.submittalSchemaFor(type).items || {};
    const groupField = itemSchema.group_field;

    if (groupField) {
        Object.entries(itemSchema.groups || {}).forEach(([groupKey, group]) => {
            const max = Number(group.max || 0);
            const count = items.filter((item) => (item?.[groupField] || 'staff') === groupKey).length;

            if (max > 0 && count > max) {
                errors[`items.${groupKey}`] = [`This section may not have more than ${max} rows.`];
            }
        });
    }

    return errors;
};

// Alpine state and methods shared by every per-type submittal component.
window.submittalActionMixin = (type, listName) => ({
    actionForm: {},
    actionSubmitting: false,
    respondForm: {},
    respondSubmitting: false,
    unactioning: null,
    formatDateTime: window.formatSubmittalDateTime,
    formatDateOnly: window.formatSubmittalDateOnly,
    formatTimeOnly: window.formatSubmittalTimeOnly,

    // Download the current listing view (type, filters and sort) as a PDF.
    exportReport() {
        const params = new URLSearchParams();

        Object.entries(this.filters || {}).forEach(([key, value]) => {
            if (value === null || value === undefined || value === '' || value === false) {
                return;
            }

            params.append(`filters[${key}]`, value);
        });

        const query = params.toString();
        window.location.assign(`/${type}/report${query ? `?${query}` : ''}`);
    },

    getEmptyActionForm() {
        const form = Object.fromEntries(
            window.submittalActionFieldsFor(type).map((field) => [field, ''])
        );

        if (window.submittalActionItemFieldsFor(type).length) {
            form.items = [];
        }

        return form;
    },

    getEmptyRespondForm() {
        const form = Object.fromEntries(
            window.submittalRespondFieldsFor(type).map((field) => [field, ''])
        );

        if (window.submittalRespondItemFieldsFor(type).length) {
            form.items = [];
        }

        return form;
    },

    // Data-entry forms never send approval/action fields.
    withoutActionFields(record) {
        const omitted = new Set([
            ...window.submittalActionFieldsFor(type),
            ...window.submittalRespondFieldsFor(type),
        ]);

        return Object.fromEntries(
            Object.entries(record || {}).filter(([field]) => !omitted.has(field))
        );
    },

    showRespondFormModal(record) {
        if (! record.can_respond) {
            return;
        }

        const respondForm = this.getEmptyRespondForm();
        respondForm.id = record.id;

        window.submittalRespondFieldsFor(type).forEach((field) => {
            respondForm[field] = record[field] ?? '';
        });

        const itemFields = window.submittalRespondItemFieldsFor(type);
        const displayFields = window.submittalItemDisplayFieldsFor(type);

        if (itemFields.length) {
            respondForm.items = (record.items || []).map((item) => {
                const row = { id: item.id };

                displayFields.forEach((field) => {
                    row[field] = item[field] ?? '';
                });

                itemFields.forEach((field) => {
                    row[field] = item[field] ?? '';
                });

                return row;
            });
        }

        this.respondForm = respondForm;
        this.clearFormErrors();
        Flux.modal(`${type}-respond-modal`).show();
    },

    submitRespondForm() {
        if (! this.respondForm.id) {
            return;
        }

        const errors = window.validateSubmittalForm(this.respondForm, type, 'respond');

        if (Object.keys(errors).length > 0) {
            this.formErrors = errors;
            this.error = null;

            return;
        }

        this.respondSubmitting = true;
        this.error = null;
        this.clearFormErrors();

        axios.put(`/${type}/${this.respondForm.id}/respond`, this.respondForm)
            .then(response => {
                this[listName] = this[listName].map(record =>
                    record.id === response.data.id ? response.data : record
                );

                this.respondForm = this.getEmptyRespondForm();
                Flux.modal(`${type}-respond-modal`).close();
            })
            .catch(error => {
                this.setFormErrors(error, `Unable to submit the response for ${type.toUpperCase()}.`);
                console.error(error);
            })
            .finally(() => {
                this.respondSubmitting = false;
            });
    },

    // Grouped action-item helpers for types whose action stage edits
    // whole item groups (for example OT's assigned staff).
    actionItemsForGroup(group) {
        return (Array.isArray(this.actionForm.items) ? this.actionForm.items : [])
            .map((item, index) => ({ item, index }))
            .filter((entry) => (entry.item?.group || '') === group);
    },

    addActionItem(group) {
        if (! Array.isArray(this.actionForm.items)) {
            this.actionForm.items = [];
        }

        const row = { id: null, group };
        const groups = window.submittalActionItemGroupsFor?.(type) || [];

        (groups.find((candidate) => candidate.key === group)?.fields || []).forEach((field) => {
            row[field.key] = '';
        });

        this.actionForm.items.push(row);
    },

    removeActionItem(index) {
        if (! Array.isArray(this.actionForm.items)) {
            return;
        }

        this.actionForm.items.splice(index, 1);
    },

    actionGroupIsFull(group) {
        const groups = window.submittalActionItemGroupsFor?.(type) || [];
        const max = Number(groups.find((candidate) => candidate.key === group)?.max || 0);

        return max > 0 && this.actionItemsForGroup(group).length >= max;
    },

    showActionFormModal(record) {
        if (! window.canTakeSubmittalsAction) {
            return;
        }

        const actionForm = this.getEmptyActionForm();
        actionForm.id = record.id;

        window.submittalActionFieldsFor(type).forEach((field) => {
            actionForm[field] = record[field] ?? '';
        });

        const itemFields = window.submittalActionItemFieldsFor(type);
        const displayFields = window.submittalItemDisplayFieldsFor(type);

        if (itemFields.length) {
            const grouped = window.submittalActionItemGroupsFor(type);

            actionForm.items = (record.items || []).map((item) => {
                const row = { id: item.id, group: item.group || '' };

                displayFields.forEach((field) => {
                    row[field] = item[field] ?? '';
                });

                itemFields.forEach((field) => {
                    row[field] = item[field] ?? '';
                });

                return row;
            });

            // Seed empty slots for grouped action items so approvers can
            // fill every printed row without adding rows first.
            grouped.forEach((group) => {
                const existing = actionForm.items.filter((item) => item.group === group.key).length;
                const target = Math.max(existing, group.max || existing);

                for (let index = existing; index < target; index += 1) {
                    const row = { id: null, group: group.key };

                    group.fields.forEach((field) => {
                        row[field.key] = '';
                    });

                    actionForm.items.push(row);
                }
            });
        }

        this.actionForm = actionForm;
        this.clearFormErrors();
        Flux.modal(`${type}-action-modal`).show();
    },

    submitActionForm() {
        if (! window.canTakeSubmittalsAction) {
            return;
        }

        const errors = window.validateSubmittalForm(this.actionForm, type, 'action');

        if (Object.keys(errors).length > 0) {
            this.formErrors = errors;
            this.error = null;

            return;
        }

        this.actionSubmitting = true;
        this.error = null;
        this.clearFormErrors();

        axios.put(`/${type}/${this.actionForm.id}/action`, this.actionForm)
            .then(response => {
                const previous = this[listName].find(record => record.id === response.data.id);
                const wasUnactioned = previous && !previous.actioned_at;
                const isActioned = Boolean(response.data.actioned_at);

                this[listName] = this[listName].map(record =>
                    record.id === response.data.id ? response.data : record
                );

                if (wasUnactioned && isActioned && typeof this.unactionedCount === 'number') {
                    this.unactionedCount = Math.max(0, this.unactionedCount - 1);
                }

                this.actionForm = this.getEmptyActionForm();
                Flux.modal(`${type}-action-modal`).close();
                window.refreshSubmittalCounts?.();
            })
            .catch(error => {
                this.setFormErrors(error, `Unable to take action on ${type.toUpperCase()}.`);
                console.error(error);
            })
            .finally(() => {
                this.actionSubmitting = false;
            });
    },

    // Re-open an already actioned record so it can be actioned again.
    unactionSubmittal(record) {
        if (! window.canTakeSubmittalsAction || ! record.can_unaction) {
            return;
        }

        if (!confirm(`Un-action this ${type.toUpperCase()}? The approval details will be cleared.`)) {
            return;
        }

        this.unactioning = record.id;
        this.error = null;

        axios.post(`/${type}/${record.id}/unaction`)
            .then(response => {
                const previous = this[listName].find(item => item.id === response.data.id);
                const wasActioned = previous && previous.actioned_at;
                const isActioned = Boolean(response.data.actioned_at);

                this[listName] = this[listName].map(item =>
                    item.id === response.data.id ? response.data : item
                );

                if (wasActioned && ! isActioned && typeof this.unactionedCount === 'number') {
                    this.unactionedCount++;
                }

                window.refreshSubmittalCounts?.();
            })
            .catch(error => {
                this.error = error.response?.data?.error || `Unable to un-action ${type.toUpperCase()}.`;
                console.error(error);
            })
            .finally(() => {
                this.unactioning = null;
            });
    },
});

window.refreshSubmittalCounts = async () => {
    try {
        const response = await axios.get('/submittals/counts');
        const counts = response.data?.unactioned_counts || {};
        const total = Object.values(counts).reduce((sum, value) => sum + (Number(value) || 0), 0);

        document.querySelectorAll('[data-submittal-tab-count]').forEach((element) => {
            const type = element.dataset.submittalTabCount;
            const count = Number(counts[type] || 0);
            element.textContent = String(count);
            element.style.display = count === 0 ? 'none' : '';
        });

        window.dispatchEvent(new CustomEvent('submittal-counts-updated', {
            detail: { counts, total },
        }));
    } catch (error) {
        console.error('Unable to refresh submittal counts.', error);
    }
};
