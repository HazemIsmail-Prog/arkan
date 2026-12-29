<?php

// Canonical schema for ir submittals.
return [
    'meta' => [
        'type' => 'ir',
        'label' => 'IR',
        'prefix' => 'IR',
        'number_field' => 'ir_number',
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
        'ir_number' => [
            'label' => [
                'en' => 'IR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'ir_number',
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
        'inspection_time_hour' => [
            'label' => [
                'en' => 'Inspection Time Hour',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'inspection_time_hour',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'inspection_time_hour',
            ],
            'validation' => [
                'string',
                'max:10',
            ],
        ],
        'inspection_time_minute' => [
            'label' => [
                'en' => 'Inspection Time Minute',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'inspection_time_minute',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'inspection_time_minute',
            ],
            'validation' => [
                'string',
                'max:10',
            ],
        ],
        'inspection_date' => [
            'label' => [
                'en' => 'Inspection Date',
            ],
            'context' => 'entry',
            'input_type' => 'date',
            'required' => false,
            'default' => null,
            'request_key' => 'inspection_date',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'inspection_date',
            ],
            'validation' => [],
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
            'storage' => [
                'kind' => 'template_data',
                'key' => 'description',
            ],
            'validation' => [
                'string',
            ],
        ],
        'attachment_reference' => [
            'label' => [
                'en' => 'Attachment Reference',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'attachment_reference',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'attachment_reference',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'ir_no_electrical' => [
            'label' => [
                'en' => 'Ir No Electrical',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'ir_no_electrical',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'ir_no_electrical',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'ir_no_ff_ph' => [
            'label' => [
                'en' => 'Ir No Ff Ph',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'ir_no_ff_ph',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'ir_no_ff_ph',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'ir_no_hvac' => [
            'label' => [
                'en' => 'Ir No Hvac',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'ir_no_hvac',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'ir_no_hvac',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'ir_no_special_roofing' => [
            'label' => [
                'en' => 'Ir No Special Roofing',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'ir_no_special_roofing',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'ir_no_special_roofing',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'ir_no_other_work' => [
            'label' => [
                'en' => 'Ir No Other Work',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'ir_no_other_work',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'ir_no_other_work',
            ],
            'validation' => [
                'string',
                'max:255',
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
                'not_approved' => 'Not Approved',
                'approved_as_noted' => 'Approved, as Noted',
            ],
            'pdf' => [
                'boxes' => [
                    'boxes' => [
                        'approved' => [
                            'x' => 157.4,
                            'y' => 713.9,
                            'w' => 11.1,
                            'h' => 10.9,
                        ],
                        'not_approved' => [
                            'x' => 294,
                            'y' => 713.9,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                        'approved_as_noted' => [
                            'x' => 430.6,
                            'y' => 713.9,
                            'w' => 10.9,
                            'h' => 10.9,
                        ],
                    ],
                    'multiple' => false,
                ],
                'comments' => [
                    37.2,
                    623.5,
                    520,
                    87.3,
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
        'template' => public_path('templates/IR-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 121.6,
                'y' => 127.8,
                'w' => 436.2,
                'h' => 18.8,
            ],
            'engineer' => [
                'x' => 121.6,
                'y' => 147.7,
                'w' => 225.1,
                'h' => 18.7,
            ],
            'contract_no' => [
                'x' => 433.4,
                'y' => 147.7,
                'w' => 124.4,
                'h' => 18.7,
            ],
            'contractor' => [
                'x' => 121.6,
                'y' => 167.5,
                'w' => 225.1,
                'h' => 18.7,
            ],
            'ir_number' => [
                'x' => 433.4,
                'y' => 167.5,
                'w' => 124.4,
                'h' => 18.7,
            ],
            'revision' => [
                'x' => 121.6,
                'y' => 187.3,
                'w' => 225.1,
                'h' => 21.6,
            ],
            'date_day' => [
                'x' => 441,
                'y' => 191.6,
                'w' => 25.7,
                'h' => 11.6,
            ],
            'date_month' => [
                'x' => 475.9,
                'y' => 191.6,
                'w' => 25,
                'h' => 11.6,
            ],
            'date_year' => [
                'x' => 509.9,
                'y' => 191.8,
                'w' => 40.1,
                'h' => 11.5,
            ],
            'subcontractor_name' => [
                'x' => 390.0,
                'y' => 558.0,
                'w' => 110.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'engineer_rep_name' => [
                'x' => 187.7,
                'y' => 735.0,
                'w' => 200.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'subcontractor_date_day' => [
                'x' => 425.0,
                'y' => 764.6,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'engineer_rep_date_day' => [
                'x' => 425.0,
                'y' => 736.2,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'subcontractor_date_month' => [
                'x' => 464.3,
                'y' => 764.6,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'engineer_rep_date_month' => [
                'x' => 464.3,
                'y' => 736.2,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'subcontractor_date_year' => [
                'x' => 502.8,
                'y' => 764.6,
                'w' => 45.6,
                'h' => 11.6,
            ],
            'engineer_rep_date_year' => [
                'x' => 502.8,
                'y' => 736.2,
                'w' => 45.6,
                'h' => 11.6,
            ],
        ],
        'inspection_fields' => [
            'inspection_time_hour' => [
                'x' => 245.9,
                'y' => 232.2,
                'w' => 59.5,
                'h' => 11.5,
            ],
            'inspection_time_minute' => [
                'x' => 308.2,
                'y' => 232.2,
                'w' => 80.5,
                'h' => 11.5,
            ],
            'inspection_date_day' => [
                'x' => 433.8,
                'y' => 229.3,
                'w' => 23,
                'h' => 11.5,
            ],
            'inspection_date_month' => [
                'x' => 465.6,
                'y' => 229.3,
                'w' => 23,
                'h' => 11.5,
            ],
            'inspection_date_year' => [
                'x' => 497.3,
                'y' => 229.3,
                'w' => 38.4,
                'h' => 11.5,
            ],
            'description' => [
                'x' => 36.4,
                'y' => 304.2,
                'w' => 520.9,
                'h' => 60.5,
            ],
            'attachments' => [
                'x' => 149.8,
                'y' => 365.6,
                'w' => 408.1,
                'h' => 16.1,
            ],
        ],
        'coordination_fields' => [
            'ir_no_electrical' => [
                'x' => 93,
                'y' => 416.8,
                'w' => 112.2,
                'h' => 13.3,
            ],
            'ir_no_ff_ph' => [
                'x' => 268.7,
                'y' => 416.8,
                'w' => 112.2,
                'h' => 13.3,
            ],
            'ir_no_hvac' => [
                'x' => 444.5,
                'y' => 416.8,
                'w' => 113.5,
                'h' => 13.3,
            ],
            'ir_no_special_roofing' => [
                'x' => 93,
                'y' => 481.9,
                'w' => 112.2,
                'h' => 13.3,
            ],
            'ir_no_other_work' => [
                'x' => 268.7,
                'y' => 481.9,
                'w' => 112.2,
                'h' => 13.3,
            ],
        ],
        'approval_boxes' => [
            'approved' => [
                'x' => 157.4,
                'y' => 713.9,
                'w' => 11.1,
                'h' => 10.9,
            ],
            'not_approved' => [
                'x' => 294,
                'y' => 713.9,
                'w' => 10.9,
                'h' => 10.9,
            ],
            'approved_as_noted' => [
                'x' => 430.6,
                'y' => 713.9,
                'w' => 10.9,
                'h' => 10.9,
            ],
        ],
        'comments' => [
            37.2,
            623.5,
            520,
            87.3,
        ],
        'field_groups' => [
            'fields',
            'inspection_fields',
            'coordination_fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'engineer',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'ir_number' => 'ir_number',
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
            'inspection_time_hour' => 'inspection_time_hour',
            'inspection_time_minute' => 'inspection_time_minute',
            'inspection_date_day' => [
                'inspection_date',
                'd',
            ],
            'inspection_date_month' => [
                'inspection_date',
                'm',
            ],
            'inspection_date_year' => [
                'inspection_date',
                'Y',
            ],
            'description' => 'description',
            'attachments' => 'attachment_reference',
            'ir_no_electrical' => 'ir_no_electrical',
            'ir_no_ff_ph' => 'ir_no_ff_ph',
            'ir_no_hvac' => 'ir_no_hvac',
            'ir_no_special_roofing' => 'ir_no_special_roofing',
            'ir_no_other_work' => 'ir_no_other_work',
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
            'ir_number',
            'date_day',
            'date_month',
            'date_year',
            'inspection_time_hour',
            'inspection_time_minute',
            'inspection_date_day',
            'inspection_date_month',
            'inspection_date_year',
            'ir_no_electrical',
            'ir_no_ff_ph',
            'ir_no_hvac',
            'ir_no_special_roofing',
            'ir_no_other_work',
            'subcontractor_date_day',
            'subcontractor_date_month',
            'subcontractor_date_year',
            'engineer_rep_date_day',
            'engineer_rep_date_month',
            'engineer_rep_date_year',
        ],
        'small_font' => [
            'description',
        ],
        'comments_attribute' => 'engineer_comments',
        'marks' => [
            [
                'boxes' => 'approval_boxes',
                'attribute' => 'approval',
            ],
        ],
        'images' => [
            [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 435.0,
                'y' => 552.0,
                'w' => 120.0,
                'h' => 22.0,
            ],
            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 729.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
        ],
    ],
];
