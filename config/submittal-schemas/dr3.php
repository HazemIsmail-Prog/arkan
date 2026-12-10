<?php

// Canonical schema for dr3 (Contractor's Daily Report - Sub Contractor) submittals.
return [
    'meta' => [
        'type' => 'dr3',
        'label' => 'DR3',
        'prefix' => 'DR3',
        'number_field' => 'dr3_number',
        'has_items' => true,
        'approval_field' => null,
        'action_field' => null,
        'action_fields' => [],
        'revisionable' => false,
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'dr3_number' => [
            'label' => [
                'en' => 'DR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'dr3_number',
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
                'en' => 'Contract No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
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
        'sub_contractor' => [
            'label' => [
                'en' => 'Sub Contractor',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'sub_contractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'sub_contractor',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'shift' => [
            'label' => [
                'en' => 'Shift',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'shift',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'shift',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
    ],
    'items' => [
        'context' => 'mixed',
        'input_type' => 'repeater',
        'required' => false,
        'max' => 62,
        'group_field' => 'group',
        'groups' => [
            'staff' => [
                'label' => [
                    'en' => "Sub Contractor's Staff",
                ],
                'max' => 31,
                'fields' => [
                    'profession',
                    'no',
                ],
            ],
            'labour' => [
                'label' => [
                    'en' => "Sub Contractor's Labour",
                ],
                'max' => 31,
                'fields' => [
                    'profession',
                    'no',
                    'description',
                    'description_no',
                ],
            ],
        ],
        'totals' => [
            'staff_total' => [
                'group' => 'staff',
                'fields' => [
                    'no',
                ],
            ],
            'labour_total' => [
                'group' => 'labour',
                'fields' => [
                    'no',
                    'description_no',
                ],
            ],
            'total_available_manpower' => [
                'fields' => [
                    'no',
                    'description_no',
                ],
            ],
        ],
        'fields' => [
            'group' => [
                'label' => [
                    'en' => 'Group',
                ],
                'context' => 'system',
                'input_type' => 'text',
                'required' => true,
                'default' => 'staff',
                'request_key' => 'group',
                'validation' => [
                    'string',
                    'in:staff,labour',
                ],
            ],
            'profession' => [
                'label' => [
                    'en' => 'Profession/Trade',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'profession',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'no' => [
                'label' => [
                    'en' => 'No.',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'no',
                'validation' => [
                    'integer',
                    'min:0',
                ],
            ],
            'description' => [
                'label' => [
                    'en' => 'Description',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'description',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'description_no' => [
                'label' => [
                    'en' => 'Description No.',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'description_no',
                'validation' => [
                    'integer',
                    'min:0',
                ],
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/DR3-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 106.5,
                'y' => 124.0,
                'w' => 250.1,
                'h' => 15.2,
            ],
            'shift' => [
                'x' => 422.9,
                'y' => 124.0,
                'w' => 95.3,
                'h' => 15.2,
            ],
            'engineer' => [
                'x' => 106.5,
                'y' => 139.2,
                'w' => 250.1,
                'h' => 15.2,
            ],
            'contract_no' => [
                'x' => 422.9,
                'y' => 139.2,
                'w' => 95.3,
                'h' => 15.2,
            ],
            'contractor' => [
                'x' => 106.5,
                'y' => 154.4,
                'w' => 250.1,
                'h' => 15.2,
            ],
            'dr3_number' => [
                'x' => 422.9,
                'y' => 154.4,
                'w' => 95.3,
                'h' => 15.2,
            ],
            'sub_contractor' => [
                'x' => 106.5,
                'y' => 169.6,
                'w' => 250.1,
                'h' => 15.2,
            ],
            'date_day' => [
                'x' => 440.6,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_month' => [
                'x' => 461.3,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_year' => [
                'x' => 482.0,
                'y' => 172.5,
                'w' => 18.5,
                'h' => 9.3,
                'fill' => true,
            ],
            'staff_total' => [
                'x' => 141.4,
                'y' => 690.4,
                'w' => 51.9,
                'h' => 15.2,
            ],
            'labour_total' => [
                'x' => 471.5,
                'y' => 690.4,
                'w' => 46.7,
                'h' => 15.2,
            ],
            'total_available_manpower' => [
                'x' => 193.3,
                'y' => 710.4,
                'w' => 324.9,
                'h' => 15.2,
            ],
        ],
        'staff_row_columns' => [
            'profession' => [
                'x' => 36.8,
                'w' => 104.6,
            ],
            'no' => [
                'x' => 141.4,
                'w' => 51.9,
            ],
        ],
        'labour_row_columns' => [
            'profession' => [
                'x' => 198.4,
                'w' => 106.3,
            ],
            'no' => [
                'x' => 304.7,
                'w' => 51.9,
            ],
            'description' => [
                'x' => 356.6,
                'w' => 114.9,
            ],
            'description_no' => [
                'x' => 471.5,
                'w' => 46.7,
            ],
        ],
        'row_h' => 15.2,
        'staff_row_y' => [
            219.9,
            235.1,
            250.3,
            265.5,
            280.6,
            295.8,
            311.0,
            326.2,
            341.3,
            356.5,
            371.7,
            386.9,
            402.1,
            417.2,
            432.4,
            447.6,
            462.8,
            477.9,
            493.1,
            508.3,
            523.5,
            538.7,
            553.8,
            569.0,
            584.2,
            599.4,
            614.5,
            629.7,
            644.9,
            660.1,
            675.3,
        ],
        'labour_row_y' => [
            219.9,
            235.1,
            250.3,
            265.5,
            280.6,
            295.8,
            311.0,
            326.2,
            341.3,
            356.5,
            371.7,
            386.9,
            402.1,
            417.2,
            432.4,
            447.6,
            462.8,
            477.9,
            493.1,
            508.3,
            523.5,
            538.7,
            553.8,
            569.0,
            584.2,
            599.4,
            614.5,
            629.7,
            644.9,
            660.1,
            675.3,
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'engineer',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'dr3_number' => 'dr3_number',
            'sub_contractor' => 'sub_contractor',
            'shift' => 'shift',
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
            'staff_total' => 'staff_total',
            'labour_total' => 'labour_total',
            'total_available_manpower' => 'total_available_manpower',
        ],
        'centered' => [
            'dr3_number',
            'date_day',
            'date_month',
            'date_year',
            'staff_total',
            'labour_total',
            'total_available_manpower',
        ],
        'small_font' => [
            'project_title',
        ],
        'small_font_size' => 8,
        'font_size' => 9,
        'comments_attribute' => null,
        'marks' => [],
        'images' => [],
        'rows' => [
            'relation' => 'items',
            'height' => 'row_h',
            'font_size' => 8,
            'blocks' => [
                'staff' => [
                    'group' => 'staff',
                    'group_field' => 'group',
                    'columns' => 'staff_row_columns',
                    'y' => 'staff_row_y',
                    'max' => 31,
                    'centered' => [
                        'no',
                    ],
                ],
                'labour' => [
                    'group' => 'labour',
                    'group_field' => 'group',
                    'columns' => 'labour_row_columns',
                    'y' => 'labour_row_y',
                    'max' => 31,
                    'centered' => [
                        'no',
                        'description_no',
                    ],
                ],
            ],
        ],
    ],
];
