<?php

// Canonical schema for dr2 (Contractor's Daily Report - Main Contractor Machinery) submittals.
return [
    'meta' => [
        'type' => 'dr2',
        'label' => 'DR2',
        'prefix' => 'DR2',
        'number_field' => 'dr2_number',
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
        'dr2_number' => [
            'label' => [
                'en' => 'DR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'dr2_number',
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
        'max' => 68,
        'group_field' => 'group',
        'groups' => [
            'machinery_left' => [
                'label' => [
                    'en' => "Main Contractor's Equipment & Machinery Used (Left)",
                ],
                'max' => 34,
                'fields' => [
                    'description',
                    'size',
                    'no_on_site',
                    'down_time',
                ],
            ],
            'machinery_right' => [
                'label' => [
                    'en' => "Main Contractor's Equipment & Machinery Used (Right)",
                ],
                'max' => 34,
                'fields' => [
                    'description',
                    'size',
                    'no_on_site',
                    'down_time',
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
                'default' => 'machinery_left',
                'request_key' => 'group',
                'validation' => [
                    'string',
                    'in:machinery_left,machinery_right',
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
            'size' => [
                'label' => [
                    'en' => 'Size',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'size',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'no_on_site' => [
                'label' => [
                    'en' => 'No. on Site',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'no_on_site',
                'validation' => [
                    'integer',
                    'min:0',
                ],
            ],
            'down_time' => [
                'label' => [
                    'en' => 'Down Time',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'down_time',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/DR2-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 106.5,
                'y' => 124.0,
                'w' => 410.0,
                'h' => 15.2,
            ],
            'engineer' => [
                'x' => 106.5,
                'y' => 139.2,
                'w' => 242.5,
                'h' => 15.2,
            ],
            'contract_no' => [
                'x' => 414.4,
                'y' => 139.2,
                'w' => 102.1,
                'h' => 15.2,
            ],
            'contractor' => [
                'x' => 106.5,
                'y' => 154.4,
                'w' => 242.5,
                'h' => 15.2,
            ],
            'dr2_number' => [
                'x' => 414.4,
                'y' => 154.4,
                'w' => 102.1,
                'h' => 15.2,
            ],
            'date_day' => [
                'x' => 435.5,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_month' => [
                'x' => 456.2,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_year' => [
                'x' => 476.9,
                'y' => 172.5,
                'w' => 18.4,
                'h' => 9.3,
                'fill' => true,
            ],
            'shift' => [
                'x' => 106.5,
                'y' => 169.6,
                'w' => 242.5,
                'h' => 15.2,
            ],
        ],
        'machinery_left_columns' => [
            'description' => [
                'x' => 36.8,
                'w' => 105.5,
            ],
            'size' => [
                'x' => 142.3,
                'w' => 35.7,
            ],
            'no_on_site' => [
                'x' => 178.0,
                'w' => 51.9,
            ],
            'down_time' => [
                'x' => 229.9,
                'w' => 47.6,
            ],
        ],
        'machinery_right_columns' => [
            'description' => [
                'x' => 282.6,
                'w' => 96.1,
            ],
            'size' => [
                'x' => 378.7,
                'w' => 35.7,
            ],
            'no_on_site' => [
                'x' => 414.4,
                'w' => 51.9,
            ],
            'down_time' => [
                'x' => 466.3,
                'w' => 50.2,
            ],
        ],
        'row_h' => 15.2,
        'machinery_row_y' => [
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
            690.4,
            705.6,
            720.8,
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'engineer',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'dr2_number' => 'dr2_number',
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
        ],
        'centered' => [
            'dr2_number',
            'date_day',
            'date_month',
            'date_year',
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
                'machinery_left' => [
                    'group' => 'machinery_left',
                    'group_field' => 'group',
                    'columns' => 'machinery_left_columns',
                    'y' => 'machinery_row_y',
                    'max' => 34,
                    'centered' => [
                        'no_on_site',
                    ],
                ],
                'machinery_right' => [
                    'group' => 'machinery_right',
                    'group_field' => 'group',
                    'columns' => 'machinery_right_columns',
                    'y' => 'machinery_row_y',
                    'max' => 34,
                    'centered' => [
                        'no_on_site',
                    ],
                ],
            ],
        ],
    ],
];
