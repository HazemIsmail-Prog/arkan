<?php

// Canonical schema for rfsa submittals.
return [
    'meta' => [
        'type' => 'rfsa',
        'label' => 'RFSA',
        'prefix' => 'RFSA',
        'number_field' => 'rfsa_number',
        'has_items' => false,
        'approval_field' => 'approval',
        'action_field' => 'approval',
        'action_fields' => [
            'approval',
            'engineer_response',
        ],
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'rfsa_number' => [
            'label' => [
                'en' => 'RFSA Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'rfsa_number',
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
        'subcontractor' => [
            'label' => [
                'en' => 'Subcontractor',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'subcontractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'subcontractor',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'specification_ref' => [
            'label' => [
                'en' => 'Specification Ref',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'specification_ref',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'specification_ref',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'job_description' => [
            'label' => [
                'en' => 'Job Description',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'job_description',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'job_description',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'address' => [
            'label' => [
                'en' => 'Address',
            ],
            'context' => 'entry',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'address',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'address',
            ],
            'validation' => [
                'string',
            ],
        ],
        'other_attachments' => [
            'label' => [
                'en' => 'Other Attachments',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'other_attachments',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'other_attachments',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'engineer_response' => [
            'label' => [
                'en' => 'Engineer\'s Response',
            ],
            'context' => 'action',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'engineer_response',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'engineer_response',
            ],
            'validation' => [
                'string',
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
                'approved_as_noted_resubmit' => 'Approved as Noted, Resubmit',
                'information_required' => 'Information Required',
                'for_information' => 'For Information',
                'not_approved' => 'Not Approved',
            ],
            'pdf' => [
                'boxes' => [
                    'boxes' => [
                        'approved' => [
                            'x' => 44.6,
                            'y' => 484.3,
                            'w' => 11.1,
                            'h' => 10.9,
                        ],
                        'approved_as_noted' => [
                            'x' => 215.9,
                            'y' => 484.3,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                        'approved_as_noted_resubmit' => [
                            'x' => 391.2,
                            'y' => 484.3,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                        'information_required' => [
                            'x' => 44.6,
                            'y' => 506.9,
                            'w' => 11.1,
                            'h' => 10.9,
                        ],
                        'for_information' => [
                            'x' => 215.9,
                            'y' => 506.9,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                        'not_approved' => [
                            'x' => 391.2,
                            'y' => 506.9,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                    ],
                    'multiple' => false,
                ],
                'comments' => [
                    38.8,
                    538.5,
                    519.1,
                    183.5,
                ],
            ],
        ],
        'attachment_types' => [
            'label' => [
                'en' => 'Attachment Types',
            ],
            'context' => 'entry',
            'input_type' => 'multiselect',
            'required' => false,
            'default' => [],
            'request_key' => 'attachment_types',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'attachment_types',
            ],
            'validation' => [],
            'options' => [
                'commercial_register' => 'Commercial Register',
                'base_contract' => 'Base Contract',
                'experience' => 'Experience',
                'financial_status' => 'Financial Status',
                'current_work' => 'Current Work',
                'others' => 'Others',
            ],
            'pdf' => [
                'boxes' => [
                    'boxes' => [
                        'commercial_register' => [
                            'x' => 44.6,
                            'y' => 359.6,
                            'w' => 11.1,
                            'h' => 10.9,
                        ],
                        'base_contract' => [
                            'x' => 215.9,
                            'y' => 359.6,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                        'experience' => [
                            'x' => 391.2,
                            'y' => 359.6,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                        'financial_status' => [
                            'x' => 44.6,
                            'y' => 382.2,
                            'w' => 11.1,
                            'h' => 10.9,
                        ],
                        'current_work' => [
                            'x' => 215.9,
                            'y' => 382.2,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                        'others' => [
                            'x' => 391.2,
                            'y' => 382.2,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                    ],
                    'multiple' => true,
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
        'template' => public_path('templates/RFSA-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 122.2,
                'y' => 127.8,
                'w' => 436.2,
                'h' => 21.6,
            ],
            'engineer' => [
                'x' => 122.2,
                'y' => 150.5,
                'w' => 225.1,
                'h' => 21.4,
            ],
            'contract_no' => [
                'x' => 434,
                'y' => 150.5,
                'w' => 124.4,
                'h' => 21.4,
            ],
            'contractor' => [
                'x' => 122.2,
                'y' => 173,
                'w' => 225.1,
                'h' => 21.6,
            ],
            'rfsa_number' => [
                'x' => 434,
                'y' => 173,
                'w' => 124.4,
                'h' => 21.6,
            ],
            'revision' => [
                'x' => 122.2,
                'y' => 195.7,
                'w' => 225.1,
                'h' => 21.6,
            ],
            'date_day' => [
                'x' => 441.6,
                'y' => 199.8,
                'w' => 25.7,
                'h' => 11.6,
            ],
            'date_month' => [
                'x' => 476.5,
                'y' => 199.8,
                'w' => 25,
                'h' => 11.6,
            ],
            'date_year' => [
                'x' => 510.5,
                'y' => 199.9,
                'w' => 40.1,
                'h' => 11.6,
            ],
            'subcontractor_name' => [
                'x' => 187.0,
                'y' => 408.0,
                'w' => 200.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'engineer_rep_name' => [
                'x' => 187.0,
                'y' => 732.0,
                'w' => 200.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'subcontractor_date_day' => [
                'x' => 425.0,
                'y' => 407.4,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'engineer_rep_date_day' => [
                'x' => 425.0,
                'y' => 730.5,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'subcontractor_date_month' => [
                'x' => 464.3,
                'y' => 407.4,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'engineer_rep_date_month' => [
                'x' => 464.3,
                'y' => 730.5,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'subcontractor_date_year' => [
                'x' => 502.8,
                'y' => 407.4,
                'w' => 45.6,
                'h' => 11.6,
            ],
            'engineer_rep_date_year' => [
                'x' => 502.8,
                'y' => 730.5,
                'w' => 45.6,
                'h' => 11.6,
            ],
        ],
        'detail_fields' => [
            'subcontractor' => [
                'x' => 150.4,
                'y' => 258.1,
                'w' => 141.2,
                'h' => 16.1,
            ],
            'specification_ref' => [
                'x' => 406.4,
                'y' => 258.1,
                'w' => 152.1,
                'h' => 16.1,
            ],
            'job_description' => [
                'x' => 150.4,
                'y' => 275.1,
                'w' => 408.1,
                'h' => 16,
            ],
            'address' => [
                'x' => 151,
                'y' => 292.7,
                'w' => 406.9,
                'h' => 38.1,
            ],
            'other_attachments' => [
                'x' => 438.1,
                'y' => 380.2,
                'w' => 109.7,
                'h' => 11.7,
            ],
        ],
        'attachment_boxes' => [
            'commercial_register' => [
                'x' => 44.6,
                'y' => 359.6,
                'w' => 11.1,
                'h' => 10.9,
            ],
            'base_contract' => [
                'x' => 215.9,
                'y' => 359.6,
                'w' => 10.9,
                'h' => 10.9,
            ],
            'experience' => [
                'x' => 391.2,
                'y' => 359.6,
                'w' => 10.9,
                'h' => 10.9,
            ],
            'financial_status' => [
                'x' => 44.6,
                'y' => 382.2,
                'w' => 11.1,
                'h' => 10.9,
            ],
            'current_work' => [
                'x' => 215.9,
                'y' => 382.2,
                'w' => 10.9,
                'h' => 10.9,
            ],
            'others' => [
                'x' => 391.2,
                'y' => 382.2,
                'w' => 10.9,
                'h' => 10.9,
            ],
        ],
        'approval_boxes' => [
            'approved' => [
                'x' => 44.6,
                'y' => 484.3,
                'w' => 11.1,
                'h' => 10.9,
            ],
            'approved_as_noted' => [
                'x' => 215.9,
                'y' => 484.3,
                'w' => 10.9,
                'h' => 10.9,
            ],
            'approved_as_noted_resubmit' => [
                'x' => 391.2,
                'y' => 484.3,
                'w' => 10.9,
                'h' => 10.9,
            ],
            'information_required' => [
                'x' => 44.6,
                'y' => 506.9,
                'w' => 11.1,
                'h' => 10.9,
            ],
            'for_information' => [
                'x' => 215.9,
                'y' => 506.9,
                'w' => 10.9,
                'h' => 10.9,
            ],
            'not_approved' => [
                'x' => 391.2,
                'y' => 506.9,
                'w' => 10.9,
                'h' => 10.9,
            ],
        ],
        'comments' => [
            38.8,
            538.5,
            519.1,
            183.5,
        ],
        'field_groups' => [
            'fields',
            'detail_fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'engineer',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'rfsa_number' => 'rfsa_number',
            'revision' => 'revision',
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
            'subcontractor' => 'subcontractor',
            'specification_ref' => 'specification_ref',
            'job_description' => 'job_description',
            'address' => 'address',
            'other_attachments' => 'other_attachments',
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
            'rfsa_number',
            'revision',
            'date_day',
            'date_month',
            'date_year',
            'subcontractor_date_day',
            'subcontractor_date_month',
            'subcontractor_date_year',
            'engineer_rep_date_day',
            'engineer_rep_date_month',
            'engineer_rep_date_year',
        ],
        'small_font' => [
            'address',
        ],
        'comments_attribute' => 'engineer_response',
        'marks' => [
            [
                'boxes' => 'attachment_boxes',
                'attribute' => 'attachment_types',
                'multiple' => true,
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
                'y' => 401.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 723.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
        ],
    ],
];
