<?php

// Canonical schema for ncr (Non-Conformance Report) submittals.
return [
    'meta' => [
        'type' => 'ncr',
        'label' => 'NCR',
        'prefix' => 'NCR',
        'number_field' => 'ncr_number',
        'has_items' => false,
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
        'ncr_number' => [
            'label' => [
                'en' => 'NCR No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'ncr_number',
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
        'subject' => [
            'label' => [
                'en' => 'Subject',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'subject',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'subject',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'area' => [
            'label' => [
                'en' => 'Area',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'area',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'area',
            ],
            'validation' => [
                'string',
                'max:255',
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
            'storage' => [
                'kind' => 'template_data',
                'key' => 'reference',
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
    'pdf' => [
        'template' => public_path('templates/NCR-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 118.5,
                'y' => 128.4,
                'w' => 231.0,
                'h' => 13.4,
            ],
            'contract_no' => [
                'x' => 449.7,
                'y' => 128.4,
                'w' => 105.2,
                'h' => 13.4,
            ],
            'engineer' => [
                'x' => 118.5,
                'y' => 144.0,
                'w' => 231.0,
                'h' => 13.4,
            ],
            'ncr_number' => [
                'x' => 449.7,
                'y' => 144.0,
                'w' => 105.2,
                'h' => 13.4,
            ],
            'contractor' => [
                'x' => 118.5,
                'y' => 159.7,
                'w' => 231.0,
                'h' => 13.4,
            ],
            'date' => [
                'x' => 449.7,
                'y' => 159.7,
                'w' => 105.2,
                'h' => 13.4,
            ],
            'subject' => [
                'x' => 137.8,
                'y' => 179.9,
                'w' => 417.0,
                'h' => 13.4,
            ],
            'area' => [
                'x' => 137.8,
                'y' => 195.5,
                'w' => 181.5,
                'h' => 13.4,
            ],
            'reference' => [
                'x' => 394.5,
                'y' => 195.5,
                'w' => 160.3,
                'h' => 13.4,
            ],
            'contractor_response' => [
                'x' => 38.5,
                'y' => 410.0,
                'w' => 516.0,
                'h' => 87.0,
                'valign' => 'T',
            ],
            'engineer_comments' => [
                'x' => 38.5,
                'y' => 585.0,
                'w' => 516.0,
                'h' => 87.0,
                'valign' => 'T',
            ],
            'creator_name' => [
                'x' => 166.5,
                'y' => 351.6,
                'w' => 250.5,
                'h' => 11.6,
            ],
            'creator_date' => [
                'x' => 460.0,
                'y' => 353.15,
                'w' => 53.4,
                'h' => 9.25,
            ],
            'actioner_name' => [
                'x' => 166.5,
                'y' => 697.5,
                'w' => 250.5,
                'h' => 11.6,
            ],
            'actioner_date' => [
                'x' => 460.0,
                'y' => 699.0,
                'w' => 53.4,
                'h' => 9.25,
            ],
        ],
        'action_taken_boxes' => [
            'completely' => ['x' => 148.58, 'y' => 558.9, 'w' => 11.04, 'h' => 11.04],
            'partially' => ['x' => 287.5, 'y' => 558.9, 'w' => 11.04, 'h' => 11.04],
            'none' => ['x' => 434.7, 'y' => 558.9, 'w' => 11.04, 'h' => 11.04],
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'contract_no' => 'contract_no',
            'engineer' => 'engineer',
            'contractor' => 'contractor',
            'ncr_number' => 'ncr_number',
            'subject' => 'subject',
            'area' => 'area',
            'reference' => 'reference',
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
        'centered' => [
            'ncr_number',
            'date',
            'creator_date',
            'actioner_date',
        ],
        'small_font' => [
            'subject',
            'contractor_response',
            'engineer_comments',
            'creator_date',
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
                'x' => 284.0,
                'y' => 340.5,
                'w' => 133.0,
                'h' => 24.7,
            ],
            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 284.0,
                'y' => 686.5,
                'w' => 133.0,
                'h' => 24.7,
            ],
        ],
    ],
];
