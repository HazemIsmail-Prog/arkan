<?php

// Canonical schema for dr5 (Contractor's Daily Report - Material Delivery) submittals.
return [
    'meta' => [
        'type' => 'dr5',
        'label' => 'DR5',
        'prefix' => 'DR5',
        'number_field' => 'dr5_number',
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
        'dr5_number' => [
            'label' => [
                'en' => 'DR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'dr5_number',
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
        'engineer_comments' => [
            'label' => [
                'en' => "Engineer's Representative's Comments",
            ],
            'context' => 'entry',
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
    ],
    'items' => [
        'context' => 'mixed',
        'input_type' => 'repeater',
        'required' => false,
        'max' => 22,
        'group_field' => 'group',
        'groups' => [
            'material' => [
                'label' => [
                    'en' => 'Material Delivered to Site',
                ],
                'max' => 9,
                'fields' => [
                    'item_no',
                    'description',
                    'location',
                    'qty',
                    'units',
                    'origin_manufacturer',
                ],
            ],
            'work_in_progress' => [
                'label' => [
                    'en' => 'Work in Progress',
                ],
                'max' => 13,
                'fields' => [
                    'cpm_act_no',
                    'description',
                    'location',
                    'starting_date',
                    'todays_date',
                    'cumulative_percentage',
                    'completion_date',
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
                'default' => 'material',
                'request_key' => 'group',
                'validation' => [
                    'string',
                    'in:material,work_in_progress',
                ],
            ],
            'item_no' => [
                'label' => [
                    'en' => 'Item No.',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'item_no',
                'validation' => [
                    'string',
                    'max:255',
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
            'location' => [
                'label' => [
                    'en' => 'Location',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'location',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'qty' => [
                'label' => [
                    'en' => 'Qty.',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'qty',
                'validation' => [
                    'numeric',
                    'min:0',
                ],
            ],
            'units' => [
                'label' => [
                    'en' => 'Units',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'units',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'origin_manufacturer' => [
                'label' => [
                    'en' => 'Origin/Manufacturer',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'origin_manufacturer',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'cpm_act_no' => [
                'label' => [
                    'en' => 'CPM Act. No.',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'cpm_act_no',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'starting_date' => [
                'label' => [
                    'en' => 'Starting Date',
                ],
                'context' => 'entry',
                'input_type' => 'date',
                'required' => false,
                'default' => null,
                'request_key' => 'starting_date',
                'validation' => [
                    'date',
                ],
            ],
            'todays_date' => [
                'label' => [
                    'en' => "Today's Date",
                ],
                'context' => 'entry',
                'input_type' => 'date',
                'required' => false,
                'default' => null,
                'request_key' => 'todays_date',
                'validation' => [
                    'date',
                ],
            ],
            'cumulative_percentage' => [
                'label' => [
                    'en' => 'Cumulative % Completed',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'cumulative_percentage',
                'validation' => [
                    'numeric',
                    'min:0',
                    'max:100',
                ],
            ],
            'completion_date' => [
                'label' => [
                    'en' => 'Completion Date',
                ],
                'context' => 'entry',
                'input_type' => 'date',
                'required' => false,
                'default' => null,
                'request_key' => 'completion_date',
                'validation' => [
                    'date',
                ],
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/DR5-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 101.4,
                'y' => 124.0,
                'w' => 416.1,
                'h' => 15.2,
            ],
            'engineer' => [
                'x' => 101.4,
                'y' => 139.2,
                'w' => 187.2,
                'h' => 15.2,
            ],
            'contract_no' => [
                'x' => 360.0,
                'y' => 139.2,
                'w' => 157.5,
                'h' => 15.2,
            ],
            'contractor' => [
                'x' => 101.4,
                'y' => 154.4,
                'w' => 187.2,
                'h' => 15.2,
            ],
            'dr5_number' => [
                'x' => 360.0,
                'y' => 154.4,
                'w' => 157.5,
                'h' => 15.2,
            ],
            'shift' => [
                'x' => 101.4,
                'y' => 169.6,
                'w' => 187.2,
                'h' => 15.2,
            ],
            'date_day' => [
                'x' => 408.8,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_month' => [
                'x' => 429.5,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_year' => [
                'x' => 450.2,
                'y' => 172.5,
                'w' => 18.4,
                'h' => 9.3,
                'fill' => true,
            ],
            'pm_name' => [
                'x' => 163.0,
                'y' => 614.0,
                'w' => 190.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'pm_date_day' => [
                'x' => 415.2,
                'y' => 617.4,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'pm_date_month' => [
                'x' => 435.9,
                'y' => 617.4,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'pm_date_year' => [
                'x' => 456.6,
                'y' => 617.4,
                'w' => 18.4,
                'h' => 9.3,
                'fill' => true,
            ],
        ],
        'material_row_columns' => [
            'item_no' => [
                'x' => 36.8,
                'w' => 53.6,
            ],
            'description' => [
                'x' => 90.4,
                'w' => 137.8,
            ],
            'location' => [
                'x' => 228.2,
                'w' => 60.4,
            ],
            'qty' => [
                'x' => 288.6,
                'w' => 35.7,
            ],
            'units' => [
                'x' => 324.3,
                'w' => 35.7,
            ],
            'origin_manufacturer' => [
                'x' => 360.0,
                'w' => 157.5,
            ],
        ],
        'work_in_progress_row_columns' => [
            'cpm_act_no' => [
                'x' => 36.8,
                'w' => 53.6,
            ],
            'description' => [
                'x' => 90.4,
                'w' => 168.4,
            ],
            'location' => [
                'x' => 258.8,
                'w' => 65.5,
            ],
            'starting_date' => [
                'x' => 324.3,
                'w' => 48.5,
                'format' => 'd/m/Y',
            ],
            'todays_date' => [
                'x' => 372.8,
                'w' => 48.5,
                'format' => 'd/m/Y',
            ],
            'cumulative_percentage' => [
                'x' => 421.3,
                'w' => 51.1,
            ],
            'completion_date' => [
                'x' => 472.4,
                'w' => 45.1,
                'format' => 'd/m/Y',
            ],
        ],
        'row_h' => 15.2,
        'material_row_y' => [
            219.9,
            235.1,
            250.3,
            265.5,
            280.6,
            295.8,
            311.0,
            326.2,
            341.3,
        ],
        'work_in_progress_row_y' => [
            402.0,
            417.2,
            432.4,
            447.6,
            462.7,
            477.9,
            493.1,
            508.3,
            523.5,
            538.6,
            553.8,
            569.0,
            584.2,
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'engineer',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'dr5_number' => 'dr5_number',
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
            'pm_name' => 'creator.name',
            'pm_date_day' => [
                'date',
                'd',
            ],
            'pm_date_month' => [
                'date',
                'm',
            ],
            'pm_date_year' => [
                'date',
                'Y',
            ],
        ],
        'centered' => [
            'dr5_number',
            'date_day',
            'date_month',
            'date_year',
            'pm_date_day',
            'pm_date_month',
            'pm_date_year',
        ],
        'small_font' => [
            'project_title',
        ],
        'small_font_size' => 8,
        'font_size' => 9,
        'comments_attribute' => 'engineer_comments',
        'comments' => [
            36.8,
            664.0,
            480.7,
            71.9,
        ],
        'marks' => [],
        'images' => [
            [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 255.0,
                'y' => 606.0,
                'w' => 110.0,
                'h' => 20.0,
            ],
        ],
        'rows' => [
            'relation' => 'items',
            'height' => 'row_h',
            'font_size' => 8,
            'blocks' => [
                'material' => [
                    'group' => 'material',
                    'group_field' => 'group',
                    'columns' => 'material_row_columns',
                    'y' => 'material_row_y',
                    'max' => 9,
                    'centered' => [
                        'qty',
                    ],
                ],
                'work_in_progress' => [
                    'group' => 'work_in_progress',
                    'group_field' => 'group',
                    'columns' => 'work_in_progress_row_columns',
                    'y' => 'work_in_progress_row_y',
                    'max' => 13,
                    'centered' => [
                        'cumulative_percentage',
                    ],
                ],
            ],
        ],
    ],
];
