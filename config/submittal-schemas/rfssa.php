<?php

// Canonical schema for rfssa submittals.
return [
    'meta' => [
        'type' => 'rfssa',
        'label' => 'RFSSA',
        'prefix' => 'RFSSA',
        'number_field' => 'rfssa_number',
        'has_items' => false,
        'approval_field' => 'approval',
        'action_field' => 'approval',
        'action_fields' => [
            'approval',
            'engineer_comments',
        ],
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'rfssa_number' => [
            'label' => [
                'en' => 'RFSSA Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'rfssa_number',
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
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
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
            'validation' => [],
        ],
        'project_title' => [
            'label' => [
                'en' => 'Project Title',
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
        'engineer' => [
            'label' => [
                'en' => 'Engineer',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'engineer',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'engineer',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'contract_no' => [
            'label' => [
                'en' => 'Contract No',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '2401260',
            'request_key' => 'contract_no',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contract_no',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'contractor' => [
            'label' => [
                'en' => 'Contractor',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'contractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contractor',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'name' => [
            'label' => [
                'en' => 'Name',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'name',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'name',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'profession' => [
            'label' => [
                'en' => 'Profession',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'profession',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'profession',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'position_in_document' => [
            'label' => [
                'en' => 'Position In Document',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'position_in_document',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'position_in_document',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'years_of_experience' => [
            'label' => [
                'en' => 'Years Of Experience',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'years_of_experience',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'years_of_experience',
            ],
            'validation' => [
                'string',
                'max:50',
            ],
        ],
        'requested_commencement_date' => [
            'label' => [
                'en' => 'Requested Commencement Date',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => false,
            'default' => null,
            'request_key' => 'requested_commencement_date',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'requested_commencement_date',
            ],
            'validation' => [],
        ],
        'contractor_comments' => [
            'label' => [
                'en' => 'Contractor Comments',
            ],
            'context' => 'entry',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'contractor_comments',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contractor_comments',
            ],
            'validation' => [
                'string',
            ],
        ],
        'engineer_comments' => [
            'label' => [
                'en' => 'Engineer\'s Comments',
            ],
            'context' => 'action',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'engineer_comments',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'engineer_comments',
            ],
            'validation' => [
                'string',
            ],
        ],
        'membership_status' => [
            'label' => [
                'en' => 'Membership Status',
            ],
            'context' => 'entry',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'membership_status',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'membership_status',
            ],
            'validation' => [],
            'options' => [
                'valid' => 'Valid',
                'not_valid' => 'Not Valid',
            ],
            'pdf' => [
                'boxes' => [
                    'boxes' => [
                        'valid' => [
                            'x' => 44.6,
                            'y' => 297.1,
                            'w' => 11.1,
                            'h' => 11,
                        ],
                        'not_valid' => [
                            'x' => 220.6,
                            'y' => 297.1,
                            'w' => 10.9,
                            'h' => 11,
                        ],
                    ],
                    'multiple' => false,
                ],
            ],
        ],
        'approval' => [
            'label' => [
                'en' => 'Approval',
            ],
            'context' => 'action',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'approval',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'approval',
            ],
            'validation' => [],
            'options' => [
                'approved' => 'Approved',
                'approved_as_noted' => 'Approved, as Noted',
                'not_approved' => 'Not Approved',
                'incomplete_data_resubmit' => 'Incomplete Data, Resubmit',
            ],
            'pdf' => [
                'boxes' => [
                    'boxes' => [
                        'approved' => [
                            'x' => 44.6,
                            'y' => 540.9,
                            'w' => 11.1,
                            'h' => 10.9,
                        ],
                        'approved_as_noted' => [
                            'x' => 148.8,
                            'y' => 540.9,
                            'w' => 11,
                            'h' => 10.9,
                        ],
                        'not_approved' => [
                            'x' => 289.3,
                            'y' => 541.5,
                            'w' => 10.5,
                            'h' => 9.6,
                        ],
                        'incomplete_data_resubmit' => [
                            'x' => 418.3,
                            'y' => 540.9,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                    ],
                    'multiple' => false,
                ],
                'comments' => [
                    39.7,
                    572.4,
                    518.2,
                    160.9,
                ],
            ],
        ],
        'creator.name' => [
            'label' => [
                'en' => 'Sub-Contractor Name',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'creator.name',
            'storage' => [
                'kind' => 'none',
            ],
            'validation' => [],
        ],
        'actioner.name' => [
            'label' => [
                'en' => 'Engineer\'s Representative Name',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'actioner.name',
            'storage' => [
                'kind' => 'none',
            ],
            'validation' => [],
        ],
        'actioned_at' => [
            'label' => [
                'en' => 'Engineer Rep Date Day',
            ],
            'context' => 'system',
            'input_type' => null,
            'required' => false,
            'default' => null,
            'request_key' => 'actioned_at',
            'storage' => [
                'kind' => 'none',
            ],
            'validation' => [],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/RFSSA-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 122.2,
                'y' => 127.8,
                'w' => 225.1,
                'h' => 21.6,
            ],
            'contract_no' => [
                'x' => 434,
                'y' => 127.8,
                'w' => 124.4,
                'h' => 21.6,
            ],
            'engineer' => [
                'x' => 122.2,
                'y' => 150.5,
                'w' => 225.1,
                'h' => 21.5,
            ],
            'rfssa_number' => [
                'x' => 434,
                'y' => 150.5,
                'w' => 124.4,
                'h' => 21.5,
            ],
            'contractor' => [
                'x' => 122.2,
                'y' => 173.1,
                'w' => 225.1,
                'h' => 21.6,
            ],
            'date_day' => [
                'x' => 441.6,
                'y' => 172.5,
                'w' => 25.7,
                'h' => 16.5,
            ],
            'date_month' => [
                'x' => 476.5,
                'y' => 172.5,
                'w' => 25,
                'h' => 16.5,
            ],
            'date_year' => [
                'x' => 510.5,
                'y' => 172.7,
                'w' => 40.1,
                'h' => 16.4,
            ],
            'subcontractor_name' => [
                'x' => 187.0,
                'y' => 465.5,
                'w' => 200.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'engineer_rep_name' => [
                'x' => 187.0,
                'y' => 743.0,
                'w' => 200.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'subcontractor_date_day' => [
                'x' => 425.0,
                'y' => 464.7,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'engineer_rep_date_day' => [
                'x' => 425.0,
                'y' => 741.9,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'subcontractor_date_month' => [
                'x' => 464.3,
                'y' => 464.7,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'engineer_rep_date_month' => [
                'x' => 464.3,
                'y' => 741.9,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'subcontractor_date_year' => [
                'x' => 502.8,
                'y' => 464.7,
                'w' => 45.6,
                'h' => 11.6,
            ],
            'engineer_rep_date_year' => [
                'x' => 502.8,
                'y' => 741.9,
                'w' => 45.6,
                'h' => 11.6,
            ],
        ],
        'detail_fields' => [
            'name' => [
                'x' => 150.4,
                'y' => 218.4,
                'w' => 408.1,
                'h' => 16.1,
            ],
            'profession' => [
                'x' => 150.4,
                'y' => 235.4,
                'w' => 408.1,
                'h' => 16.1,
            ],
            'position_in_document' => [
                'x' => 150.4,
                'y' => 252.5,
                'w' => 141.2,
                'h' => 15.9,
            ],
            'years_of_experience' => [
                'x' => 406.4,
                'y' => 252.5,
                'w' => 152.1,
                'h' => 15.9,
            ],
            'commencement_date_day' => [
                'x' => 156.2,
                'y' => 326.4,
                'w' => 30.4,
                'h' => 16.4,
            ],
            'commencement_date_month' => [
                'x' => 197.4,
                'y' => 326.4,
                'w' => 29.9,
                'h' => 16.4,
            ],
            'commencement_date_year' => [
                'x' => 238,
                'y' => 326.1,
                'w' => 47.7,
                'h' => 16.5,
            ],
            'contractor_comments' => [
                'x' => 38.9,
                'y' => 362.4,
                'w' => 519,
                'h' => 93.7,
            ],
        ],
        'membership_boxes' => [
            'valid' => [
                'x' => 44.6,
                'y' => 297.1,
                'w' => 11.1,
                'h' => 11,
            ],
            'not_valid' => [
                'x' => 220.6,
                'y' => 297.1,
                'w' => 10.9,
                'h' => 11,
            ],
        ],
        'approval_boxes' => [
            'approved' => [
                'x' => 44.6,
                'y' => 540.9,
                'w' => 11.1,
                'h' => 10.9,
            ],
            'approved_as_noted' => [
                'x' => 148.8,
                'y' => 540.9,
                'w' => 11,
                'h' => 10.9,
            ],
            'not_approved' => [
                'x' => 289.3,
                'y' => 541.5,
                'w' => 10.5,
                'h' => 9.6,
            ],
            'incomplete_data_resubmit' => [
                'x' => 418.3,
                'y' => 540.9,
                'w' => 10.9,
                'h' => 10.9,
            ],
        ],
        'comments' => [
            39.7,
            572.4,
            518.2,
            160.9,
        ],
        'field_groups' => [
            'fields',
            'detail_fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'contract_no' => 'contract_no',
            'engineer' => 'engineer',
            'rfssa_number' => 'rfssa_number',
            'contractor' => 'contractor',
            'date_day' => [
                'date',
                'd',
            ],
            'date_month' => [
                'date',
                'm',
            ],
            'date_year' => [
                'date',
                'Y',
            ],
            'name' => 'name',
            'profession' => 'profession',
            'position_in_document' => 'position_in_document',
            'years_of_experience' => 'years_of_experience',
            'commencement_date_day' => [
                'requested_commencement_date',
                'd',
            ],
            'commencement_date_month' => [
                'requested_commencement_date',
                'm',
            ],
            'commencement_date_year' => [
                'requested_commencement_date',
                'Y',
            ],
            'contractor_comments' => 'contractor_comments',
            'subcontractor_name' => 'creator.name',
            'subcontractor_date_day' => [
                'date',
                'd',
            ],
            'subcontractor_date_month' => [
                'date',
                'm',
            ],
            'subcontractor_date_year' => [
                'date',
                'Y',
            ],
            'engineer_rep_name' => 'actioner.name',
            'engineer_rep_date_day' => [
                'actioned_at',
                'd',
            ],
            'engineer_rep_date_month' => [
                'actioned_at',
                'm',
            ],
            'engineer_rep_date_year' => [
                'actioned_at',
                'Y',
            ],
        ],
        'centered' => [
            'rfssa_number',
            'date_day',
            'date_month',
            'date_year',
            'commencement_date_day',
            'commencement_date_month',
            'commencement_date_year',
            'subcontractor_date_day',
            'subcontractor_date_month',
            'subcontractor_date_year',
            'engineer_rep_date_day',
            'engineer_rep_date_month',
            'engineer_rep_date_year',
        ],
        'small_font' => [
            'contractor_comments',
        ],
        'comments_attribute' => 'engineer_comments',
        'marks' => [
            [
                'boxes' => 'membership_boxes',
                'attribute' => 'membership_status',
            ],
            [
                'boxes' => 'approval_boxes',
                'attribute' => 'approval',
            ],
        ],
        'images' => [
            [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 457.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 737.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
        ],
    ],
];
