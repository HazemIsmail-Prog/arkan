<?php

return [

    /*
    |--------------------------------------------------------------------------
    | IR PDF Template
    |--------------------------------------------------------------------------
    |
    | Geometry of the blank AcroForm template used to render IR documents.
    | IR-baked.pdf is a parser-compatible rewrite of IR.pdf: its compressed
    | cross-reference streams are expanded for FPDI, the two TR header logos
    | are baked into the page content, and all 44 AcroForm widgets remain
    | untouched so sample values are not rendered.
    | All coordinates are in points, measured from the top-left of the page.
    |
    */

    'template' => public_path('templates/IR-baked.pdf'),

    /*
    | Header fields: [x, y, width, height].
    */
    'fields' => [
        'project_title' => ['x' => 121.6, 'y' => 127.8, 'w' => 436.2, 'h' => 18.8],
        'engineer'      => ['x' => 121.6, 'y' => 147.7, 'w' => 225.1, 'h' => 18.7],
        'contract_no'   => ['x' => 433.4, 'y' => 147.7, 'w' => 124.4, 'h' => 18.7],
        'contractor'    => ['x' => 121.6, 'y' => 167.5, 'w' => 225.1, 'h' => 18.7],
        'ir_number'     => ['x' => 433.4, 'y' => 167.5, 'w' => 124.4, 'h' => 18.7],
        'revision'      => ['x' => 121.6, 'y' => 187.3, 'w' => 225.1, 'h' => 21.6],
        'date_day'      => ['x' => 441.0, 'y' => 191.6, 'w' => 25.7, 'h' => 11.6],
        'date_month'    => ['x' => 475.9, 'y' => 191.6, 'w' => 25.0, 'h' => 11.6],
        'date_year'     => ['x' => 509.9, 'y' => 191.8, 'w' => 40.1, 'h' => 11.5],
    ],

    /*
    | Inspection detail fields: [x, y, width, height].
    */
    'inspection_fields' => [
        'inspection_time_hour'   => ['x' => 245.9, 'y' => 232.2, 'w' => 59.5, 'h' => 11.5],
        'inspection_time_minute' => ['x' => 308.2, 'y' => 232.2, 'w' => 80.5, 'h' => 11.5],
        'inspection_date_day'    => ['x' => 433.8, 'y' => 229.3, 'w' => 23.0, 'h' => 11.5],
        'inspection_date_month'  => ['x' => 465.6, 'y' => 229.3, 'w' => 23.0, 'h' => 11.5],
        'inspection_date_year'   => ['x' => 497.3, 'y' => 229.3, 'w' => 38.4, 'h' => 11.5],
        'description'            => ['x' => 36.4, 'y' => 304.2, 'w' => 520.9, 'h' => 60.5],
        'attachments'            => ['x' => 149.8, 'y' => 365.6, 'w' => 408.1, 'h' => 16.1],
    ],

    /*
    | Coordination IR number fields: [x, y, width, height].
    */
    'coordination_fields' => [
        'ir_no_electrical'      => ['x' => 93.0, 'y' => 416.8, 'w' => 112.2, 'h' => 13.3],
        'ir_no_ff_ph'           => ['x' => 268.7, 'y' => 416.8, 'w' => 112.2, 'h' => 13.3],
        'ir_no_hvac'            => ['x' => 444.5, 'y' => 416.8, 'w' => 113.5, 'h' => 13.3],
        'ir_no_special_roofing' => ['x' => 93.0, 'y' => 481.9, 'w' => 112.2, 'h' => 13.3],
        'ir_no_other_work'      => ['x' => 268.7, 'y' => 481.9, 'w' => 112.2, 'h' => 13.3],
    ],

    /*
    | Approval checkbox rectangles: [x, y, width, height].
    */
    'approval_boxes' => [
        'approved'          => ['x' => 157.4, 'y' => 713.9, 'w' => 11.1, 'h' => 10.9],
        'not_approved'      => ['x' => 294.0, 'y' => 713.9, 'w' => 10.9, 'h' => 10.9],
        'approved_as_noted' => ['x' => 430.6, 'y' => 713.9, 'w' => 10.9, 'h' => 10.9],
    ],

    /*
    | Engineer comments box: [x, y, width, height].
    */
    'comments' => [37.2, 623.5, 520.0, 87.3],

    /*
    |--------------------------------------------------------------------------
    | Generic renderer declaration
    |--------------------------------------------------------------------------
    */

    'field_groups' => ['fields', 'inspection_fields', 'coordination_fields'],

    'value_map' => [
        'project_title'          => 'project_title',
        'engineer'               => 'engineer',
        'contract_no'            => 'contract_no',
        'contractor'             => 'contractor',
        'ir_number'              => 'ir_number',
        'revision'               => 'revision',
        'date_day'               => ['date', 'd'],
        'date_month'             => ['date', 'm'],
        'date_year'              => ['date', 'Y'],
        'inspection_time_hour'   => 'inspection_time_hour',
        'inspection_time_minute' => 'inspection_time_minute',
        'inspection_date_day'    => ['inspection_date', 'd'],
        'inspection_date_month'  => ['inspection_date', 'm'],
        'inspection_date_year'   => ['inspection_date', 'Y'],
        'description'            => 'description',
        'attachments'            => 'attachment_reference',
        'ir_no_electrical'       => 'ir_no_electrical',
        'ir_no_ff_ph'            => 'ir_no_ff_ph',
        'ir_no_hvac'             => 'ir_no_hvac',
        'ir_no_special_roofing'  => 'ir_no_special_roofing',
        'ir_no_other_work'       => 'ir_no_other_work',
    ],

    'centered' => [
        'ir_number',
        'date_day', 'date_month', 'date_year',
        'inspection_time_hour', 'inspection_time_minute',
        'inspection_date_day', 'inspection_date_month', 'inspection_date_year',
        'ir_no_electrical', 'ir_no_ff_ph', 'ir_no_hvac',
        'ir_no_special_roofing', 'ir_no_other_work',
    ],

    'small_font' => ['description'],

    'comments_attribute' => 'engineer_comments',

    'marks' => [
        ['boxes' => 'approval_boxes', 'attribute' => 'approval'],
    ],

];
