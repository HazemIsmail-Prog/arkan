@php
    $entryFields = collect($schema['fields'] ?? [])
        ->filter(fn (array $field): bool => ($field['context'] ?? '') === 'entry')
        ->values();
    $fieldsByKey = $entryFields->keyBy('key');

    // Sections mirror the printed HSE sheet order. Each metric keeps its
    // printed code; section headers from the sheet are titles, not inputs.
    $sections = [
        ['key' => 'details', 'title' => __('Report Details'), 'fields' => ['hse_number', 'date', 'month', 'year', 'project_title', 'project_no', 'main_contractor', 'client', 'prepared_by', 'office_country']],
        ['key' => 'manpower', 'title' => __('1.0 Manpower'), 'fields' => ['total_no_of_employees', 'manhours_worked_total', 'manhours_worked_without_lti']],
        ['key' => 'training', 'title' => __('2.0 HS&E Training'), 'fields' => ['no_of_employees_inducted', 'no_of_specialised_training_sessions_by_contractor', 'no_of_training_sessions_by_pace', 'average_training_hours_undertaken_hrs', 'total_no_of_training_programs']],
        ['key' => 'incidents', 'title' => __('3.0 HS&E Incidents'), 'fields' => ['near_miss', 'dangerous_occurrences', 'first_aid_cases', 'medical_treatment_cases_mtc', 'restricted_work_cases_rwc', 'lost_work_days_injuries', 'lost_work_days_occupational_illness', 'lost_work_days_cases_lwc', 'fatality', 'permanent_total_disability', 'permanent_partial_disability', 'total_reportable_cases_trc', 'lost_time_injury_lti', 'no_of_lost_man_days', 'lti_frequency_rate_ltifr', 'lti_severity_rate_ltisr', 'total_reportable_cases_frequency_trcfr', 'fire_other_incident', 'journey_travel_incidents', 'no_of_contractor_covid_19_cases_confirmed', 'no_of_pace_covid_19_cases_confirmed']],
        ['key' => 'effects', 'title' => __('3.1 Effects'), 'fields' => ['abrasion', 'bruising', 'burn_hot_surface', 'fracture', 'dislocation', 'laceration', 'puncture', 'scald_hot_liquid', 'strain_sprain_tear_muscular', 'other_provide_details_effects']],
        ['key' => 'body', 'title' => __('3.2 Part of Body Hurt'), 'fields' => ['head_neck', 'ears_nose_throat', 'eye', 'trunk', 'back', 'arm_wrist', 'hand', 'leg_ankle', 'foot', 'other_provide_details_part_of_body_hurt']],
        ['key' => 'environmental', 'title' => __('3.3 Environmental'), 'fields' => ['minor_environmental_incidents', 'moderate_environmental_incidents', 'major_environmental_incidents']],
        ['key' => 'consequences', 'title' => __('3.4 Consequences'), 'fields' => ['spill_release_discharge_to_land', 'spill_release_discharge_to_water_including_groundwater', 'release_discharge_to_atmosphere', 'environmental_noise_vibration', 'unauthorized_accidental_vegetation_removal_or_harm', 'harm_to_animal_species', 'unauthorized_accidental_damage_to_heritage_site_item', 'other_provide_details_consequences']],
        ['key' => 'waste', 'title' => __('4.0 Waste Management'), 'fields' => ['general_waste_ton', 'paper_ton', 'plastic_ton', 'cardboard_ton', 'wood_ton', 'metal_scrap_ton', 'hazardous_waste_liquid_gal', 'hazardous_waste_solid_ton', 'recycled_reused_materials_ton']],
        ['key' => 'energy', 'title' => __('5.0 Energy Consumption'), 'fields' => ['electricity_kw', 'water_gal', 'fuel_gal']],
        ['key' => 'inspections', 'title' => __('6.0 Inspections and Monitoring (Pace Only)'), 'fields' => ['total_no_of_open_svn_s', 'no_of_svn_s_issued_by_pace', 'no_of_svn_s_closed_by_contractor', 'total_no_of_open_hse_jsi_s', 'total_no_of_rejected_svn_s', 'no_of_stop_work_notice_issued_by_pace_or_client', 'no_of_ncr_s_issued_to_pace', 'no_of_ncr_s_closed_by_pace', 'no_of_safety_leadership_tours_conducted_by_pace_pd_re', 'main_contractor_hse_score_average_of_the_two_audits', 'no_of_internal_audits_conducted_by_pace_corporate', 'sector_regulatory_authority_external_parties_inspection', 'emergency_evacuation_drill', 'kd_value_of_contractor_recommended_svn_penalties_to_client', 'kd_value_of_svn_penalties_agreed_by_client', 'no_of_safety_award_winners']],
    ];

    $metricCode = function (string $key) use ($fieldsByKey): string {
        $label = $fieldsByKey[$key]['label']['en'] ?? '';

        return str_contains($label, ' - ') ? explode(' - ', $label)[0] : '';
    };

    $metricName = function (string $key) use ($fieldsByKey): string {
        $label = $fieldsByKey[$key]['label']['en'] ?? $key;

        return str_contains($label, ' - ') ? explode(' - ', $label, 2)[1] : $label;
    };
@endphp

<flux:modal name="{{ $type }}-form-modal" variant="flyout" x-on:close="form = getEmptyForm(); clearFormErrors()">
    <form @submit.prevent="submitForm" class="space-y-6" x-bind:disabled="submitting">
        <template x-if="form.id">
            <flux:heading size="lg">{{ __('Update :type', ['type' => $label]) }}</flux:heading>
        </template>
        <template x-if="!form.id">
            <flux:heading size="lg">{{ __('Create :type', ['type' => $label]) }}</flux:heading>
        </template>

        <div
            x-show="hasFormErrors()"
            class="rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-300"
            role="alert"
        >
            <p class="font-medium">{{ __('Please correct the highlighted fields.') }}</p>
            <ul class="mt-1 list-disc ps-5">
                <template x-for="(message, index) in formErrorMessages()" :key="index">
                    <li x-text="message"></li>
                </template>
            </ul>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button type="button" size="xs" variant="ghost" @click="expandAllSections()">{{ __('Expand all') }}</flux:button>
            <flux:button type="button" size="xs" variant="ghost" @click="collapseAllSections()">{{ __('Collapse all') }}</flux:button>
        </div>

        <flux:field>
            <flux:label>{{ __('Description') }}</flux:label>
            <flux:textarea x-model="form.description" rows="2" />
            <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('description')" x-text="errorFor('description')"></p>
        </flux:field>

        @foreach ($sections as $section)
            <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                <button
                    type="button"
                    class="flex w-full items-center justify-between bg-zinc-50 px-3 py-2 text-left dark:bg-zinc-800"
                    @click="toggleSection('{{ $section['key'] }}')"
                    :aria-expanded="openSections.includes('{{ $section['key'] }}')"
                >
                    <span class="text-sm font-semibold text-zinc-800 dark:text-zinc-100">{{ $section['title'] }}</span>
                    <span class="flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                        <span x-show="sectionFilledCount('{{ $section['key'] }}') > 0" x-text="sectionFilledCount('{{ $section['key'] }}') + ' / {{ count($section['fields']) }}'"></span>
                        <flux:icon.chevron-down class="size-4 transition-transform" x-bind:class="openSections.includes('{{ $section['key'] }}') ? 'rotate-180' : ''" />
                    </span>
                </button>

                <div x-show="openSections.includes('{{ $section['key'] }}')" x-cloak class="p-3">
                    @if ($section['key'] === 'details')
                        <div class="grid grid-cols-2 gap-4">
                            @foreach ($section['fields'] as $key)
                                @php($field = $fieldsByKey[$key])
                                @if ($field)
                                    <div>
                                        @if (($field['input_type'] ?? 'text') === 'select')
                                            <flux:select x-model="form.{{ $key }}" label="{{ __($field['label']['en'] ?? $key) }}" :required="$field['required']">
                                                @foreach ($field['options'] ?? [] as $value => $optionLabel)
                                                    <option value="{{ $value }}">{{ __($optionLabel) }}</option>
                                                @endforeach
                                            </flux:select>
                                        @elseif (($field['input_type'] ?? 'text') === 'date')
                                            <flux:input x-model="form.{{ $key }}" type="date" label="{{ __($field['label']['en'] ?? $key) }}" :required="$field['required']" />
                                        @elseif (($field['input_type'] ?? 'text') === 'number')
                                            <flux:input x-model="form.{{ $key }}" type="number" step="1" label="{{ __($field['label']['en'] ?? $key) }}" :required="$field['required']" />
                                        @else
                                            <flux:input x-model="form.{{ $key }}" type="text" label="{{ __($field['label']['en'] ?? $key) }}" :required="$field['required']" />
                                        @endif
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $key }}')" x-text="errorFor('{{ $key }}')"></p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-zinc-500 dark:text-zinc-400">
                                    <th class="w-16 px-2 py-1 font-medium">{{ __('No.') }}</th>
                                    <th class="px-2 py-1 font-medium">{{ __('Metric') }}</th>
                                    <th class="w-40 px-2 py-1 font-medium">{{ __('Value') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($section['fields'] as $key)
                                    @php($field = $fieldsByKey[$key])
                                    @if ($field)
                                        <tr class="align-top">
                                            <td class="whitespace-nowrap px-2 py-1 text-zinc-500 dark:text-zinc-400">{{ $metricCode($key) }}</td>
                                            <td class="px-2 py-1 text-zinc-800 dark:text-zinc-100">{{ __($metricName($key)) }}</td>
                                            <td class="px-2 py-1">
                                                <flux:input x-model="form.{{ $key }}" type="number" step="0.001" />
                                                <p class="mt-1 text-xs text-red-600 dark:text-red-400" x-show="errorFor('{{ $key }}')" x-text="errorFor('{{ $key }}')"></p>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        @endforeach

        <div class="flex">
            <flux:spacer />
            <flux:button type="submit" variant="primary">{{ __('Save') }}</flux:button>
        </div>
    </form>
</flux:modal>
