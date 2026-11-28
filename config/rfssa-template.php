<?php

return [

    /*
    |--------------------------------------------------------------------------
    | RFSSA PDF Template
    |--------------------------------------------------------------------------
    |
    | RFSSA-baked.pdf is a parser-compatible rewrite of RFSSA.pdf: compressed
    | cross-reference streams are expanded for FPDI, the two TR header logos
    | are baked into the page content, the corrupted "Not Approved" label
    | (encoded as a Caesar-shifted string in the source) is corrected, and
    | all 38 AcroForm widgets remain untouched so sample values are not
    | rendered.
    | All coordinates are in points, measured from the top-left of the page.
    |
    */

    'template' => public_path('templates/RFSSA-baked.pdf'),

    /*
    | Header fields: [x, y, width, height].
    */
    'fields' => [
        'project_title' => ['x' => 122.2, 'y' => 127.8, 'w' => 225.1, 'h' => 21.6],
        'contract_no'   => ['x' => 434.0, 'y' => 127.8, 'w' => 124.4, 'h' => 21.6],
        'engineer'      => ['x' => 122.2, 'y' => 150.5, 'w' => 225.1, 'h' => 21.5],
        'rfssa_number'  => ['x' => 434.0, 'y' => 150.5, 'w' => 124.4, 'h' => 21.5],
        'contractor'    => ['x' => 122.2, 'y' => 173.1, 'w' => 225.1, 'h' => 21.6],
        'date_day'      => ['x' => 441.6, 'y' => 172.5, 'w' => 25.7, 'h' => 16.5],
        'date_month'    => ['x' => 476.5, 'y' => 172.5, 'w' => 25.0, 'h' => 16.5],
        'date_year'     => ['x' => 510.5, 'y' => 172.7, 'w' => 40.1, 'h' => 16.4],
    ],

    /*
    | Staff and request detail fields: [x, y, width, height].
    */
    'detail_fields' => [
        'name'                       => ['x' => 150.4, 'y' => 218.4, 'w' => 408.1, 'h' => 16.1],
        'profession'                 => ['x' => 150.4, 'y' => 235.4, 'w' => 408.1, 'h' => 16.1],
        'position_in_document'       => ['x' => 150.4, 'y' => 252.5, 'w' => 141.2, 'h' => 15.9],
        'years_of_experience'        => ['x' => 406.4, 'y' => 252.5, 'w' => 152.1, 'h' => 15.9],
        'commencement_date_day'      => ['x' => 156.2, 'y' => 326.4, 'w' => 30.4, 'h' => 16.4],
        'commencement_date_month'    => ['x' => 197.4, 'y' => 326.4, 'w' => 29.9, 'h' => 16.4],
        'commencement_date_year'     => ['x' => 238.0, 'y' => 326.1, 'w' => 47.7, 'h' => 16.5],
        'contractor_comments'        => ['x' => 38.9, 'y' => 362.4, 'w' => 519.0, 'h' => 93.7],
    ],

    /*
    | KSE membership checkbox rectangles: [x, y, width, height].
    */
    'membership_boxes' => [
        'valid'     => ['x' => 44.6, 'y' => 297.1, 'w' => 11.1, 'h' => 11.0],
        'not_valid' => ['x' => 220.6, 'y' => 297.1, 'w' => 10.9, 'h' => 11.0],
    ],

    /*
    | Engineer/Client action checkbox rectangles: [x, y, width, height].
    */
    'approval_boxes' => [
        'approved'                 => ['x' => 44.6, 'y' => 540.9, 'w' => 11.1, 'h' => 10.9],
        'approved_as_noted'        => ['x' => 148.8, 'y' => 540.9, 'w' => 11.0, 'h' => 10.9],
        'not_approved'             => ['x' => 289.3, 'y' => 541.5, 'w' => 10.5, 'h' => 9.6],
        'incomplete_data_resubmit' => ['x' => 418.3, 'y' => 540.9, 'w' => 10.9, 'h' => 10.9],
    ],

    /*
    | Engineer/Client comments box: [x, y, width, height].
    */
    'comments' => [39.7, 572.4, 518.2, 160.9],

    /*
    |--------------------------------------------------------------------------
    | Generic renderer declaration
    |--------------------------------------------------------------------------
    */

    'field_groups' => ['fields', 'detail_fields'],

    'value_map' => [
        'project_title'              => 'project_title',
        'contract_no'                => 'contract_no',
        'engineer'                   => 'engineer',
        'rfssa_number'               => 'rfssa_number',
        'contractor'                 => 'contractor',
        'date_day'                   => ['date', 'd'],
        'date_month'                 => ['date', 'm'],
        'date_year'                  => ['date', 'Y'],
        'name'                       => 'name',
        'profession'                 => 'profession',
        'position_in_document'       => 'position_in_document',
        'years_of_experience'        => 'years_of_experience',
        'commencement_date_day'      => ['requested_commencement_date', 'd'],
        'commencement_date_month'    => ['requested_commencement_date', 'm'],
        'commencement_date_year'     => ['requested_commencement_date', 'Y'],
        'contractor_comments'        => 'contractor_comments',
    ],

    'centered' => [
        'rfssa_number',
        'date_day', 'date_month', 'date_year',
        'commencement_date_day', 'commencement_date_month', 'commencement_date_year',
    ],

    'small_font' => ['contractor_comments'],

    'comments_attribute' => 'engineer_comments',

    'marks' => [
        ['boxes' => 'membership_boxes', 'attribute' => 'membership_status'],
        ['boxes' => 'approval_boxes', 'attribute' => 'approval'],
    ],

];
