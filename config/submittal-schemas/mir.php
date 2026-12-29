<?php

// Canonical schema for mir submittals.
return [
    'meta' => [
        'type' => 'mir',
        'label' => 'MIR',
        'prefix' => 'MIR',
        'number_field' => 'mir_number',
        'has_items' => false,
        'approval_field' => null,
        'action_field' => 'engineer_approval_comments',
        'action_fields' => [
            'engineer_approval_comments',
        ],
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'mir_number' => [
            'label' => [
                'en' => 'MIR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'mir_number',
            'storage' => [
                'kind' => 'column',
                'key' => 'number',
            ],
            'validation' => [
                'required',
                'string',
                'max:50',
            ],
            // 'pdf' => [
            // ],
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
                'required',
                'string',
                'max:20',
            ],
            // 'pdf' => [
            // ],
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
            'validation' => [
                'required',
            ],
            // 'pdf' => [
            // ],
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
                'required',
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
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
                'required',
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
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
            // 'pdf' => [
            // ],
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
                'required',
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'material_description' => [
            'label' => [
                'en' => 'Material Description',
            ],
            'context' => 'entry',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'material_description',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'material_description',
            ],
            'validation' => [
                'string',
            ],
            // 'pdf' => [
            // ],
        ],
        'material_used_for' => [
            'label' => [
                'en' => 'Material Used For',
            ],
            'context' => 'entry',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'material_used_for',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'material_used_for',
            ],
            'validation' => [
                'string',
            ],
            // 'pdf' => [
            // ],
        ],
        'approved_transmittal_no' => [
            'label' => [
                'en' => 'Approved Transmittal No',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'approved_transmittal_no',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'approved_transmittal_no',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'specification_reference' => [
            'label' => [
                'en' => 'Specification Reference',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'specification_reference',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'specification_reference',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'tender_drawing_no' => [
            'label' => [
                'en' => 'Tender Drawing No',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'tender_drawing_no',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'tender_drawing_no',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'approved_shop_drawing_no' => [
            'label' => [
                'en' => 'Approved Shop Drawing No',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'approved_shop_drawing_no',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'approved_shop_drawing_no',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'item_total_qty_required' => [
            'label' => [
                'en' => 'Item Total Qty Required',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'item_total_qty_required',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'item_total_qty_required',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'preset_qty_delivered' => [
            'label' => [
                'en' => 'Preset Qty Delivered',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'preset_qty_delivered',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'preset_qty_delivered',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'previous_qty_delivered' => [
            'label' => [
                'en' => 'Previous Qty Delivered',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'previous_qty_delivered',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'previous_qty_delivered',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'total_qty_delivered_to_date' => [
            'label' => [
                'en' => 'Total Qty Delivered To Date',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'total_qty_delivered_to_date',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'total_qty_delivered_to_date',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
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
            // 'pdf' => [
            // ],
        ],
        'test_mill_certificates' => [
            'label' => [
                'en' => 'Test Mill Certificates',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'test_mill_certificates',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'test_mill_certificates',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'copy_of_packing_list' => [
            'label' => [
                'en' => 'Copy Of Packing List',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'copy_of_packing_list',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'copy_of_packing_list',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'copy_of_purchase_order' => [
            'label' => [
                'en' => 'Copy Of Purchase Order',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'copy_of_purchase_order',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'copy_of_purchase_order',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'copy_of_invoice_customs' => [
            'label' => [
                'en' => 'Copy Of Invoice Customs',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'copy_of_invoice_customs',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'copy_of_invoice_customs',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'other' => [
            'label' => [
                'en' => 'Other',
            ],
            'context' => 'entry',
            'input_type' => 'textarea',
            'required' => false,
            'default' => '',
            'request_key' => 'other',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'other',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
        ],
        'inspection_location' => [
            'label' => [
                'en' => 'Inspection Location',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'inspection_location',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'inspection_location',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
            // 'pdf' => [
            // ],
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
            // 'pdf' => [
            // ],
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
                'string',
            ],
            // 'pdf' => [
            //     'comments' => [
            //         37.9,
            //         639.5,
            //         520,
            //         99.6,
            //     ],
            // ],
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
            // 'pdf' => [
            // ],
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
            // 'pdf' => [
            // ],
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
            // 'pdf' => [
            // ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/MIR-baked.pdf'),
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
            'mir_number' => [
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
                'y' => 196.4,
                'w' => 25.7,
                'h' => 15,
            ],
            'date_month' => [
                'x' => 476.5,
                'y' => 196.4,
                'w' => 25,
                'h' => 15,
            ],
            'date_year' => [
                'x' => 510.5,
                'y' => 196.5,
                'w' => 40.1,
                'h' => 15,
            ],
            'subcontractor_name' => [
                'x' => 187.0,
                'y' => 579.0,
                'w' => 200.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'engineer_rep_name' => [
                'x' => 187.0,
                'y' => 749.0,
                'w' => 200.0,
                'h' => 14.0,
                'fill' => true,
            ],
            'subcontractor_date_day' => [
                'x' => 425.0,
                'y' => 577.5,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'engineer_rep_date_day' => [
                'x' => 425.0,
                'y' => 747.6,
                'w' => 29.0,
                'h' => 11.6,
            ],
            'subcontractor_date_month' => [
                'x' => 464.3,
                'y' => 577.5,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'engineer_rep_date_month' => [
                'x' => 464.3,
                'y' => 747.6,
                'w' => 28.4,
                'h' => 11.6,
            ],
            'subcontractor_date_year' => [
                'x' => 502.8,
                'y' => 577.5,
                'w' => 45.6,
                'h' => 11.6,
            ],
            'engineer_rep_date_year' => [
                'x' => 502.8,
                'y' => 747.6,
                'w' => 45.6,
                'h' => 11.6,
            ],
        ],
        'detail_fields' => [
            'material_description' => [
                'x' => 38.1,
                'y' => 264.4,
                'w' => 519.8,
                'h' => 60.5,
            ],
            'material_used_for' => [
                'x' => 38.5,
                'y' => 332.2,
                'w' => 519.4,
                'h' => 49.5,
            ],
            'approved_transmittal_no' => [
                'x' => 150.4,
                'y' => 388.5,
                'w' => 141.2,
                'h' => 16,
            ],
            'specification_reference' => [
                'x' => 406.4,
                'y' => 388.5,
                'w' => 152.1,
                'h' => 16,
            ],
            'tender_drawing_no' => [
                'x' => 150.4,
                'y' => 405.5,
                'w' => 141.2,
                'h' => 16,
            ],
            'approved_shop_drawing_no' => [
                'x' => 406.4,
                'y' => 405.5,
                'w' => 152.1,
                'h' => 16,
            ],
            'item_total_qty_required' => [
                'x' => 150.4,
                'y' => 422.5,
                'w' => 408.1,
                'h' => 15.8,
            ],
            'preset_qty_delivered' => [
                'x' => 150.4,
                'y' => 439.3,
                'w' => 141.2,
                'h' => 16.1,
            ],
            'previous_qty_delivered' => [
                'x' => 406.4,
                'y' => 439.3,
                'w' => 152.1,
                'h' => 16.1,
            ],
            'total_qty_delivered_to_date' => [
                'x' => 150.4,
                'y' => 456.3,
                'w' => 408.1,
                'h' => 16.1,
            ],
            'attachments' => [
                'x' => 150.4,
                'y' => 473.4,
                'w' => 141.2,
                'h' => 16.1,
            ],
            'test_mill_certificates' => [
                'x' => 406.4,
                'y' => 473.4,
                'w' => 152.1,
                'h' => 16.1,
            ],
            'copy_of_packing_list' => [
                'x' => 150.4,
                'y' => 490.4,
                'w' => 141.2,
                'h' => 16,
            ],
            'copy_of_purchase_order' => [
                'x' => 406.4,
                'y' => 490.4,
                'w' => 152.1,
                'h' => 16,
            ],
            'copy_of_invoice_customs' => [
                'x' => 150.7,
                'y' => 507.7,
                'w' => 140.5,
                'h' => 27,
            ],
            'other' => [
                'x' => 406.8,
                'y' => 507.7,
                'w' => 151.3,
                'h' => 27,
            ],
            'inspection_location' => [
                'x' => 150.5,
                'y' => 535.8,
                'w' => 141,
                'h' => 21.6,
            ],
            'inspection_date_day' => [
                'x' => 420.8,
                'y' => 535.2,
                'w' => 29,
                'h' => 15,
            ],
            'inspection_date_month' => [
                'x' => 460,
                'y' => 535.2,
                'w' => 28.4,
                'h' => 15,
            ],
            'inspection_date_year' => [
                'x' => 498.6,
                'y' => 535.2,
                'w' => 45.5,
                'h' => 15,
            ],
        ],
        'comments' => [
            37.9,
            639.5,
            520,
            99.6,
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
            'mir_number' => 'mir_number',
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
            'material_description' => 'material_description',
            'material_used_for' => 'material_used_for',
            'approved_transmittal_no' => 'approved_transmittal_no',
            'specification_reference' => 'specification_reference',
            'tender_drawing_no' => 'tender_drawing_no',
            'approved_shop_drawing_no' => 'approved_shop_drawing_no',
            'item_total_qty_required' => 'item_total_qty_required',
            'preset_qty_delivered' => 'preset_qty_delivered',
            'previous_qty_delivered' => 'previous_qty_delivered',
            'total_qty_delivered_to_date' => 'total_qty_delivered_to_date',
            'attachments' => 'attachment_reference',
            'test_mill_certificates' => 'test_mill_certificates',
            'copy_of_packing_list' => 'copy_of_packing_list',
            'copy_of_purchase_order' => 'copy_of_purchase_order',
            'copy_of_invoice_customs' => 'copy_of_invoice_customs',
            'other' => 'other',
            'inspection_location' => 'inspection_location',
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
            'mir_number',
            'revision',
            'date_day',
            'date_month',
            'date_year',
            'inspection_date_day',
            'inspection_date_month',
            'inspection_date_year',
            'subcontractor_date_day',
            'subcontractor_date_month',
            'subcontractor_date_year',
            'engineer_rep_date_day',
            'engineer_rep_date_month',
            'engineer_rep_date_year',
        ],
        'small_font' => [
            'material_description',
            'material_used_for',
        ],
        'comments_attribute' => 'engineer_approval_comments',
        'marks' => [],
        'images' => [
            [
                'attribute' => 'creator.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 570.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
            [
                'attribute' => 'actioner.signature_path',
                'disk' => 'public',
                'x' => 287.0,
                'y' => 740.0,
                'w' => 120.0,
                'h' => 26.0,
            ],
        ],
    ],
];
