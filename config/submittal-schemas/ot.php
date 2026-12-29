<?php

// Canonical schema for ot (Contractor's Request to Work Outside Normal Working Hours) submittals.
return [
    'meta' => [
        'type' => 'ot',
        'label' => 'OT',
        'prefix' => 'OT',
        'number_field' => 'ot_number',
        'has_items' => true,
        'approval_field' => null,
        'action_field' => 'permission_approved',
        'action_fields' => [
            'permission_approved',
            'engineer_comments',
        ],
        'revisionable' => false,
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'ot_number' => [
            'label' => [
                'en' => 'OT Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'ot_number',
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
        'overtime_reason' => [
            'label' => [
                'en' => 'Reason for Overtime (Required)',
            ],
            'context' => 'entry',
            'input_type' => 'textarea',
            'required' => true,
            'default' => '',
            'request_key' => 'overtime_reason',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'overtime_reason',
            ],
            'validation' => [
                'string',
            ],
        ],
        'permission_approved' => [
            'label' => [
                'en' => 'Permission Approved',
            ],
            'context' => 'action',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'permission_approved',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'permission_approved',
            ],
            'validation' => [],
            'options' => [
                'yes' => 'Yes',
                'no' => 'No',
            ],
        ],
        'engineer_comments' => [
            'label' => [
                'en' => "Engineer's Representative's Comments",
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
        'creator.name' => [
            'label' => [
                'en' => "Contractor's PM Name",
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
                'en' => "Engineer's Representative (Action) Name",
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
                'en' => "Engineer's Representative (Action) Date",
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
        'required' => false,
        'max' => 14,
        'group_field' => 'group',
        'groups' => [
            'request' => [
                'label' => [
                    'en' => 'Work Requested',
                ],
                'max' => 8,
                'fields' => [
                    'description',
                    'location',
                    'engineer_in_charge',
                    'date_of_ot',
                    'expected_hours',
                ],
            ],
            'staff' => [
                'label' => [
                    'en' => "Staff Assigned by Engineer's Representative",
                ],
                'max' => 6,
                'fields' => [
                    'position_no',
                    'position',
                    'name',
                    'overtime_from',
                    'overtime_to',
                    'hours',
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
                'default' => 'request',
                'request_key' => 'group',
                'validation' => [
                    'string',
                    'in:request,staff',
                ],
            ],
            'description' => [
                'label' => [
                    'en' => 'Work Description/Checklist No.',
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
            'engineer_in_charge' => [
                'label' => [
                    'en' => "Contractor's Engineer in Charge",
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'engineer_in_charge',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'date_of_ot' => [
                'label' => [
                    'en' => 'Date of OT',
                ],
                'context' => 'entry',
                'input_type' => 'date',
                'required' => false,
                'default' => null,
                'request_key' => 'date_of_ot',
                'validation' => [
                    'date',
                ],
            ],
            'expected_hours' => [
                'label' => [
                    'en' => 'Expected OT Hours',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'expected_hours',
                'validation' => [
                    'numeric',
                    'min:0',
                ],
            ],
            'position_no' => [
                'label' => [
                    'en' => 'Position No.',
                ],
                'context' => 'action',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'position_no',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'position' => [
                'label' => [
                    'en' => 'Position',
                ],
                'context' => 'action',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'position',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'name' => [
                'label' => [
                    'en' => 'Name',
                ],
                'context' => 'action',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'name',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'overtime_from' => [
                'label' => [
                    'en' => 'Overtime From',
                ],
                'context' => 'action',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'overtime_from',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'overtime_to' => [
                'label' => [
                    'en' => 'Overtime To',
                ],
                'context' => 'action',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'overtime_to',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'hours' => [
                'label' => [
                    'en' => 'No. of Hours',
                ],
                'context' => 'action',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'hours',
                'validation' => [
                    'numeric',
                    'min:0',
                ],
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/OT-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 118.2,
                'y' => 131.7,
                'w' => 223.8,
                'h' => 15.2,
            ],
            'contract_no' => [
                'x' => 419.7,
                'y' => 131.7,
                'w' => 137.7,
                'h' => 15.2,
            ],
            'engineer' => [
                'x' => 118.2,
                'y' => 154.4,
                'w' => 223.8,
                'h' => 15.2,
            ],
            'ot_number' => [
                'x' => 419.7,
                'y' => 154.4,
                'w' => 137.7,
                'h' => 15.2,
            ],
            'contractor' => [
                'x' => 118.2,
                'y' => 177.1,
                'w' => 223.8,
                'h' => 15.2,
            ],
            'date' => [
                'x' => 419.7,
                'y' => 177.1,
                'w' => 137.7,
                'h' => 15.2,
            ],
            'overtime_reason' => [
                'x' => 38.0,
                'y' => 347.5,
                'w' => 518.0,
                'h' => 46.0,
                'valign' => 'T',
            ],
            'engineer_comments' => [
                'x' => 38.0,
                'y' => 486.9,
                'w' => 518.0,
                'h' => 50.0,
                'valign' => 'T',
            ],
            'creator_name' => [
                'x' => 180.5,
                'y' => 413.5,
                'w' => 180.0,
                'h' => 14.0,
            ],
            'creator_date' => [
                'x' => 382.0,
                'y' => 413.5,
                'w' => 72.0,
                'h' => 14.0,
            ],
            'actioner_name' => [
                'x' => 180.5,
                'y' => 717.5,
                'w' => 180.0,
                'h' => 14.0,
            ],
            'actioner_date' => [
                'x' => 382.0,
                'y' => 717.5,
                'w' => 72.0,
                'h' => 14.0,
            ],
        ],
        'request_row_columns' => [
            'description' => [
                'x' => 71.9,
                'w' => 171.1,
            ],
            'location' => [
                'x' => 243.0,
                'w' => 68.5,
            ],
            'engineer_in_charge' => [
                'x' => 311.5,
                'w' => 108.2,
            ],
            'date_of_ot' => [
                'x' => 419.7,
                'w' => 88.7,
                'format' => 'd/m/Y',
            ],
            'expected_hours' => [
                'x' => 508.4,
                'w' => 49.0,
            ],
        ],
        'staff_row_columns' => [
            'position_no' => [
                'x' => 36.8,
                'w' => 81.4,
            ],
            'position' => [
                'x' => 118.2,
                'w' => 124.8,
            ],
            'name' => [
                'x' => 243.0,
                'w' => 175.1,
            ],
            'overtime_from' => [
                'x' => 418.1,
                'w' => 45.0,
            ],
            'overtime_to' => [
                'x' => 463.1,
                'w' => 45.3,
            ],
            'hours' => [
                'x' => 508.4,
                'w' => 49.0,
            ],
        ],
        'request_row_y' => [
            232.1,
            248.6,
            265.1,
            281.6,
            298.1,
            314.6,
            331.1,
            347.6,
        ],
        'staff_row_y' => [
            603.2,
            619.7,
            636.2,
            652.7,
            669.2,
            685.7,
        ],
        'permission_approved_boxes' => [
            'yes' => ['x' => 154.9, 'y' => 540.4, 'w' => 8.5, 'h' => 8.5],
            'no' => ['x' => 286.6, 'y' => 540.3, 'w' => 8.5, 'h' => 8.5],
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'contract_no' => 'contract_no',
            'engineer' => 'engineer',
            'contractor' => 'contractor',
            'ot_number' => 'ot_number',
            'date' => [
                'date',
                'd-m-Y',
            ],
            'overtime_reason' => 'overtime_reason',
            'engineer_comments' => 'engineer_comments',
            'creator_name' => 'creator.name',
            'creator_date' => [
                'date',
                'd/m/Y',
            ],
            'actioner_name' => 'actioner.name',
            'actioner_date' => [
                'actioned_at',
                'd/m/Y',
            ],
        ],
        'centered' => [
            'ot_number',
            'date',
            'creator_date',
            'actioner_date',
        ],
        'small_font' => [
            'overtime_reason',
            'engineer_comments',
            'creator_date',
            'actioner_date',
        ],
        'small_font_size' => 8,
        'font_size' => 9,
        'comments_attribute' => null,
        'marks' => [
            [
                'boxes' => 'permission_approved_boxes',
                'attribute' => 'permission_approved',
            ],
        ],
        'images' => [
            [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 285.0,
                'y' => 407.0,
                'w' => 90.0,
                'h' => 20.0,
            ],
            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 285.0,
                'y' => 711.0,
                'w' => 90.0,
                'h' => 20.0,
            ],
        ],
        'rows' => [
            'relation' => 'items',
            'height' => 'row_h',
            'font_size' => 8,
            'blocks' => [
                'request' => [
                    'group' => 'request',
                    'group_field' => 'group',
                    'columns' => 'request_row_columns',
                    'y' => 'request_row_y',
                    'max' => 8,
                    'centered' => [
                        'expected_hours',
                    ],
                ],
                'staff' => [
                    'group' => 'staff',
                    'group_field' => 'group',
                    'columns' => 'staff_row_columns',
                    'y' => 'staff_row_y',
                    'max' => 6,
                    'centered' => [
                        'position_no',
                        'hours',
                    ],
                ],
            ],
        ],
        'row_h' => 16.5,
    ],
];
