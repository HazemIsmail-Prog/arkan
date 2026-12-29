<?php

// Canonical schema for tr submittals.
return [
    'meta' => [
        'type' => 'tr',
        'label' => 'TR',
        'prefix' => 'TR',
        'number_field' => 'tr_number',
        'has_items' => true,
        'approval_field' => null,
        'action_field' => 'engineer_approval_comments',
        'action_fields' => [
            0 => 'engineer_approval_comments',
        ],
        'eager_load' => [
            0 => 'creator',
            1 => 'actioner',
        ],
    ],
    'fields' => [
        'tr_number' => [
            'label' => [
                'en' => 'TR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'tr_number',
            'storage' => [
                'kind' => 'column',
                'key' => 'number',
            ],
            'validation' => [
                0 => 'string',
                1 => 'max:50',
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
                0 => 'string',
                1 => 'max:20',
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
                0 => 'string',
                1 => 'max:255',
            ],
        ],
        'consultant' => [
            'label' => [
                'en' => 'Consultant',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'consultant',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'consultant',
            ],
            'validation' => [
                0 => 'string',
                1 => 'max:255',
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
                0 => 'string',
                1 => 'max:255',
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
                0 => 'string',
                1 => 'max:255',
            ],
        ],
        'engineer_approval_comments' => [
            'label' => [
                'en' => 'Engineer\'s Approval Comments',
            ],
            'context' => 'action',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'engineer_approval_comments',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'engineer_approval_comments',
            ],
            'validation' => [
                0 => 'string',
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
    'items' => [
        'context' => 'mixed',
        'input_type' => 'repeater',
        'required' => true,
        'max' => 7,
        'fields' => [
            'qty' => [
                'label' => [
                    'en' => 'Qty',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'qty',
                'validation' => [
                    0 => 'string',
                    1 => 'max:50',
                ],
            ],
            'reference' => [
                'label' => [
                    'en' => 'Reference',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'reference',
                'validation' => [
                    0 => 'string',
                    1 => 'max:255',
                ],
            ],
            'item_seq' => [
                'label' => [
                    'en' => 'Item Seq',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'item_seq',
                'validation' => [
                    0 => 'string',
                    1 => 'max:50',
                ],
            ],
            'description' => [
                'label' => [
                    'en' => 'Description',
                ],
                'context' => 'entry',
                'input_type' => 'textarea',
                'required' => false,
                'default' => '',
                'request_key' => 'description',
                'validation' => [
                    0 => 'string',
                ],
            ],
            'type' => [
                'label' => [
                    'en' => 'Type',
                ],
                'context' => 'entry',
                'input_type' => 'select',
                'required' => false,
                'default' => '',
                'request_key' => 'type',
                'validation' => [],
                'options' => [
                    'SD' => 'Shop Drawings',
                    'TS' => 'Test Report',
                    'CT' => 'Certificates',
                    'MC' => 'Mock-up',
                    'SM' => 'Sample',
                    'RM' => 'Re-Measurement',
                    'OT' => 'Other',
                    'MD' => 'Manufacturer\'s Data',
                    'GT' => 'Guarantee',
                    'VT' => 'Variation',
                    'SC' => 'Structural Calculations',
                    'AB' => 'As Built',
                ],
            ],
            'submitted_for' => [
                'label' => [
                    'en' => 'Submitted For',
                ],
                'context' => 'entry',
                'input_type' => 'select',
                'required' => false,
                'default' => '',
                'request_key' => 'submitted_for',
                'validation' => [],
                'options' => [
                    1 => 'Approval',
                    2 => 'Your Information',
                ],
            ],
            'action' => [
                'label' => [
                    'en' => 'Action',
                ],
                'context' => 'action',
                'input_type' => 'select',
                'required' => false,
                'default' => null,
                'request_key' => 'action',
                'validation' => [],
                'options' => [
                    'A' => 'Approved',
                    'B' => 'Approved as Noted',
                    'BR' => 'Approved as noted, Resubmit',
                    'C' => 'Not Approved',
                    'DR' => 'Information Required',
                    'D' => 'For Information Only',
                ],
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/TR-baked.pdf'),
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
                'x' => 434.0,
                'y' => 150.5,
                'w' => 124.4,
                'h' => 21.4,
            ],
            'contractor' => [
                'x' => 122.2,
                'y' => 173.0,
                'w' => 225.1,
                'h' => 21.6,
            ],
            'tr_number' => [
                'x' => 434.0,
                'y' => 173.0,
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
                'w' => 25.0,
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
                'y' => 540.0,
                'w' => 225.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'subcontractor_date_day' => [
                'x' => 425.0,
                'y' => 540.0,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'subcontractor_date_month' => [
                'x' => 464.3,
                'y' => 540.0,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'subcontractor_date_year' => [
                'x' => 502.8,
                'y' => 540.0,
                'w' => 45.6,
                'h' => 11.6,
            ],
            'engineer_rep_name' => [
                'x' => 190.0,
                'y' => 776.0,
                'w' => 225.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'engineer_rep_date_day' => [
                'x' => 425.0,
                'y' => 777.6,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'engineer_rep_date_month' => [
                'x' => 464.3,
                'y' => 777.6,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'engineer_rep_date_year' => [
                'x' => 502.8,
                'y' => 777.6,
                'w' => 45.6,
                'h' => 11.6,
            ],
        ],
        'row_columns' => [
            'qty' => [
                'x' => 37.0,
                'w' => 29.7,
            ],
            'reference' => [
                'x' => 68.2,
                'w' => 118.3,
            ],
            'item_seq' => [
                'x' => 187.9,
                'w' => 38.3,
            ],
            'description' => [
                'x' => 227.6,
                'w' => 212.4,
            ],
            'type' => [
                'x' => 441.5,
                'w' => 29.7,
            ],
            'submitted_for' => [
                'x' => 472.7,
                'w' => 55.2,
            ],
            'action' => [
                'x' => 529.3,
                'w' => 29.2,
            ],
        ],
        'row_y' => [
            0 => 274.9,
            1 => 291.9,
            2 => 309.0,
            3 => 325.9,
            4 => 342.9,
            5 => 360.0,
            6 => 377.0,
        ],
        'row_h' => 16.0,
        'comments' => [
            0 => 37.9,
            1 => 589.5,
            2 => 520.0,
            3 => 132.5,
        ],
        'options' => [
            'type' => [
                'SD' => 'Shop Drawings',
                'TS' => 'Test Report',
                'CT' => 'Certificates',
                'MC' => 'Mock-up',
                'SM' => 'Sample',
                'RM' => 'Re-Measurement',
                'OT' => 'Other',
                'MD' => 'Manufacturer\'s Data',
                'GT' => 'Guarantee',
                'VT' => 'Variation',
                'SC' => 'Structural Calculations',
                'AB' => 'As Built',
            ],
            'submitted_for' => [
                1 => 'Approval',
                2 => 'Your Information',
            ],
            'action' => [
                'A' => 'Approved',
                'B' => 'Approved as Noted',
                'BR' => 'Approved as noted, Resubmit',
                'C' => 'Not Approved',
                'DR' => 'Information Required',
                'D' => 'For Information Only',
            ],
        ],
        'field_groups' => [
            0 => 'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'consultant',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'tr_number' => 'tr_number',
            'revision' => 'revision',
            'date_day' => [
                0 => 'date',
                1 => 'd',
            ],
            'date_month' => [
                0 => 'date',
                1 => 'm',
            ],
            'date_year' => [
                0 => 'date',
                1 => 'Y',
            ],
            'subcontractor_name' => 'creator.name',
            'subcontractor_date_day' => [
                0 => 'date',
                1 => 'd',
            ],
            'subcontractor_date_month' => [
                0 => 'date',
                1 => 'm',
            ],
            'subcontractor_date_year' => [
                0 => 'date',
                1 => 'Y',
            ],
            'engineer_rep_name' => 'actioner.name',
            'engineer_rep_date_day' => [
                0 => 'actioned_at',
                1 => 'd',
            ],
            'engineer_rep_date_month' => [
                0 => 'actioned_at',
                1 => 'm',
            ],
            'engineer_rep_date_year' => [
                0 => 'actioned_at',
                1 => 'Y',
            ],
        ],
        'centered' => [
            0 => 'tr_number',
            1 => 'date_day',
            2 => 'date_month',
            3 => 'date_year',
            4 => 'subcontractor_date_day',
            5 => 'subcontractor_date_month',
            6 => 'subcontractor_date_year',
            7 => 'engineer_rep_date_day',
            8 => 'engineer_rep_date_month',
            9 => 'engineer_rep_date_year',
        ],
        'small_font' => [],
        'comments_attribute' => 'engineer_approval_comments',
        'marks' => [],
        'images' => [
            0 => [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 532.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
            1 => [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 770.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
        ],
        'rows' => [
            'relation' => 'items',
            'columns' => 'row_columns',
            'y' => 'row_y',
            'height' => 'row_h',
            'max' => 7,
            'options' => 'options',
            'centered' => [
                0 => 'qty',
                1 => 'item_seq',
            ],
            'font_size' => 8,
        ],
    ],
];
