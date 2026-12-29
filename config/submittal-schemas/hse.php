<?php

// Canonical schema for hse (Project Monthly HSE Statistics Report) submittals.
// One record per month: metric values print into the selected month's
// column of the full-year grid (pdf.month_columns).
return [
    'meta' => [
        'type' => 'hse',
        'label' => 'HSE',
        'prefix' => 'HSE',
        'number_field' => 'hse_number',
        'has_items' => false,
        'approval_field' => null,
        'action_field' => null,
        'action_fields' => [
        ],
        'revisionable' => false,
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'hse_number' => [
            'label' => [
                'en' => 'HSE No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'hse_number',
            'storage' => [
                'kind' => 'column',
                'key' => 'number',
            ],
            'validation' => [
                'string',
                'max:50',
            ],
        ],
        'revision' => [
            'label' => [
                'en' => 'Revision',
            ],
            'context' => 'system',
            'input_type' => 'text',
            'required' => false,
            'default' => '00',
            'request_key' => 'revision',
            'storage' => [
                'kind' => 'column',
                'key' => 'revision',
            ],
            'validation' => [
                'string',
                'max:20',
            ],
        ],
        'date' => [
            'label' => [
                'en' => 'Date',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => true,
            'default' => null,
            'request_key' => 'date',
            'storage' => [
                'kind' => 'column',
                'key' => 'date',
            ],
            'validation' => [
            ],
        ],
        'month' => [
            'label' => [
                'en' => 'Month',
            ],
            'context' => 'entry',
            'input_type' => 'select',
            'required' => true,
            'default' => 'jan',
            'request_key' => 'month',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'month',
            ],
            'validation' => [
            ],
            'options' => [
                'jan' => 'Jan',
                'feb' => 'Feb',
                'mar' => 'Mar',
                'apr' => 'Apr',
                'may' => 'May',
                'jun' => 'Jun',
                'jul' => 'Jul',
                'aug' => 'Aug',
                'sep' => 'Sep',
                'oct' => 'Oct',
                'nov' => 'Nov',
                'dec' => 'Dec',
            ],
        ],
        'year' => [
            'label' => [
                'en' => 'Year',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => true,
            'default' => 2026,
            'request_key' => 'year',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'year',
            ],
            'validation' => [
                'integer',
                'min:2000',
                'max:2100',
            ],
        ],
        'project_title' => [
            'label' => [
                'en' => 'Project Name',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'project_title',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'project_title',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'project_no' => [
            'label' => [
                'en' => 'Project No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'project_no',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'project_no',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'main_contractor' => [
            'label' => [
                'en' => 'Main Contractor',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'main_contractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'main_contractor',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'client' => [
            'label' => [
                'en' => 'Client',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'client',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'client',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'prepared_by' => [
            'label' => [
                'en' => 'Prepared By',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'prepared_by',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'prepared_by',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'office_country' => [
            'label' => [
                'en' => 'Office/Country',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'office_country',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'office_country',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'total_no_of_employees' => [
            'label' => [
                'en' => '1.1 - Total no. of employees',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'total_no_of_employees',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_no_of_employees',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'manhours_worked_total' => [
            'label' => [
                'en' => '1.2 - Manhours worked total',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'manhours_worked_total',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'manhours_worked_total',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'manhours_worked_without_lti' => [
            'label' => [
                'en' => '1.3 - Manhours worked without LTI',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'manhours_worked_without_lti',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'manhours_worked_without_lti',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_employees_inducted' => [
            'label' => [
                'en' => '2.1 - No. of Employees Inducted',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_employees_inducted',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_employees_inducted',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_specialised_training_sessions_by_contractor' => [
            'label' => [
                'en' => '2.2 - No. of Specialised Training Sessions by Contractor',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_specialised_training_sessions_by_contractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_specialised_training_sessions_by_contractor',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_training_sessions_by_pace' => [
            'label' => [
                'en' => '2.3 - No. of Training Sessions by Pace',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_training_sessions_by_pace',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_training_sessions_by_pace',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'average_training_hours_undertaken_hrs' => [
            'label' => [
                'en' => '2.4 - Average Training Hours Undertaken (hrs)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'average_training_hours_undertaken_hrs',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'average_training_hours_undertaken_hrs',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'total_no_of_training_programs' => [
            'label' => [
                'en' => '2.5 - Total no. of Training Programs',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'total_no_of_training_programs',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_no_of_training_programs',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'near_miss' => [
            'label' => [
                'en' => '3.0.1 - Near Miss',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'near_miss',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'near_miss',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'dangerous_occurrences' => [
            'label' => [
                'en' => '3.0.2 - Dangerous Occurrences',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'dangerous_occurrences',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'dangerous_occurrences',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'first_aid_cases' => [
            'label' => [
                'en' => '3.0.3 - First Aid Cases',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'first_aid_cases',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'first_aid_cases',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'medical_treatment_cases_mtc' => [
            'label' => [
                'en' => '3.0.4 - Medical Treatment Cases (MTC)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'medical_treatment_cases_mtc',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'medical_treatment_cases_mtc',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'restricted_work_cases_rwc' => [
            'label' => [
                'en' => '3.0.5 - Restricted Work Cases (RWC)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'restricted_work_cases_rwc',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'restricted_work_cases_rwc',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'lost_work_days_injuries' => [
            'label' => [
                'en' => '3.0.6 - Lost work days injuries',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'lost_work_days_injuries',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'lost_work_days_injuries',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'lost_work_days_occupational_illness' => [
            'label' => [
                'en' => '3.0.7 - Lost work days occupational illness',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'lost_work_days_occupational_illness',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'lost_work_days_occupational_illness',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'lost_work_days_cases_lwc' => [
            'label' => [
                'en' => '3.0.8 - Lost work Days Cases (LWC)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'lost_work_days_cases_lwc',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'lost_work_days_cases_lwc',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'fatality' => [
            'label' => [
                'en' => '3.0.9 - Fatality',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'fatality',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'fatality',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'permanent_total_disability' => [
            'label' => [
                'en' => '3.0.10 - Permanent Total Disability',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'permanent_total_disability',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'permanent_total_disability',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'permanent_partial_disability' => [
            'label' => [
                'en' => '3.0.11 - Permanent Partial Disability',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'permanent_partial_disability',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'permanent_partial_disability',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'total_reportable_cases_trc' => [
            'label' => [
                'en' => '3.0.12 - Total Reportable Cases(TRC)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'total_reportable_cases_trc',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_reportable_cases_trc',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'lost_time_injury_lti' => [
            'label' => [
                'en' => '3.0.13 - Lost Time Injury (LTI )',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'lost_time_injury_lti',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'lost_time_injury_lti',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_lost_man_days' => [
            'label' => [
                'en' => '3.0.14 - No. of Lost Man Days',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_lost_man_days',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_lost_man_days',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'lti_frequency_rate_ltifr' => [
            'label' => [
                'en' => '3.0.15 - LTI Frequency Rate (LTIFR)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'lti_frequency_rate_ltifr',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'lti_frequency_rate_ltifr',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'lti_severity_rate_ltisr' => [
            'label' => [
                'en' => '3.10.6 - LTI Severity Rate (LTISR)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'lti_severity_rate_ltisr',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'lti_severity_rate_ltisr',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'total_reportable_cases_frequency_trcfr' => [
            'label' => [
                'en' => '3.0.17 - Total Reportable Cases Frequency (TRCFR)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'total_reportable_cases_frequency_trcfr',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_reportable_cases_frequency_trcfr',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'fire_other_incident' => [
            'label' => [
                'en' => '3.0.18 - Fire / other incident',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'fire_other_incident',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'fire_other_incident',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'journey_travel_incidents' => [
            'label' => [
                'en' => '3.0.19 - Journey/Travel Incidents',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'journey_travel_incidents',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'journey_travel_incidents',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_contractor_covid_19_cases_confirmed' => [
            'label' => [
                'en' => '3.0.20 - No. of Contractor COVID-19 cases confirmed',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_contractor_covid_19_cases_confirmed',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_contractor_covid_19_cases_confirmed',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_pace_covid_19_cases_confirmed' => [
            'label' => [
                'en' => '3.0.21 - No. of Pace COVID-19 cases confirmed',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_pace_covid_19_cases_confirmed',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_pace_covid_19_cases_confirmed',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'abrasion' => [
            'label' => [
                'en' => '3.1.1 - Abrasion',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'abrasion',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'abrasion',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'bruising' => [
            'label' => [
                'en' => '3.1.2 - Bruising',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'bruising',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'bruising',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'burn_hot_surface' => [
            'label' => [
                'en' => '3.1.3 - Burn (hot surface)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'burn_hot_surface',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'burn_hot_surface',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'fracture' => [
            'label' => [
                'en' => '3.1.4 - Fracture',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'fracture',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'fracture',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'dislocation' => [
            'label' => [
                'en' => '3.1.5 - Dislocation',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'dislocation',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'dislocation',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'laceration' => [
            'label' => [
                'en' => '3.1.6 - Laceration',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'laceration',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'laceration',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'puncture' => [
            'label' => [
                'en' => '3.1.7 - Puncture',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'puncture',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'puncture',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'scald_hot_liquid' => [
            'label' => [
                'en' => '3.1.8 - Scald (hot liquid)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'scald_hot_liquid',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'scald_hot_liquid',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'strain_sprain_tear_muscular' => [
            'label' => [
                'en' => '3.1.9 - Strain/sprain/tear (muscular)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'strain_sprain_tear_muscular',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'strain_sprain_tear_muscular',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'other_provide_details_effects' => [
            'label' => [
                'en' => '3.1.10 - Other (Provide Details) - Effects',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'other_provide_details_effects',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'other_provide_details_effects',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'head_neck' => [
            'label' => [
                'en' => '3.2.1 - Head/neck',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'head_neck',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'head_neck',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'ears_nose_throat' => [
            'label' => [
                'en' => '3.2.2 - Ears/nose/throat',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'ears_nose_throat',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'ears_nose_throat',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'eye' => [
            'label' => [
                'en' => '3.2.3 - Eye',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'eye',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'eye',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'trunk' => [
            'label' => [
                'en' => '3.2.4 - Trunk',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'trunk',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'trunk',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'back' => [
            'label' => [
                'en' => '3.2.5 - Back',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'back',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'back',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'arm_wrist' => [
            'label' => [
                'en' => '3.2.6 - Arm/Wrist',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'arm_wrist',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'arm_wrist',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'hand' => [
            'label' => [
                'en' => '3.2.7 - Hand',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'hand',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'hand',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'leg_ankle' => [
            'label' => [
                'en' => '3.2.8 - Leg/Ankle',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'leg_ankle',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'leg_ankle',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'foot' => [
            'label' => [
                'en' => '3.2.9 - Foot',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'foot',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'foot',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'other_provide_details_part_of_body_hurt' => [
            'label' => [
                'en' => '3.2.10 - Other (Provide Details) - Part of Body Hurt',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'other_provide_details_part_of_body_hurt',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'other_provide_details_part_of_body_hurt',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'minor_environmental_incidents' => [
            'label' => [
                'en' => '3.3.1 - Minor Environmental Incidents',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'minor_environmental_incidents',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'minor_environmental_incidents',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'moderate_environmental_incidents' => [
            'label' => [
                'en' => '3.3.2 - Moderate Environmental Incidents',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'moderate_environmental_incidents',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'moderate_environmental_incidents',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'major_environmental_incidents' => [
            'label' => [
                'en' => '3.3.3 - Major Environmental Incidents',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'major_environmental_incidents',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'major_environmental_incidents',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'spill_release_discharge_to_land' => [
            'label' => [
                'en' => '3.4.1 - Spill / Release / Discharge to Land',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'spill_release_discharge_to_land',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'spill_release_discharge_to_land',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'spill_release_discharge_to_water_including_groundwater' => [
            'label' => [
                'en' => '3.4.2 - Spill / Release / Discharge to Water, including Groundwater',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'spill_release_discharge_to_water_including_groundwater',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'spill_release_discharge_to_water_including_groundwater',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'release_discharge_to_atmosphere' => [
            'label' => [
                'en' => '3.4.3 - Release / Discharge to Atmosphere',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'release_discharge_to_atmosphere',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'release_discharge_to_atmosphere',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'environmental_noise_vibration' => [
            'label' => [
                'en' => '3.4.4 - Environmental Noise / Vibration',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'environmental_noise_vibration',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'environmental_noise_vibration',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'unauthorized_accidental_vegetation_removal_or_harm' => [
            'label' => [
                'en' => '3.4.5 - Unauthorized / Accidental Vegetation Removal or Harm',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'unauthorized_accidental_vegetation_removal_or_harm',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'unauthorized_accidental_vegetation_removal_or_harm',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'harm_to_animal_species' => [
            'label' => [
                'en' => '3.4.6 - Harm to Animal Species',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'harm_to_animal_species',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'harm_to_animal_species',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'unauthorized_accidental_damage_to_heritage_site_item' => [
            'label' => [
                'en' => '3.4.7 - Unauthorized / Accidental Damage to Heritage Site/Item',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'unauthorized_accidental_damage_to_heritage_site_item',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'unauthorized_accidental_damage_to_heritage_site_item',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'other_provide_details_consequences' => [
            'label' => [
                'en' => '3.4.8 - Other (Provide Details) - Consequences',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'other_provide_details_consequences',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'other_provide_details_consequences',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'general_waste_ton' => [
            'label' => [
                'en' => '4.1 - General waste (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'general_waste_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'general_waste_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'paper_ton' => [
            'label' => [
                'en' => '4.2 - Paper (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'paper_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'paper_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'plastic_ton' => [
            'label' => [
                'en' => '4.2b - Plastic (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'plastic_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'plastic_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'cardboard_ton' => [
            'label' => [
                'en' => '4.3 - Cardboard (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'cardboard_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'cardboard_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'wood_ton' => [
            'label' => [
                'en' => '4.5 - Wood (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'wood_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'wood_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'metal_scrap_ton' => [
            'label' => [
                'en' => '4.6 - Metal Scrap (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'metal_scrap_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'metal_scrap_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'hazardous_waste_liquid_gal' => [
            'label' => [
                'en' => '4.7 - Hazardous waste - liquid (Gal)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'hazardous_waste_liquid_gal',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'hazardous_waste_liquid_gal',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'hazardous_waste_solid_ton' => [
            'label' => [
                'en' => '4.8 - Hazardous waste - solid (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'hazardous_waste_solid_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'hazardous_waste_solid_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'recycled_reused_materials_ton' => [
            'label' => [
                'en' => '4.9 - Recycled/Reused materials (Ton)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'recycled_reused_materials_ton',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'recycled_reused_materials_ton',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'electricity_kw' => [
            'label' => [
                'en' => '5.1 - Electricity (kW)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'electricity_kw',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'electricity_kw',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'water_gal' => [
            'label' => [
                'en' => '5.2 - Water (Gal)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'water_gal',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'water_gal',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'fuel_gal' => [
            'label' => [
                'en' => '5.3 - Fuel (Gal)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'fuel_gal',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'fuel_gal',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'total_no_of_open_svn_s' => [
            'label' => [
                'en' => '6.1 - Total No. of Open SVN\'s',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'total_no_of_open_svn_s',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_no_of_open_svn_s',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_svn_s_issued_by_pace' => [
            'label' => [
                'en' => '6.2 - No. of SVN\'s issued by Pace',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_svn_s_issued_by_pace',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_svn_s_issued_by_pace',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_svn_s_closed_by_contractor' => [
            'label' => [
                'en' => '6.3 - No. of SVN\'s closed by Contractor',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_svn_s_closed_by_contractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_svn_s_closed_by_contractor',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'total_no_of_open_hse_jsi_s' => [
            'label' => [
                'en' => '6.4 - Total No. of Open HSE JSI\'s',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'total_no_of_open_hse_jsi_s',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_no_of_open_hse_jsi_s',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'total_no_of_rejected_svn_s' => [
            'label' => [
                'en' => '6.5 - Total No. of Rejected SVN\'s',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'total_no_of_rejected_svn_s',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_no_of_rejected_svn_s',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_stop_work_notice_issued_by_pace_or_client' => [
            'label' => [
                'en' => '6.6 - No. of Stop Work Notice issued by Pace or Client',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_stop_work_notice_issued_by_pace_or_client',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_stop_work_notice_issued_by_pace_or_client',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_ncr_s_issued_to_pace' => [
            'label' => [
                'en' => '6.7 - No. of NCR\'s issued to Pace',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_ncr_s_issued_to_pace',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_ncr_s_issued_to_pace',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_ncr_s_closed_by_pace' => [
            'label' => [
                'en' => '6.8 - No. of NCR\'s closed by Pace',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_ncr_s_closed_by_pace',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_ncr_s_closed_by_pace',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_safety_leadership_tours_conducted_by_pace_pd_re' => [
            'label' => [
                'en' => '6.9 - No. of Safety Leadership Tours conducted by Pace PD/RE',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_safety_leadership_tours_conducted_by_pace_pd_re',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_safety_leadership_tours_conducted_by_pace_pd_re',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'main_contractor_hse_score_average_of_the_two_audits' => [
            'label' => [
                'en' => '6.10 - Main Contractor HSE Score (Average % of the two audits)',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'main_contractor_hse_score_average_of_the_two_audits',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'main_contractor_hse_score_average_of_the_two_audits',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_internal_audits_conducted_by_pace_corporate' => [
            'label' => [
                'en' => '6.11 - No. of Internal Audits conducted by Pace Corporate',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_internal_audits_conducted_by_pace_corporate',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_internal_audits_conducted_by_pace_corporate',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'sector_regulatory_authority_external_parties_inspection' => [
            'label' => [
                'en' => '6.12 - Sector Regulatory Authority / External Parties Inspection',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'sector_regulatory_authority_external_parties_inspection',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'sector_regulatory_authority_external_parties_inspection',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'emergency_evacuation_drill' => [
            'label' => [
                'en' => '6.13 - Emergency Evacuation Drill',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'emergency_evacuation_drill',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'emergency_evacuation_drill',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'kd_value_of_contractor_recommended_svn_penalties_to_client' => [
            'label' => [
                'en' => '6.14 - KD value of Contractor recommended SVN Penalties to Client',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'kd_value_of_contractor_recommended_svn_penalties_to_client',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'kd_value_of_contractor_recommended_svn_penalties_to_client',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'kd_value_of_svn_penalties_agreed_by_client' => [
            'label' => [
                'en' => '6.15 - KD value of SVN Penalties agreed by Client',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'kd_value_of_svn_penalties_agreed_by_client',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'kd_value_of_svn_penalties_agreed_by_client',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
        'no_of_safety_award_winners' => [
            'label' => [
                'en' => '6.16 - No. of Safety Award Winners',
            ],
            'context' => 'entry',
            'input_type' => 'number',
            'required' => false,
            'default' => null,
            'request_key' => 'no_of_safety_award_winners',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'no_of_safety_award_winners',
            ],
            'validation' => [
                'numeric',
                'min:0',
            ],
        ],
    ],
    'pdf' => [
        'pages' => [

            [
                'template' => public_path('templates/HSE-baked.pdf'),
                'template_page' => 1,
                'fields' => [
                    'year_label' => [
                        'x' => 162.0,
                        'y' => 177.5,
                        'w' => 40.0,
                        'h' => 11.4,
                    ],
                    'project_title' => [
                        'x' => 90.0,
                        'y' => 139.5,
                        'w' => 100.0,
                        'h' => 11.4,
                    ],
                    'project_no' => [
                        'x' => 90.0,
                        'y' => 150.9,
                        'w' => 100.0,
                        'h' => 11.4,
                    ],
                    'main_contractor' => [
                        'x' => 257.0,
                        'y' => 150.9,
                        'w' => 98.0,
                        'h' => 11.4,
                    ],
                    'client' => [
                        'x' => 412.0,
                        'y' => 150.9,
                        'w' => 144.0,
                        'h' => 11.4,
                    ],
                    'prepared_by' => [
                        'x' => 90.0,
                        'y' => 162.3,
                        'w' => 100.0,
                        'h' => 11.4,
                    ],
                    'office_country' => [
                        'x' => 257.0,
                        'y' => 162.3,
                        'w' => 98.0,
                        'h' => 11.4,
                    ],
                    'date' => [
                        'x' => 412.0,
                        'y' => 162.3,
                        'w' => 144.0,
                        'h' => 11.4,
                    ],
                    'total_no_of_employees' => [
                        'x' => 231.8,
                        'y' => 198.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'manhours_worked_total' => [
                        'x' => 231.8,
                        'y' => 210.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'manhours_worked_without_lti' => [
                        'x' => 231.8,
                        'y' => 221.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_employees_inducted' => [
                        'x' => 231.8,
                        'y' => 244.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_specialised_training_sessions_by_contractor' => [
                        'x' => 231.8,
                        'y' => 255.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_training_sessions_by_pace' => [
                        'x' => 231.8,
                        'y' => 267.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'average_training_hours_undertaken_hrs' => [
                        'x' => 231.8,
                        'y' => 278.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'total_no_of_training_programs' => [
                        'x' => 231.8,
                        'y' => 290.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'near_miss' => [
                        'x' => 231.8,
                        'y' => 312.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'dangerous_occurrences' => [
                        'x' => 231.8,
                        'y' => 324.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'first_aid_cases' => [
                        'x' => 231.8,
                        'y' => 335.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'medical_treatment_cases_mtc' => [
                        'x' => 231.8,
                        'y' => 347.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'restricted_work_cases_rwc' => [
                        'x' => 231.8,
                        'y' => 358.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'lost_work_days_injuries' => [
                        'x' => 231.8,
                        'y' => 369.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'lost_work_days_occupational_illness' => [
                        'x' => 231.8,
                        'y' => 381.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'lost_work_days_cases_lwc' => [
                        'x' => 231.8,
                        'y' => 392.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'fatality' => [
                        'x' => 231.8,
                        'y' => 404.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'permanent_total_disability' => [
                        'x' => 231.8,
                        'y' => 415.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'permanent_partial_disability' => [
                        'x' => 231.8,
                        'y' => 426.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'total_reportable_cases_trc' => [
                        'x' => 231.8,
                        'y' => 438.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'lost_time_injury_lti' => [
                        'x' => 231.8,
                        'y' => 449.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_lost_man_days' => [
                        'x' => 231.8,
                        'y' => 461.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'lti_frequency_rate_ltifr' => [
                        'x' => 231.8,
                        'y' => 472.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'lti_severity_rate_ltisr' => [
                        'x' => 231.8,
                        'y' => 483.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'total_reportable_cases_frequency_trcfr' => [
                        'x' => 231.8,
                        'y' => 495.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'fire_other_incident' => [
                        'x' => 231.8,
                        'y' => 506.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'journey_travel_incidents' => [
                        'x' => 231.8,
                        'y' => 518.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_contractor_covid_19_cases_confirmed' => [
                        'x' => 231.8,
                        'y' => 529.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_pace_covid_19_cases_confirmed' => [
                        'x' => 231.8,
                        'y' => 540.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'abrasion' => [
                        'x' => 231.8,
                        'y' => 563.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'bruising' => [
                        'x' => 231.8,
                        'y' => 575.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'burn_hot_surface' => [
                        'x' => 231.8,
                        'y' => 586.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'fracture' => [
                        'x' => 231.8,
                        'y' => 597.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'dislocation' => [
                        'x' => 231.8,
                        'y' => 609.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'laceration' => [
                        'x' => 231.8,
                        'y' => 620.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'puncture' => [
                        'x' => 231.8,
                        'y' => 632.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'scald_hot_liquid' => [
                        'x' => 231.8,
                        'y' => 643.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'strain_sprain_tear_muscular' => [
                        'x' => 231.8,
                        'y' => 654.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'other_provide_details_effects' => [
                        'x' => 231.8,
                        'y' => 666.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'head_neck' => [
                        'x' => 231.8,
                        'y' => 689.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'ears_nose_throat' => [
                        'x' => 231.8,
                        'y' => 700.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'eye' => [
                        'x' => 231.8,
                        'y' => 711.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'trunk' => [
                        'x' => 231.8,
                        'y' => 723.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'back' => [
                        'x' => 231.8,
                        'y' => 734.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'arm_wrist' => [
                        'x' => 231.8,
                        'y' => 746.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'hand' => [
                        'x' => 231.8,
                        'y' => 757.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                ],
                'field_groups' => [
                    'fields',
                ],
                'value_map' => [
                    'project_title' => 'project_title',
                    'project_no' => 'project_no',
                    'main_contractor' => 'main_contractor',
                    'client' => 'client',
                    'prepared_by' => 'prepared_by',
                    'office_country' => 'office_country',
                    'date' => [
                        'date',
                        'd-m-Y',
                    ],
                    'year_label' => 'year',
                    'total_no_of_employees' => 'total_no_of_employees',
                    'manhours_worked_total' => 'manhours_worked_total',
                    'manhours_worked_without_lti' => 'manhours_worked_without_lti',
                    'no_of_employees_inducted' => 'no_of_employees_inducted',
                    'no_of_specialised_training_sessions_by_contractor' => 'no_of_specialised_training_sessions_by_contractor',
                    'no_of_training_sessions_by_pace' => 'no_of_training_sessions_by_pace',
                    'average_training_hours_undertaken_hrs' => 'average_training_hours_undertaken_hrs',
                    'total_no_of_training_programs' => 'total_no_of_training_programs',
                    'near_miss' => 'near_miss',
                    'dangerous_occurrences' => 'dangerous_occurrences',
                    'first_aid_cases' => 'first_aid_cases',
                    'medical_treatment_cases_mtc' => 'medical_treatment_cases_mtc',
                    'restricted_work_cases_rwc' => 'restricted_work_cases_rwc',
                    'lost_work_days_injuries' => 'lost_work_days_injuries',
                    'lost_work_days_occupational_illness' => 'lost_work_days_occupational_illness',
                    'lost_work_days_cases_lwc' => 'lost_work_days_cases_lwc',
                    'fatality' => 'fatality',
                    'permanent_total_disability' => 'permanent_total_disability',
                    'permanent_partial_disability' => 'permanent_partial_disability',
                    'total_reportable_cases_trc' => 'total_reportable_cases_trc',
                    'lost_time_injury_lti' => 'lost_time_injury_lti',
                    'no_of_lost_man_days' => 'no_of_lost_man_days',
                    'lti_frequency_rate_ltifr' => 'lti_frequency_rate_ltifr',
                    'lti_severity_rate_ltisr' => 'lti_severity_rate_ltisr',
                    'total_reportable_cases_frequency_trcfr' => 'total_reportable_cases_frequency_trcfr',
                    'fire_other_incident' => 'fire_other_incident',
                    'journey_travel_incidents' => 'journey_travel_incidents',
                    'no_of_contractor_covid_19_cases_confirmed' => 'no_of_contractor_covid_19_cases_confirmed',
                    'no_of_pace_covid_19_cases_confirmed' => 'no_of_pace_covid_19_cases_confirmed',
                    'abrasion' => 'abrasion',
                    'bruising' => 'bruising',
                    'burn_hot_surface' => 'burn_hot_surface',
                    'fracture' => 'fracture',
                    'dislocation' => 'dislocation',
                    'laceration' => 'laceration',
                    'puncture' => 'puncture',
                    'scald_hot_liquid' => 'scald_hot_liquid',
                    'strain_sprain_tear_muscular' => 'strain_sprain_tear_muscular',
                    'other_provide_details_effects' => 'other_provide_details_effects',
                    'head_neck' => 'head_neck',
                    'ears_nose_throat' => 'ears_nose_throat',
                    'eye' => 'eye',
                    'trunk' => 'trunk',
                    'back' => 'back',
                    'arm_wrist' => 'arm_wrist',
                    'hand' => 'hand',
                ],
                'centered' => [
                    'date',
                ],
                'small_font' => [
                ],
                'font_size' => 7,
                'small_font_size' => 7,
                'comments_attribute' => null,
                'marks' => [
                ],
                'images' => [
                ],
                'rows' => [
                ],
                'month_columns' => [
                    'attribute' => 'month',
                    'fields' => [
                        'total_no_of_employees',
                        'manhours_worked_total',
                        'manhours_worked_without_lti',
                        'no_of_employees_inducted',
                        'no_of_specialised_training_sessions_by_contractor',
                        'no_of_training_sessions_by_pace',
                        'average_training_hours_undertaken_hrs',
                        'total_no_of_training_programs',
                        'near_miss',
                        'dangerous_occurrences',
                        'first_aid_cases',
                        'medical_treatment_cases_mtc',
                        'restricted_work_cases_rwc',
                        'lost_work_days_injuries',
                        'lost_work_days_occupational_illness',
                        'lost_work_days_cases_lwc',
                        'fatality',
                        'permanent_total_disability',
                        'permanent_partial_disability',
                        'total_reportable_cases_trc',
                        'lost_time_injury_lti',
                        'no_of_lost_man_days',
                        'lti_frequency_rate_ltifr',
                        'lti_severity_rate_ltisr',
                        'total_reportable_cases_frequency_trcfr',
                        'fire_other_incident',
                        'journey_travel_incidents',
                        'no_of_contractor_covid_19_cases_confirmed',
                        'no_of_pace_covid_19_cases_confirmed',
                        'abrasion',
                        'bruising',
                        'burn_hot_surface',
                        'fracture',
                        'dislocation',
                        'laceration',
                        'puncture',
                        'scald_hot_liquid',
                        'strain_sprain_tear_muscular',
                        'other_provide_details_effects',
                        'head_neck',
                        'ears_nose_throat',
                        'eye',
                        'trunk',
                        'back',
                        'arm_wrist',
                        'hand',
                    ],
                    'columns' => [
                        'jan' => [
                            'x' => 231.8,
                            'w' => 23.6,
                        ],
                        'feb' => [
                            'x' => 23.599999999999994,
                            'w' => 23.6,
                        ],
                        'mar' => [
                            'x' => 47.19999999999999,
                            'w' => 26.9,
                        ],
                        'apr' => [
                            'x' => 74.09999999999997,
                            'w' => 26.8,
                        ],
                        'may' => [
                            'x' => 100.89999999999998,
                            'w' => 23.6,
                        ],
                        'jun' => [
                            'x' => 124.5,
                            'w' => 26.8,
                        ],
                        'jul' => [
                            'x' => 151.3,
                            'w' => 27.5,
                        ],
                        'aug' => [
                            'x' => 178.8,
                            'w' => 32.5,
                        ],
                        'sep' => [
                            'x' => 211.3,
                            'w' => 29.4,
                        ],
                        'oct' => [
                            'x' => 240.7,
                            'w' => 26.8,
                        ],
                        'nov' => [
                            'x' => 267.5,
                            'w' => 27.5,
                        ],
                        'dec' => [
                            'x' => 294.99999999999994,
                            'w' => 30.7,
                        ],
                    ],
                ],
            ],

            [
                'template' => public_path('templates/HSE-baked.pdf'),
                'template_page' => 2,
                'fields' => [
                    'leg_ankle' => [
                        'x' => 231.8,
                        'y' => 149.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'foot' => [
                        'x' => 231.8,
                        'y' => 161.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'other_provide_details_part_of_body_hurt' => [
                        'x' => 231.8,
                        'y' => 172.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'minor_environmental_incidents' => [
                        'x' => 231.8,
                        'y' => 195.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'moderate_environmental_incidents' => [
                        'x' => 231.8,
                        'y' => 206.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'major_environmental_incidents' => [
                        'x' => 231.8,
                        'y' => 218.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'spill_release_discharge_to_land' => [
                        'x' => 231.8,
                        'y' => 240.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'spill_release_discharge_to_water_including_groundwater' => [
                        'x' => 231.8,
                        'y' => 252.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'release_discharge_to_atmosphere' => [
                        'x' => 231.8,
                        'y' => 263.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'environmental_noise_vibration' => [
                        'x' => 231.8,
                        'y' => 275.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'unauthorized_accidental_vegetation_removal_or_harm' => [
                        'x' => 231.8,
                        'y' => 286.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'harm_to_animal_species' => [
                        'x' => 231.8,
                        'y' => 297.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'unauthorized_accidental_damage_to_heritage_site_item' => [
                        'x' => 231.8,
                        'y' => 309.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'other_provide_details_consequences' => [
                        'x' => 231.8,
                        'y' => 320.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'general_waste_ton' => [
                        'x' => 231.8,
                        'y' => 343.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'paper_ton' => [
                        'x' => 231.8,
                        'y' => 354.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'plastic_ton' => [
                        'x' => 231.8,
                        'y' => 366.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'cardboard_ton' => [
                        'x' => 231.8,
                        'y' => 377.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'wood_ton' => [
                        'x' => 231.8,
                        'y' => 389.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'metal_scrap_ton' => [
                        'x' => 231.8,
                        'y' => 400.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'hazardous_waste_liquid_gal' => [
                        'x' => 231.8,
                        'y' => 411.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'hazardous_waste_solid_ton' => [
                        'x' => 231.8,
                        'y' => 423.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'recycled_reused_materials_ton' => [
                        'x' => 231.8,
                        'y' => 434.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'electricity_kw' => [
                        'x' => 231.8,
                        'y' => 457.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'water_gal' => [
                        'x' => 231.8,
                        'y' => 468.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'fuel_gal' => [
                        'x' => 231.8,
                        'y' => 480.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'total_no_of_open_svn_s' => [
                        'x' => 231.8,
                        'y' => 503.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_svn_s_issued_by_pace' => [
                        'x' => 231.8,
                        'y' => 514.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_svn_s_closed_by_contractor' => [
                        'x' => 231.8,
                        'y' => 525.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'total_no_of_open_hse_jsi_s' => [
                        'x' => 231.8,
                        'y' => 537.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'total_no_of_rejected_svn_s' => [
                        'x' => 231.8,
                        'y' => 548.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_stop_work_notice_issued_by_pace_or_client' => [
                        'x' => 231.8,
                        'y' => 560.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_ncr_s_issued_to_pace' => [
                        'x' => 231.8,
                        'y' => 571.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_ncr_s_closed_by_pace' => [
                        'x' => 231.8,
                        'y' => 582.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_safety_leadership_tours_conducted_by_pace_pd_re' => [
                        'x' => 231.8,
                        'y' => 594.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'main_contractor_hse_score_average_of_the_two_audits' => [
                        'x' => 231.8,
                        'y' => 605.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_internal_audits_conducted_by_pace_corporate' => [
                        'x' => 231.8,
                        'y' => 617.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'sector_regulatory_authority_external_parties_inspection' => [
                        'x' => 231.8,
                        'y' => 628.4,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'emergency_evacuation_drill' => [
                        'x' => 231.8,
                        'y' => 639.8,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'kd_value_of_contractor_recommended_svn_penalties_to_client' => [
                        'x' => 231.8,
                        'y' => 651.2,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'kd_value_of_svn_penalties_agreed_by_client' => [
                        'x' => 231.8,
                        'y' => 662.6,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                    'no_of_safety_award_winners' => [
                        'x' => 231.8,
                        'y' => 674.0,
                        'w' => 23.6,
                        'h' => 11.4,
                    ],
                ],
                'field_groups' => [
                    'fields',
                ],
                'value_map' => [
                    'year_label' => 'year',
                    'leg_ankle' => 'leg_ankle',
                    'foot' => 'foot',
                    'other_provide_details_part_of_body_hurt' => 'other_provide_details_part_of_body_hurt',
                    'minor_environmental_incidents' => 'minor_environmental_incidents',
                    'moderate_environmental_incidents' => 'moderate_environmental_incidents',
                    'major_environmental_incidents' => 'major_environmental_incidents',
                    'spill_release_discharge_to_land' => 'spill_release_discharge_to_land',
                    'spill_release_discharge_to_water_including_groundwater' => 'spill_release_discharge_to_water_including_groundwater',
                    'release_discharge_to_atmosphere' => 'release_discharge_to_atmosphere',
                    'environmental_noise_vibration' => 'environmental_noise_vibration',
                    'unauthorized_accidental_vegetation_removal_or_harm' => 'unauthorized_accidental_vegetation_removal_or_harm',
                    'harm_to_animal_species' => 'harm_to_animal_species',
                    'unauthorized_accidental_damage_to_heritage_site_item' => 'unauthorized_accidental_damage_to_heritage_site_item',
                    'other_provide_details_consequences' => 'other_provide_details_consequences',
                    'general_waste_ton' => 'general_waste_ton',
                    'paper_ton' => 'paper_ton',
                    'plastic_ton' => 'plastic_ton',
                    'cardboard_ton' => 'cardboard_ton',
                    'wood_ton' => 'wood_ton',
                    'metal_scrap_ton' => 'metal_scrap_ton',
                    'hazardous_waste_liquid_gal' => 'hazardous_waste_liquid_gal',
                    'hazardous_waste_solid_ton' => 'hazardous_waste_solid_ton',
                    'recycled_reused_materials_ton' => 'recycled_reused_materials_ton',
                    'electricity_kw' => 'electricity_kw',
                    'water_gal' => 'water_gal',
                    'fuel_gal' => 'fuel_gal',
                    'total_no_of_open_svn_s' => 'total_no_of_open_svn_s',
                    'no_of_svn_s_issued_by_pace' => 'no_of_svn_s_issued_by_pace',
                    'no_of_svn_s_closed_by_contractor' => 'no_of_svn_s_closed_by_contractor',
                    'total_no_of_open_hse_jsi_s' => 'total_no_of_open_hse_jsi_s',
                    'total_no_of_rejected_svn_s' => 'total_no_of_rejected_svn_s',
                    'no_of_stop_work_notice_issued_by_pace_or_client' => 'no_of_stop_work_notice_issued_by_pace_or_client',
                    'no_of_ncr_s_issued_to_pace' => 'no_of_ncr_s_issued_to_pace',
                    'no_of_ncr_s_closed_by_pace' => 'no_of_ncr_s_closed_by_pace',
                    'no_of_safety_leadership_tours_conducted_by_pace_pd_re' => 'no_of_safety_leadership_tours_conducted_by_pace_pd_re',
                    'main_contractor_hse_score_average_of_the_two_audits' => 'main_contractor_hse_score_average_of_the_two_audits',
                    'no_of_internal_audits_conducted_by_pace_corporate' => 'no_of_internal_audits_conducted_by_pace_corporate',
                    'sector_regulatory_authority_external_parties_inspection' => 'sector_regulatory_authority_external_parties_inspection',
                    'emergency_evacuation_drill' => 'emergency_evacuation_drill',
                    'kd_value_of_contractor_recommended_svn_penalties_to_client' => 'kd_value_of_contractor_recommended_svn_penalties_to_client',
                    'kd_value_of_svn_penalties_agreed_by_client' => 'kd_value_of_svn_penalties_agreed_by_client',
                    'no_of_safety_award_winners' => 'no_of_safety_award_winners',
                ],
                'centered' => [
                    'date',
                ],
                'small_font' => [
                ],
                'font_size' => 7,
                'small_font_size' => 7,
                'comments_attribute' => null,
                'marks' => [
                ],
                'images' => [
                ],
                'rows' => [
                ],
                'month_columns' => [
                    'attribute' => 'month',
                    'fields' => [
                        'leg_ankle',
                        'foot',
                        'other_provide_details_part_of_body_hurt',
                        'minor_environmental_incidents',
                        'moderate_environmental_incidents',
                        'major_environmental_incidents',
                        'spill_release_discharge_to_land',
                        'spill_release_discharge_to_water_including_groundwater',
                        'release_discharge_to_atmosphere',
                        'environmental_noise_vibration',
                        'unauthorized_accidental_vegetation_removal_or_harm',
                        'harm_to_animal_species',
                        'unauthorized_accidental_damage_to_heritage_site_item',
                        'other_provide_details_consequences',
                        'general_waste_ton',
                        'paper_ton',
                        'plastic_ton',
                        'cardboard_ton',
                        'wood_ton',
                        'metal_scrap_ton',
                        'hazardous_waste_liquid_gal',
                        'hazardous_waste_solid_ton',
                        'recycled_reused_materials_ton',
                        'electricity_kw',
                        'water_gal',
                        'fuel_gal',
                        'total_no_of_open_svn_s',
                        'no_of_svn_s_issued_by_pace',
                        'no_of_svn_s_closed_by_contractor',
                        'total_no_of_open_hse_jsi_s',
                        'total_no_of_rejected_svn_s',
                        'no_of_stop_work_notice_issued_by_pace_or_client',
                        'no_of_ncr_s_issued_to_pace',
                        'no_of_ncr_s_closed_by_pace',
                        'no_of_safety_leadership_tours_conducted_by_pace_pd_re',
                        'main_contractor_hse_score_average_of_the_two_audits',
                        'no_of_internal_audits_conducted_by_pace_corporate',
                        'sector_regulatory_authority_external_parties_inspection',
                        'emergency_evacuation_drill',
                        'kd_value_of_contractor_recommended_svn_penalties_to_client',
                        'kd_value_of_svn_penalties_agreed_by_client',
                        'no_of_safety_award_winners',
                    ],
                    'columns' => [
                        'jan' => [
                            'x' => 231.8,
                            'w' => 23.6,
                        ],
                        'feb' => [
                            'x' => 23.599999999999994,
                            'w' => 23.6,
                        ],
                        'mar' => [
                            'x' => 47.19999999999999,
                            'w' => 26.9,
                        ],
                        'apr' => [
                            'x' => 74.09999999999997,
                            'w' => 26.8,
                        ],
                        'may' => [
                            'x' => 100.89999999999998,
                            'w' => 23.6,
                        ],
                        'jun' => [
                            'x' => 124.5,
                            'w' => 26.8,
                        ],
                        'jul' => [
                            'x' => 151.3,
                            'w' => 27.5,
                        ],
                        'aug' => [
                            'x' => 178.8,
                            'w' => 32.5,
                        ],
                        'sep' => [
                            'x' => 211.3,
                            'w' => 29.4,
                        ],
                        'oct' => [
                            'x' => 240.7,
                            'w' => 26.8,
                        ],
                        'nov' => [
                            'x' => 267.5,
                            'w' => 27.5,
                        ],
                        'dec' => [
                            'x' => 294.99999999999994,
                            'w' => 30.7,
                        ],
                    ],
                ],
            ],
        ],
    ],
];
