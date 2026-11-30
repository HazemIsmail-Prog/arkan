<?php

use App\Models\Ir;
use App\Models\Mir;
use App\Models\Rfsa;
use App\Models\Rfssa;
use App\Models\Tr;

/*
|--------------------------------------------------------------------------
| Submittal document registry
|--------------------------------------------------------------------------
|
| Adding a new generated form is a matter of adding one entry here, a thin
| model, a migration and a baked template. Routes, permissions, validation,
| the morph map, the PDF renderer and the controller all read from this file.
|
| "template_config" points at the matching *-template.php file which holds
| the PDF geometry and the model-attribute -> field mapping.
|
*/

return [

    'tr' => [
        'label' => 'TR',
        'names' => ['en' => 'TR', 'ar' => 'نموذج إرسال'],
        'model' => Tr::class,
        'number_field' => 'tr_number',
        'prefix' => 'TR',
        'template_config' => 'tr-template',
        'eager_load' => ['items', 'creator', 'actioner'],
        'has_items' => true,
        'item_options_config' => 'tr-template.options',
        'item_enum_config' => [
            'type' => 'tr-template.options.type',
            'submitted_for' => 'tr-template.options.submitted_for',
        ],
        'action_item_enum_config' => [
            'action' => 'tr-template.options.action',
        ],
        'approval_field' => null,
        'action_field' => 'engineer_approval_comments',
        'action_fields' => ['engineer_approval_comments'],
        'rules' => [
            'tr_number' => 'required|string|max:50',
            'revision' => 'required|string|max:20',
            'date' => 'required|date',
            'project_title' => 'required|string|max:255',
            'consultant' => 'nullable|string|max:255',
            'contract_no' => 'nullable|string|max:255',
            'contractor' => 'nullable|string|max:255',
            'engineer_approval_comments' => 'nullable|string',
            'items' => 'required|array|min:1|max:7',
            'items.*.id' => 'nullable|integer',
            'items.*.qty' => 'nullable|string|max:50',
            'items.*.reference' => 'nullable|string|max:255',
            'items.*.item_seq' => 'nullable|string|max:50',
            'items.*.description' => 'nullable|string',
        ],
    ],

    'ir' => [
        'label' => 'IR',
        'names' => ['en' => 'IR', 'ar' => 'طلب الفحص'],
        'model' => Ir::class,
        'number_field' => 'ir_number',
        'prefix' => 'IR',
        'template_config' => 'ir-template',
        'eager_load' => [],
        'has_items' => false,
        'approval_field' => 'approval',
        'action_field' => 'approval',
        'action_fields' => ['approval', 'engineer_comments'],
        'enum_config' => [
            'approval' => 'ir-template.approval_boxes',
        ],
        'rules' => [
            'ir_number' => 'required|string|max:50',
            'revision' => 'required|string|max:20',
            'date' => 'required|date',
            'project_title' => 'required|string|max:255',
            'engineer' => 'nullable|string|max:255',
            'contract_no' => 'nullable|string|max:255',
            'contractor' => 'nullable|string|max:255',
            'inspection_time_hour' => 'nullable|string|max:10',
            'inspection_time_minute' => 'nullable|string|max:10',
            'inspection_date' => 'nullable|date',
            'description' => 'nullable|string',
            'attachment_reference' => 'nullable|string|max:255',
            'ir_no_electrical' => 'nullable|string|max:255',
            'ir_no_ff_ph' => 'nullable|string|max:255',
            'ir_no_hvac' => 'nullable|string|max:255',
            'ir_no_special_roofing' => 'nullable|string|max:255',
            'ir_no_other_work' => 'nullable|string|max:255',
            'engineer_comments' => 'nullable|string',
        ],
    ],

    'rfssa' => [
        'label' => 'RFSSA',
        'names' => ['en' => 'RFSSA', 'ar' => 'طلب اعتماد مهندس الموقع'],
        'model' => Rfssa::class,
        'number_field' => 'rfssa_number',
        'prefix' => 'RFSSA',
        'template_config' => 'rfssa-template',
        'eager_load' => [],
        'has_items' => false,
        'approval_field' => 'approval',
        'action_field' => 'approval',
        'action_fields' => ['approval', 'engineer_comments'],
        'enum_config' => [
            'membership_status' => 'rfssa-template.membership_boxes',
            'approval' => 'rfssa-template.approval_boxes',
        ],
        'rules' => [
            'rfssa_number' => 'required|string|max:50',
            'revision' => 'required|string|max:20',
            'date' => 'required|date',
            'project_title' => 'required|string|max:255',
            'engineer' => 'nullable|string|max:255',
            'contract_no' => 'nullable|string|max:255',
            'contractor' => 'nullable|string|max:255',
            'name' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'position_in_document' => 'nullable|string|max:255',
            'years_of_experience' => 'nullable|string|max:50',
            'requested_commencement_date' => 'nullable|date',
            'contractor_comments' => 'nullable|string',
            'engineer_comments' => 'nullable|string',
        ],
    ],

    'rfsa' => [
        'label' => 'RFSA',
        'names' => ['en' => 'RFSA', 'ar' => 'طلب اعتماد المقاول من الباطن'],
        'model' => Rfsa::class,
        'number_field' => 'rfsa_number',
        'prefix' => 'RFSA',
        'template_config' => 'rfsa-template',
        'eager_load' => [],
        'has_items' => false,
        'approval_field' => 'approval',
        'action_field' => 'approval',
        'action_fields' => ['approval', 'engineer_response'],
        'enum_config' => [
            'approval' => 'rfsa-template.approval_boxes',
        ],
        'array_enum_config' => [
            'attachment_types' => 'rfsa-template.attachment_boxes',
        ],
        'rules' => [
            'rfsa_number' => 'required|string|max:50',
            'revision' => 'required|string|max:20',
            'date' => 'required|date',
            'project_title' => 'required|string|max:255',
            'engineer' => 'nullable|string|max:255',
            'contract_no' => 'nullable|string|max:255',
            'contractor' => 'nullable|string|max:255',
            'subcontractor' => 'nullable|string|max:255',
            'specification_ref' => 'nullable|string|max:255',
            'job_description' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'other_attachments' => 'nullable|string|max:255',
            'engineer_response' => 'nullable|string',
        ],
    ],

    'mir' => [
        'label' => 'MIR',
        'names' => ['en' => 'MIR', 'ar' => 'طلب فحص المواد'],
        'model' => Mir::class,
        'number_field' => 'mir_number',
        'prefix' => 'MIR',
        'template_config' => 'mir-template',
        'eager_load' => [],
        'has_items' => false,
        'approval_field' => null,
        'action_field' => 'engineer_approval_comments',
        'action_fields' => ['engineer_approval_comments'],
        'rules' => [
            'mir_number' => 'required|string|max:50',
            'revision' => 'required|string|max:20',
            'date' => 'required|date',
            'project_title' => 'required|string|max:255',
            'engineer' => 'nullable|string|max:255',
            'contract_no' => 'nullable|string|max:255',
            'contractor' => 'nullable|string|max:255',
            'material_description' => 'nullable|string',
            'material_used_for' => 'nullable|string',
            'approved_transmittal_no' => 'nullable|string|max:255',
            'specification_reference' => 'nullable|string|max:255',
            'tender_drawing_no' => 'nullable|string|max:255',
            'approved_shop_drawing_no' => 'nullable|string|max:255',
            'item_total_qty_required' => 'nullable|string|max:255',
            'preset_qty_delivered' => 'nullable|string|max:255',
            'previous_qty_delivered' => 'nullable|string|max:255',
            'total_qty_delivered_to_date' => 'nullable|string|max:255',
            'attachment_reference' => 'nullable|string|max:255',
            'test_mill_certificates' => 'nullable|string|max:255',
            'copy_of_packing_list' => 'nullable|string|max:255',
            'copy_of_purchase_order' => 'nullable|string|max:255',
            'copy_of_invoice_customs' => 'nullable|string|max:255',
            'other' => 'nullable|string|max:255',
            'inspection_location' => 'nullable|string|max:255',
            'inspection_date' => 'nullable|date',
            'engineer_approval_comments' => 'nullable|string',
        ],
    ],

];
