<?php

// Canonical schema for svn (Safety, Health, and Environment Violation Notice) submittals.
return [
    'meta' => [
        'type' => 'svn',
        'label' => 'SVN',
        'prefix' => 'SVN',
        'number_field' => 'svn_number',
        'has_items' => true,
        'approval_field' => null,
        'action_field' => 'action_taken',
        'action_fields' => [
            'action_taken',
            'engineer_comments',
        ],
        'revisionable' => false,
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'svn_number' => [
            'label' => [
                'en' => 'SVN No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'svn_number',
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
        'location' => [
            'label' => [
                'en' => 'Location',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'location',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'location',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'action_taken' => [
            'label' => [
                'en' => 'Action Taken',
            ],
            'context' => 'action',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'action_taken',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'action_taken',
            ],
            'validation' => [],
            'options' => [
                'completely' => 'Completely',
                'partially' => 'Partially',
                'none' => 'None',
            ],
        ],
        'contractor_response' => [
            'label' => [
                'en' => "Contractor's Response / Confirmation of Action",
            ],
            'context' => 'respond',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'contractor_response',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'contractor_response',
            ],
            'validation' => [
                'string',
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
                'en' => "Engineer's Representative Name",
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
        'max' => 7,
        'fields' => [
            'description' => [
                'label' => [
                    'en' => 'Item Description',
                ],
                'context' => 'entry',
                'input_type' => 'textarea',
                'required' => false,
                'default' => '',
                'request_key' => 'description',
                'validation' => [
                    'string',
                ],
            ],
            'action_code' => [
                'label' => [
                    'en' => 'Action Code',
                ],
                'context' => 'entry',
                'input_type' => 'select',
                'required' => false,
                'default' => '',
                'request_key' => 'action_code',
                'validation' => [],
                'options' => [
                    'A' => 'A - Yes',
                    'B' => 'B - Needs Consideration',
                    'C' => 'C - Needs Immediate Attention',
                ],
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/SVN-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 98.0,
                'y' => 127.9,
                'w' => 138.5,
                'h' => 8.4,
            ],
            'contract_no' => [
                'x' => 292.0,
                'y' => 127.9,
                'w' => 70.5,
                'h' => 8.4,
            ],
            'engineer' => [
                'x' => 98.0,
                'y' => 137.8,
                'w' => 138.5,
                'h' => 8.4,
            ],
            'svn_number' => [
                'x' => 292.0,
                'y' => 137.8,
                'w' => 70.5,
                'h' => 8.4,
            ],
            'contractor' => [
                'x' => 98.0,
                'y' => 147.6,
                'w' => 138.5,
                'h' => 8.4,
            ],
            'date' => [
                'x' => 292.0,
                'y' => 147.6,
                'w' => 70.5,
                'h' => 8.4,
            ],
            'location' => [
                'x' => 110.0,
                'y' => 160.4,
                'w' => 252.5,
                'h' => 8.4,
            ],
            'creator_name' => [
                'x' => 128.5,
                'y' => 272.2,
                'w' => 60.0,
                'h' => 9.2,
            ],
            'creator_date' => [
                'x' => 290.5,
                'y' => 272.2,
                'w' => 72.0,
                'h' => 9.2,
            ],
            'actioner_name' => [
                'x' => 128.5,
                'y' => 488.0,
                'w' => 110.0,
                'h' => 9.2,
            ],
            'actioner_date' => [
                'x' => 290.5,
                'y' => 488.0,
                'w' => 72.0,
                'h' => 9.2,
            ],
            'contractor_response' => [
                'x' => 38.0,
                'y' => 307.5,
                'w' => 324.0,
                'h' => 57.0,
                'valign' => 'T',
            ],
            'engineer_comments' => [
                'x' => 38.0,
                'y' => 418.5,
                'w' => 324.0,
                'h' => 57.0,
                'valign' => 'T',
            ],
        ],
        'row_columns' => [
            'description' => [
                'x' => 37.0,
                'w' => 252.0,
            ],
            'action_a' => [
                'x' => 291.2,
                'w' => 24.3,
                'source' => 'action_code',
                'when' => 'A',
                'mark' => true,
            ],
            'action_b' => [
                'x' => 316.7,
                'w' => 22.6,
                'source' => 'action_code',
                'when' => 'B',
                'mark' => true,
            ],
            'action_c' => [
                'x' => 340.5,
                'w' => 22.6,
                'source' => 'action_code',
                'when' => 'C',
                'mark' => true,
            ],
        ],
        'row_y' => [
            182.4,
            192.3,
            202.1,
            212.0,
            221.9,
            231.7,
            241.5,
        ],
        'row_h' => [
            9.2,
            9.3,
            9.2,
            9.2,
            9.1,
            9.2,
            5.9,
        ],
        'action_taken_boxes' => [
            'completely' => ['x' => 111.6, 'y' => 403.4, 'w' => 7.0, 'h' => 7.0],
            'partially' => ['x' => 203.3, 'y' => 403.4, 'w' => 7.0, 'h' => 7.0],
            'none' => ['x' => 285.6, 'y' => 403.4, 'w' => 7.0, 'h' => 7.0],
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'contract_no' => 'contract_no',
            'engineer' => 'engineer',
            'contractor' => 'contractor',
            'svn_number' => 'svn_number',
            'location' => 'location',
            'contractor_response' => 'contractor_response',
            'engineer_comments' => 'engineer_comments',
            'creator_name' => 'creator.name',
            'actioner_name' => 'actioner.name',
            'actioner_date' => [
                'actioned_at',
                'd/m/Y',
            ],
            'date' => [
                'date',
                'd-m-Y',
            ],
            'creator_date' => [
                'date',
                'd/m/Y',
            ],
        ],
        'rows' => [
            'relation' => 'items',
            'columns' => 'row_columns',
            'y' => 'row_y',
            'height' => 'row_h',
            'max' => 7,
            'centered' => [
                'action_a',
                'action_b',
                'action_c',
            ],
            'font_size' => 7,
        ],
        'centered' => [
            'svn_number',
            'date',
            'creator_date',
            'actioner_date',
        ],
        'small_font' => [
            'location',
            'contractor_response',
            'engineer_comments',
            'creator_name',
            'creator_date',
            'actioner_name',
            'actioner_date',
        ],
        'small_font_size' => 8,
        'font_size' => 9,
        'comments_attribute' => null,
        'marks' => [
            [
                'boxes' => 'action_taken_boxes',
                'attribute' => 'action_taken',
            ],
        ],
        'images' => [
            [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 180.0,
                'y' => 267.0,
                'w' => 96.0,
                'h' => 13.0,
            ],
            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 180.0,
                'y' => 483.5,
                'w' => 96.0,
                'h' => 13.0,
            ],
        ],
    ],
];
