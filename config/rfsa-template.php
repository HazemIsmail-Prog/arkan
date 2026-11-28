<?php

return [

    /*
    |--------------------------------------------------------------------------
    | RFSA PDF Template
    |--------------------------------------------------------------------------
    |
    | RFSA-baked.pdf is a parser-compatible rewrite of RFSA.pdf: compressed
    | cross-reference streams are expanded for FPDI, the two TR header logos
    | are baked into the page content, and all 42 AcroForm widgets remain
    | untouched so sample values are not rendered.
    | All coordinates are in points, measured from the top-left of the page.
    |
    */

    'template' => public_path('templates/RFSA-baked.pdf'),

    /*
    | Header fields: [x, y, width, height].
    */
    'fields' => [
        'project_title' => ['x' => 122.2, 'y' => 127.8, 'w' => 436.2, 'h' => 21.6],
        'engineer'      => ['x' => 122.2, 'y' => 150.5, 'w' => 225.1, 'h' => 21.4],
        'contract_no'   => ['x' => 434.0, 'y' => 150.5, 'w' => 124.4, 'h' => 21.4],
        'contractor'    => ['x' => 122.2, 'y' => 173.0, 'w' => 225.1, 'h' => 21.6],
        'rfsa_number'   => ['x' => 434.0, 'y' => 173.0, 'w' => 124.4, 'h' => 21.6],
        'revision'      => ['x' => 122.2, 'y' => 195.7, 'w' => 225.1, 'h' => 21.6],
        'date_day'      => ['x' => 441.6, 'y' => 199.8, 'w' => 25.7, 'h' => 11.6],
        'date_month'    => ['x' => 476.5, 'y' => 199.8, 'w' => 25.0, 'h' => 11.6],
        'date_year'     => ['x' => 510.5, 'y' => 199.9, 'w' => 40.1, 'h' => 11.6],
    ],

    /*
    | Sub-contractor details: [x, y, width, height].
    */
    'detail_fields' => [
        'subcontractor'     => ['x' => 150.4, 'y' => 258.1, 'w' => 141.2, 'h' => 16.1],
        'specification_ref' => ['x' => 406.4, 'y' => 258.1, 'w' => 152.1, 'h' => 16.1],
        'job_description'   => ['x' => 150.4, 'y' => 275.1, 'w' => 408.1, 'h' => 16.0],
        'address'           => ['x' => 151.0, 'y' => 292.7, 'w' => 406.9, 'h' => 38.1],
        'other_attachments' => ['x' => 438.1, 'y' => 380.2, 'w' => 109.7, 'h' => 11.7],
    ],

    /*
    | Attachment type checkboxes: [x, y, width, height].
    */
    'attachment_boxes' => [
        'commercial_register' => ['x' => 44.6, 'y' => 359.6, 'w' => 11.1, 'h' => 10.9],
        'base_contract'       => ['x' => 215.9, 'y' => 359.6, 'w' => 10.9, 'h' => 10.9],
        'experience'          => ['x' => 391.2, 'y' => 359.6, 'w' => 10.9, 'h' => 10.9],
        'financial_status'    => ['x' => 44.6, 'y' => 382.2, 'w' => 11.1, 'h' => 10.9],
        'current_work'        => ['x' => 215.9, 'y' => 382.2, 'w' => 10.9, 'h' => 10.9],
        'others'              => ['x' => 391.2, 'y' => 382.2, 'w' => 10.9, 'h' => 10.9],
    ],

    /*
    | Engineer/Representative action checkboxes: [x, y, width, height].
    */
    'approval_boxes' => [
        'approved'                   => ['x' => 44.6, 'y' => 484.3, 'w' => 11.1, 'h' => 10.9],
        'approved_as_noted'          => ['x' => 215.9, 'y' => 484.3, 'w' => 10.9, 'h' => 10.9],
        'approved_as_noted_resubmit' => ['x' => 391.2, 'y' => 484.3, 'w' => 10.9, 'h' => 10.9],
        'information_required'       => ['x' => 44.6, 'y' => 506.9, 'w' => 11.1, 'h' => 10.9],
        'for_information'            => ['x' => 215.9, 'y' => 506.9, 'w' => 10.9, 'h' => 10.9],
        'not_approved'               => ['x' => 391.2, 'y' => 506.9, 'w' => 10.9, 'h' => 10.9],
    ],

    /*
    | Engineer's representative response box: [x, y, width, height].
    */
    'comments' => [38.8, 538.5, 519.1, 183.5],

    /*
    |--------------------------------------------------------------------------
    | Generic renderer declaration
    |--------------------------------------------------------------------------
    */

    'field_groups' => ['fields', 'detail_fields'],

    'value_map' => [
        'project_title'     => 'project_title',
        'engineer'          => 'engineer',
        'contract_no'       => 'contract_no',
        'contractor'        => 'contractor',
        'rfsa_number'       => 'rfsa_number',
        'revision'          => 'revision',
        'date_day'          => ['date', 'd'],
        'date_month'        => ['date', 'm'],
        'date_year'         => ['date', 'Y'],
        'subcontractor'     => 'subcontractor',
        'specification_ref' => 'specification_ref',
        'job_description'   => 'job_description',
        'address'           => 'address',
        'other_attachments' => 'other_attachments',
    ],

    'centered' => ['rfsa_number', 'revision', 'date_day', 'date_month', 'date_year'],

    'small_font' => ['address'],

    'comments_attribute' => 'engineer_response',

    'marks' => [
        ['boxes' => 'attachment_boxes', 'attribute' => 'attachment_types', 'multiple' => true],
        ['boxes' => 'approval_boxes', 'attribute' => 'approval'],
    ],

];
