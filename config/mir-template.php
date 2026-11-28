<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MIR PDF Template
    |--------------------------------------------------------------------------
    |
    | MIR-baked.pdf is a parser-compatible rewrite of MIR.pdf: compressed
    | cross-reference streams are expanded for FPDI, the two TR header logos
    | are baked into the page content, and all 45 AcroForm widgets remain
    | untouched so sample values are not rendered.
    | All coordinates are in points, measured from the top-left of the page.
    |
    */

    'template' => public_path('templates/MIR-baked.pdf'),

    /*
    | Header fields: [x, y, width, height].
    */
    'fields' => [
        'project_title' => ['x' => 122.2, 'y' => 127.8, 'w' => 436.2, 'h' => 21.6],
        'engineer'      => ['x' => 122.2, 'y' => 150.5, 'w' => 225.1, 'h' => 21.4],
        'contract_no'   => ['x' => 434.0, 'y' => 150.5, 'w' => 124.4, 'h' => 21.4],
        'contractor'    => ['x' => 122.2, 'y' => 173.0, 'w' => 225.1, 'h' => 21.6],
        'mir_number'    => ['x' => 434.0, 'y' => 173.0, 'w' => 124.4, 'h' => 21.6],
        'revision'      => ['x' => 122.2, 'y' => 195.7, 'w' => 225.1, 'h' => 21.6],
        'date_day'      => ['x' => 441.6, 'y' => 196.4, 'w' => 25.7, 'h' => 15.0],
        'date_month'    => ['x' => 476.5, 'y' => 196.4, 'w' => 25.0, 'h' => 15.0],
        'date_year'     => ['x' => 510.5, 'y' => 196.5, 'w' => 40.1, 'h' => 15.0],
    ],

    /*
    | Inspection detail fields: [x, y, width, height].
    */
    'detail_fields' => [
        'material_description'        => ['x' => 38.1, 'y' => 264.4, 'w' => 519.8, 'h' => 60.5],
        'material_used_for'           => ['x' => 38.5, 'y' => 332.2, 'w' => 519.4, 'h' => 49.5],
        'approved_transmittal_no'     => ['x' => 150.4, 'y' => 388.5, 'w' => 141.2, 'h' => 16.0],
        'specification_reference'     => ['x' => 406.4, 'y' => 388.5, 'w' => 152.1, 'h' => 16.0],
        'tender_drawing_no'           => ['x' => 150.4, 'y' => 405.5, 'w' => 141.2, 'h' => 16.0],
        'approved_shop_drawing_no'    => ['x' => 406.4, 'y' => 405.5, 'w' => 152.1, 'h' => 16.0],
        'item_total_qty_required'     => ['x' => 150.4, 'y' => 422.5, 'w' => 408.1, 'h' => 15.8],
        'preset_qty_delivered'        => ['x' => 150.4, 'y' => 439.3, 'w' => 141.2, 'h' => 16.1],
        'previous_qty_delivered'      => ['x' => 406.4, 'y' => 439.3, 'w' => 152.1, 'h' => 16.1],
        'total_qty_delivered_to_date' => ['x' => 150.4, 'y' => 456.3, 'w' => 408.1, 'h' => 16.1],
        'attachments'                 => ['x' => 150.4, 'y' => 473.4, 'w' => 141.2, 'h' => 16.1],
        'test_mill_certificates'      => ['x' => 406.4, 'y' => 473.4, 'w' => 152.1, 'h' => 16.1],
        'copy_of_packing_list'        => ['x' => 150.4, 'y' => 490.4, 'w' => 141.2, 'h' => 16.0],
        'copy_of_purchase_order'      => ['x' => 406.4, 'y' => 490.4, 'w' => 152.1, 'h' => 16.0],
        'copy_of_invoice_customs'     => ['x' => 150.7, 'y' => 507.7, 'w' => 140.5, 'h' => 27.0],
        'other'                       => ['x' => 406.8, 'y' => 507.7, 'w' => 151.3, 'h' => 27.0],
        'inspection_location'         => ['x' => 150.5, 'y' => 535.8, 'w' => 141.0, 'h' => 21.6],
        'inspection_date_day'         => ['x' => 420.8, 'y' => 535.2, 'w' => 29.0, 'h' => 15.0],
        'inspection_date_month'       => ['x' => 460.0, 'y' => 535.2, 'w' => 28.4, 'h' => 15.0],
        'inspection_date_year'        => ['x' => 498.6, 'y' => 535.2, 'w' => 45.5, 'h' => 15.0],
    ],

    /*
    | Engineer's representative approval/comments box: [x, y, width, height].
    */
    'comments' => [37.9, 639.5, 520.0, 99.6],

    /*
    |--------------------------------------------------------------------------
    | Generic renderer declaration
    |--------------------------------------------------------------------------
    */

    'field_groups' => ['fields', 'detail_fields'],

    'value_map' => [
        'project_title'                => 'project_title',
        'engineer'                     => 'engineer',
        'contract_no'                  => 'contract_no',
        'contractor'                   => 'contractor',
        'mir_number'                   => 'mir_number',
        'revision'                     => 'revision',
        'date_day'                     => ['date', 'd'],
        'date_month'                   => ['date', 'm'],
        'date_year'                    => ['date', 'Y'],
        'material_description'         => 'material_description',
        'material_used_for'            => 'material_used_for',
        'approved_transmittal_no'      => 'approved_transmittal_no',
        'specification_reference'      => 'specification_reference',
        'tender_drawing_no'            => 'tender_drawing_no',
        'approved_shop_drawing_no'     => 'approved_shop_drawing_no',
        'item_total_qty_required'      => 'item_total_qty_required',
        'preset_qty_delivered'         => 'preset_qty_delivered',
        'previous_qty_delivered'       => 'previous_qty_delivered',
        'total_qty_delivered_to_date'  => 'total_qty_delivered_to_date',
        'attachments'                  => 'attachment_reference',
        'test_mill_certificates'       => 'test_mill_certificates',
        'copy_of_packing_list'         => 'copy_of_packing_list',
        'copy_of_purchase_order'       => 'copy_of_purchase_order',
        'copy_of_invoice_customs'      => 'copy_of_invoice_customs',
        'other'                        => 'other',
        'inspection_location'          => 'inspection_location',
        'inspection_date_day'          => ['inspection_date', 'd'],
        'inspection_date_month'        => ['inspection_date', 'm'],
        'inspection_date_year'         => ['inspection_date', 'Y'],
    ],

    'centered' => [
        'mir_number', 'revision',
        'date_day', 'date_month', 'date_year',
        'inspection_date_day', 'inspection_date_month', 'inspection_date_year',
    ],

    'small_font' => ['material_description', 'material_used_for'],

    'comments_attribute' => 'engineer_approval_comments',

    'marks' => [],

];
