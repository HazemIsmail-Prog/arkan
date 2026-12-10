<?php

// Canonical schema for dr4 (Contractor's Daily Report - Sub Contractor Machinery) submittals.
return [
    'meta' => [
        'type' => 'dr4',
        'label' => 'DR4',
        'prefix' => 'DR4',
        'number_field' => 'dr4_number',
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
        'dr4_number' => [
            'label' => [
                'en' => 'DR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'dr4_number',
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
        'max' => 62,
        'group_field' => 'group',
        'groups' => [
            'sub_machinery_left' => [
                'label' => [
                    'en' => "Sub Contractor's Equipment & Machinery Used (Left)",
                ],
                'max' => 31,
                'fields' => [
                    'description',
                    'size',
                    'no_on_site',
                    'down_time',
                ],
            ],
            'sub_machinery_right' => [
                'label' => [
                    'en' => "Sub Contractor's Equipment & Machinery Used (Right)",
                ],
                'max' => 31,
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
                'default' => 'sub_machinery_left',
                'request_key' => 'group',
                'validation' => [
                    'string',
                    'in:sub_machinery_left,sub_machinery_right',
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
        'template' => public_path('templates/DR4-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 106.5,
                'y' => 124.0,
                'w' => 408.3,
                'h' => 15.2,
            ],
            'engineer' => [
                'x' => 106.5,
                'y' => 139.2,
                'w' => 238.2,
                'h' => 15.2,
            ],
            'contract_no' => [
                'x' => 412.7,
                'y' => 139.2,
                'w' => 102.1,
                'h' => 15.2,
            ],
            'contractor' => [
                'x' => 106.5,
                'y' => 154.4,
                'w' => 238.2,
                'h' => 15.2,
            ],
            'dr4_number' => [
                'x' => 412.7,
                'y' => 154.4,
                'w' => 102.1,
                'h' => 15.2,
            ],
            'shift' => [
                'x' => 106.5,
                'y' => 169.6,
                'w' => 238.2,
                'h' => 15.2,
            ],
            'date_day' => [
                'x' => 433.8,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_month' => [
                'x' => 454.5,
                'y' => 172.5,
                'w' => 9.2,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_year' => [
                'x' => 475.2,
                'y' => 172.5,
                'w' => 18.5,
                'h' => 9.3,
                'fill' => true,
            ],
        ],
        'sub_machinery_left_columns' => [
            'description' => [
                'x' => 36.8,
                'w' => 101.2,
            ],
            'size' => [
                'x' => 138.0,
                'w' => 35.7,
            ],
            'no_on_site' => [
                'x' => 173.7,
                'w' => 51.9,
            ],
            'down_time' => [
                'x' => 225.6,
                'w' => 47.6,
            ],
        ],
        'sub_machinery_right_columns' => [
            'description' => [
                'x' => 278.3,
                'w' => 98.7,
            ],
            'size' => [
                'x' => 377.0,
                'w' => 35.7,
            ],
            'no_on_site' => [
                'x' => 412.7,
                'w' => 51.9,
            ],
            'down_time' => [
                'x' => 464.6,
                'w' => 50.2,
            ],
        ],
        'row_h' => 15.2,
        'block1_row_y' => [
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
        ],
        'block2_row_y' => [
            482.8,
            497.9,
            513.1,
            528.3,
            543.5,
            558.7,
            573.8,
            589.0,
            604.2,
            619.4,
            634.5,
            649.7,
            664.9,
            680.1,
            695.3,
            710.4,
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'engineer',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'dr4_number' => 'dr4_number',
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
            'dr4_number',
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
                'sub_machinery_left_1' => [
                    'group' => 'sub_machinery_left',
                    'group_field' => 'group',
                    'columns' => 'sub_machinery_left_columns',
                    'y' => 'block1_row_y',
                    'max' => 15,
                    'centered' => [
                        'no_on_site',
                    ],
                ],
                'sub_machinery_right_1' => [
                    'group' => 'sub_machinery_right',
                    'group_field' => 'group',
                    'columns' => 'sub_machinery_right_columns',
                    'y' => 'block1_row_y',
                    'max' => 15,
                    'centered' => [
                        'no_on_site',
                    ],
                ],
                'sub_machinery_left_2' => [
                    'group' => 'sub_machinery_left',
                    'group_field' => 'group',
                    'columns' => 'sub_machinery_left_columns',
                    'y' => 'block2_row_y',
                    'max' => 16,
                    'offset' => 15,
                    'centered' => [
                        'no_on_site',
                    ],
                ],
                'sub_machinery_right_2' => [
                    'group' => 'sub_machinery_right',
                    'group_field' => 'group',
                    'columns' => 'sub_machinery_right_columns',
                    'y' => 'block2_row_y',
                    'max' => 16,
                    'offset' => 15,
                    'centered' => [
                        'no_on_site',
                    ],
                ],
            ],
        ],
    ],
];
