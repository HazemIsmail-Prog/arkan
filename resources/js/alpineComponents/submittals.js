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

// Fields owned by the approver-only "Take Action" form, per submittal type.
window.submittalActionFields = {
    tr: ['engineer_approval_comments'],
    ir: ['approval', 'engineer_comments'],
    rfssa: ['approval', 'engineer_comments'],
    rfsa: ['approval', 'engineer_response'],
    mir: ['engineer_approval_comments'],
};

// Row-level fields an approver may set (currently only TR items).
window.submittalActionItemFields = {
    tr: ['action'],
};

window.submittalItemDisplayFields = [
    'qty', 'reference', 'item_seq', 'description', 'type', 'submitted_for',
];

// Alpine state and methods shared by every per-type submittal component.
window.submittalActionMixin = (type, listName) => ({
    actionForm: {},
    actionSubmitting: false,

    getEmptyActionForm() {
        const form = Object.fromEntries(
            (window.submittalActionFields[type] || []).map(field => [field, ''])
        );

        if (window.submittalActionItemFields[type]) {
            form.items = [];
        }

        return form;
    },

    // Data-entry forms never send approval/action fields.
    withoutActionFields(record) {
        const omitted = new Set(window.submittalActionFields[type] || []);

        return Object.fromEntries(
            Object.entries(record || {}).filter(([field]) => !omitted.has(field))
        );
    },

    showActionFormModal(record) {
        if (! window.canTakeSubmittalsAction) {
            return;
        }

        const actionForm = this.getEmptyActionForm();
        actionForm.id = record.id;

        (window.submittalActionFields[type] || []).forEach(field => {
            actionForm[field] = record[field] ?? '';
        });

        const itemFields = window.submittalActionItemFields[type] || [];

        if (itemFields.length) {
            actionForm.items = (record.items || []).map(item => {
                const row = { id: item.id };

                window.submittalItemDisplayFields.forEach(field => {
                    row[field] = item[field] ?? '';
                });

                itemFields.forEach(field => {
                    row[field] = item[field] ?? '';
                });

                return row;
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

        this.actionSubmitting = true;
        this.error = null;
        this.clearFormErrors();

        axios.put(`/${type}/${this.actionForm.id}/action`, this.actionForm)
            .then(response => {
                this[listName] = this[listName].map(record =>
                    record.id === response.data.id ? response.data : record
                );
                this.actionForm = this.getEmptyActionForm();
                Flux.modal(`${type}-action-modal`).close();
            })
            .catch(error => {
                this.setFormErrors(error, `Unable to take action on ${type.toUpperCase()}.`);
                console.error(error);
            })
            .finally(() => {
                this.actionSubmitting = false;
            });
    },
});

document.addEventListener('alpine:init', () => {
    Alpine.data('submittalsComponent', () => ({
        activeTab: window.submittalsDefaultTab || 'tr',
    }))
});
