document.addEventListener('alpine:init', () => {
    Alpine.data('hseComponent', () => ({
        hses: [],
        nextHseNumber: window.submittalNextNumbers?.hse || '',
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
        openSections: ['details', 'manpower'],
        ...window.submittalActionMixin('hse', 'hses'),

        init() {
            this.$watch('filters', () => {
                this.current_page = 1;
                this.fetchHses();
            });
            this.filters = this.getEmptyFilters();
        },

        getEmptyFilters() {
            return {
                hse_number: '',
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
                hse_number: this.nextHseNumber,
                revision: '00',
                date: '',
                description: '',
                month: 'jan',
                year: 2026,
                project_title: 'Arkan SSA Seaside Pro- Bid Pack - 01 Enabling Works',
                project_no: '',
                main_contractor: 'Unipiles Gen. Building Contracting',
                client: '',
                prepared_by: 'Pace',
                office_country: '',
                total_no_of_employees: '',
                manhours_worked_total: '',
                manhours_worked_without_lti: '',
                no_of_employees_inducted: '',
                no_of_specialised_training_sessions_by_contractor: '',
                no_of_training_sessions_by_pace: '',
                average_training_hours_undertaken_hrs: '',
                total_no_of_training_programs: '',
                near_miss: '',
                dangerous_occurrences: '',
                first_aid_cases: '',
                medical_treatment_cases_mtc: '',
                restricted_work_cases_rwc: '',
                lost_work_days_injuries: '',
                lost_work_days_occupational_illness: '',
                lost_work_days_cases_lwc: '',
                fatality: '',
                permanent_total_disability: '',
                permanent_partial_disability: '',
                total_reportable_cases_trc: '',
                lost_time_injury_lti: '',
                no_of_lost_man_days: '',
                lti_frequency_rate_ltifr: '',
                lti_severity_rate_ltisr: '',
                total_reportable_cases_frequency_trcfr: '',
                fire_other_incident: '',
                journey_travel_incidents: '',
                no_of_contractor_covid_19_cases_confirmed: '',
                no_of_pace_covid_19_cases_confirmed: '',
                abrasion: '',
                bruising: '',
                burn_hot_surface: '',
                fracture: '',
                dislocation: '',
                laceration: '',
                puncture: '',
                scald_hot_liquid: '',
                strain_sprain_tear_muscular: '',
                other_provide_details_effects: '',
                head_neck: '',
                ears_nose_throat: '',
                eye: '',
                trunk: '',
                back: '',
                arm_wrist: '',
                hand: '',
                leg_ankle: '',
                foot: '',
                other_provide_details_part_of_body_hurt: '',
                minor_environmental_incidents: '',
                moderate_environmental_incidents: '',
                major_environmental_incidents: '',
                spill_release_discharge_to_land: '',
                spill_release_discharge_to_water_including_groundwater: '',
                release_discharge_to_atmosphere: '',
                environmental_noise_vibration: '',
                unauthorized_accidental_vegetation_removal_or_harm: '',
                harm_to_animal_species: '',
                unauthorized_accidental_damage_to_heritage_site_item: '',
                other_provide_details_consequences: '',
                general_waste_ton: '',
                paper_ton: '',
                plastic_ton: '',
                cardboard_ton: '',
                wood_ton: '',
                metal_scrap_ton: '',
                hazardous_waste_liquid_gal: '',
                hazardous_waste_solid_ton: '',
                recycled_reused_materials_ton: '',
                electricity_kw: '',
                water_gal: '',
                fuel_gal: '',
                total_no_of_open_svn_s: '',
                no_of_svn_s_issued_by_pace: '',
                no_of_svn_s_closed_by_contractor: '',
                total_no_of_open_hse_jsi_s: '',
                total_no_of_rejected_svn_s: '',
                no_of_stop_work_notice_issued_by_pace_or_client: '',
                no_of_ncr_s_issued_to_pace: '',
                no_of_ncr_s_closed_by_pace: '',
                no_of_safety_leadership_tours_conducted_by_pace_pd_re: '',
                main_contractor_hse_score_average_of_the_two_audits: '',
                no_of_internal_audits_conducted_by_pace_corporate: '',
                sector_regulatory_authority_external_parties_inspection: '',
                emergency_evacuation_drill: '',
                kd_value_of_contractor_recommended_svn_penalties_to_client: '',
                kd_value_of_svn_penalties_agreed_by_client: '',
                no_of_safety_award_winners: '',
            };
        },

        fetchHses() {
            this.error = null;
            axios.get('/hse', {
                params: {
                    page: this.current_page,
                    per_page: this.per_page,
                    filters: this.filters,
                },
            })
                .then(response => {
                    this.hses = this.current_page === 1
                        ? response.data.data
                        : [...this.hses, ...response.data.data];
                    this.current_page = response.data.current_page;
                    this.last_page = response.data.last_page;
                    this.per_page = response.data.per_page;
                    this.total = response.data.total;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to load HSEs.';
                    console.error(error);
                });
        },

        loadMore() {
            this.current_page++;
            this.fetchHses();
        },

        toggleSection(key) {
            this.openSections = this.openSections.includes(key)
                ? this.openSections.filter((section) => section !== key)
                : [...this.openSections, key];
        },

        expandAllSections() {
            this.openSections = [
                'details', 'manpower', 'training', 'incidents', 'effects', 'body',
                'environmental', 'consequences', 'waste', 'energy', 'inspections',
            ];
        },

        collapseAllSections() {
            this.openSections = ['details'];
        },

        sectionFilledCount(key) {
            const sections = {
                manpower: ['total_no_of_employees', 'manhours_worked_total', 'manhours_worked_without_lti'],
                training: ['no_of_employees_inducted', 'no_of_specialised_training_sessions_by_contractor', 'no_of_training_sessions_by_pace', 'average_training_hours_undertaken_hrs', 'total_no_of_training_programs'],
                incidents: ['near_miss', 'dangerous_occurrences', 'first_aid_cases', 'medical_treatment_cases_mtc', 'restricted_work_cases_rwc', 'lost_work_days_injuries', 'lost_work_days_occupational_illness', 'lost_work_days_cases_lwc', 'fatality', 'permanent_total_disability', 'permanent_partial_disability', 'total_reportable_cases_trc', 'lost_time_injury_lti', 'no_of_lost_man_days', 'lti_frequency_rate_ltifr', 'lti_severity_rate_ltisr', 'total_reportable_cases_frequency_trcfr', 'fire_other_incident', 'journey_travel_incidents', 'no_of_contractor_covid_19_cases_confirmed', 'no_of_pace_covid_19_cases_confirmed'],
                effects: ['abrasion', 'bruising', 'burn_hot_surface', 'fracture', 'dislocation', 'laceration', 'puncture', 'scald_hot_liquid', 'strain_sprain_tear_muscular', 'other_provide_details_effects'],
                body: ['head_neck', 'ears_nose_throat', 'eye', 'trunk', 'back', 'arm_wrist', 'hand', 'leg_ankle', 'foot', 'other_provide_details_part_of_body_hurt'],
                environmental: ['minor_environmental_incidents', 'moderate_environmental_incidents', 'major_environmental_incidents'],
                consequences: ['spill_release_discharge_to_land', 'spill_release_discharge_to_water_including_groundwater', 'release_discharge_to_atmosphere', 'environmental_noise_vibration', 'unauthorized_accidental_vegetation_removal_or_harm', 'harm_to_animal_species', 'unauthorized_accidental_damage_to_heritage_site_item', 'other_provide_details_consequences'],
                waste: ['general_waste_ton', 'paper_ton', 'plastic_ton', 'cardboard_ton', 'wood_ton', 'metal_scrap_ton', 'hazardous_waste_liquid_gal', 'hazardous_waste_solid_ton', 'recycled_reused_materials_ton'],
                energy: ['electricity_kw', 'water_gal', 'fuel_gal'],
                inspections: ['total_no_of_open_svn_s', 'no_of_svn_s_issued_by_pace', 'no_of_svn_s_closed_by_contractor', 'total_no_of_open_hse_jsi_s', 'total_no_of_rejected_svn_s', 'no_of_stop_work_notice_issued_by_pace_or_client', 'no_of_ncr_s_issued_to_pace', 'no_of_ncr_s_closed_by_pace', 'no_of_safety_leadership_tours_conducted_by_pace_pd_re', 'main_contractor_hse_score_average_of_the_two_audits', 'no_of_internal_audits_conducted_by_pace_corporate', 'sector_regulatory_authority_external_parties_inspection', 'emergency_evacuation_drill', 'kd_value_of_contractor_recommended_svn_penalties_to_client', 'kd_value_of_svn_penalties_agreed_by_client', 'no_of_safety_award_winners'],
            };

            return (sections[key] || []).filter((field) => {
                const value = this.form?.[field];

                return value !== null && value !== undefined && String(value).trim() !== '';
            }).length;
        },

        showCreateFormModal() {
            this.form = this.getEmptyForm();
            this.openSections = ['details', 'manpower'];
            this.clearFormErrors();
            Flux.modal('hse-form-modal').show();
        },

        showEditFormModal(hse) {
            this.form = {
                ...this.getEmptyForm(),
                ...this.withoutActionFields(hse),
            };
            this.openSections = ['details', 'manpower'];
            this.clearFormErrors();
            Flux.modal('hse-form-modal').show();
        },

        submitForm() {
            const errors = window.validateSubmittalForm(this.form, 'hse');

            if (Object.keys(errors).length > 0) {
                this.formErrors = errors;
                this.error = null;

                return;
            }

            if (this.form.id) {
                this.updateHse();
            } else {
                this.storeHse();
            }
        },

        advanceNextHseNumber(createdHseNumber) {
            const current = parseInt(this.nextHseNumber, 10) || 0;
            const created = parseInt(createdHseNumber, 10) || 0;

            this.nextHseNumber = String(Math.max(current, created) + 1).padStart(3, '0');
        },

        storeHse() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.post('/hse', this.form)
                .then(response => {
                    this.hses.unshift(response.data);
                    this.total++;
                    window.refreshSubmittalCounts?.();
                    this.advanceNextHseNumber(response.data.hse_number);
                    Flux.modal('hse-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to create HSE.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        updateHse() {
            this.submitting = true;
            this.error = null;
            this.clearFormErrors();
            axios.put(`/hse/${this.form.id}`, this.form)
                .then(response => {
                    this.hses = this.hses.map(hse => hse.id === this.form.id ? response.data : hse);
                    Flux.modal('hse-form-modal').close();
                })
                .catch(error => {
                    this.setFormErrors(error, 'Unable to update HSE.');
                    console.error(error);
                })
                .finally(() => {
                    this.submitting = false;
                });
        },

        regenerateSubmittal(record) {
            if (!confirm('Regenerate the PDF for this HSE? The generated attachment will be replaced.')) {
                return;
            }

            this.regenerating = record.id;
            this.error = null;

            axios.post(`/hse/${record.id}/regenerate`)
                .then((response) => {
                    this.replaceRecord(response.data);
                })
                .catch((error) => {
                    console.error('Error:', error);
                    this.error = error.response?.data?.error || 'Unable to regenerate HSE PDF.';
                })
                .finally(() => {
                    this.regenerating = null;
                });
        },

        replaceRecord(record) {
            this.hses = this.hses.map((item) => item.id === record.id ? record : item);
        },

        deleteHse(hse) {
            if (!confirm('Are you sure you want to delete this HSE?')) {
                return;
            }
            this.deleting = hse.id;
            axios.delete(`/hse/${hse.id}`)
                .then(() => {
                    this.hses = this.hses.filter(item => item.id !== hse.id);
                    this.total--;
                })
                .catch(error => {
                    this.error = error.response?.data?.error || 'Unable to delete HSE.';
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

        getLastUpdatedAttachment(hse) {
            const attachments = hse.attachments || [];
            if (attachments.length === 0) {
                return hse.updated_at;
            }
            const max = attachments.reduce((latest, attachment) => {
                return Math.max(latest, new Date(attachment.updated_at).getTime());
            }, new Date(hse.updated_at).getTime());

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
            const index = this.hses.findIndex(hse => hse.id === attachableId);

            if (index === -1) {
                return;
            }

            const record = { ...this.hses[index] };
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

            this.hses.splice(index, 1, record);
        },
    }));
});
