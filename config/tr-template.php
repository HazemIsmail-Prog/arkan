<?php

return [

    /*
    |--------------------------------------------------------------------------
    | TR PDF Template
    |--------------------------------------------------------------------------
    |
    | Geometry of the blank AcroForm template used to render TR documents.
    | TR-baked.pdf has the non-widget annotations (header logos and the
    | "Consultant" label) flattened into page content; AcroForm widgets remain
    | untouched so their sample values are not rendered.
    | All coordinates are in points, measured from the top-left of the page.
    |
    */

    'template' => public_path('templates/TR-baked.pdf'),

    /*
    | Header fields: [x, y, width, height].
    */
    'fields' => [
        'project_title' => ['x' => 122.2, 'y' => 127.8, 'w' => 436.2, 'h' => 21.6],
        'engineer'      => ['x' => 122.2, 'y' => 150.5, 'w' => 225.1, 'h' => 21.4],
        'contract_no'   => ['x' => 434.0, 'y' => 150.5, 'w' => 124.4, 'h' => 21.4],
        'contractor'    => ['x' => 122.2, 'y' => 173.0, 'w' => 225.1, 'h' => 21.6],
        'tr_number'     => ['x' => 434.0, 'y' => 173.0, 'w' => 124.4, 'h' => 21.6],
        'revision'      => ['x' => 122.2, 'y' => 195.7, 'w' => 225.1, 'h' => 21.6],
        'date_day'      => ['x' => 441.6, 'y' => 199.8, 'w' => 25.7, 'h' => 11.6],
        'date_month'    => ['x' => 476.5, 'y' => 199.8, 'w' => 25.0, 'h' => 11.6],
        'date_year'     => ['x' => 510.5, 'y' => 199.9, 'w' => 40.1, 'h' => 11.6],
    ],

    /*
    | Item table columns: [x, width].
    */
    'row_columns' => [
        'qty'           => ['x' => 37.0, 'w' => 29.7],
        'reference'     => ['x' => 68.2, 'w' => 118.3],
        'item_seq'      => ['x' => 187.9, 'w' => 38.3],
        'description'   => ['x' => 227.6, 'w' => 212.4],
        'type'          => ['x' => 441.5, 'w' => 29.7],
        'submitted_for' => ['x' => 472.7, 'w' => 55.2],
        'action'        => ['x' => 529.3, 'w' => 29.2],
    ],

    'row_y' => [274.9, 291.9, 309.0, 325.9, 342.9, 360.0, 377.0],

    'row_h' => 16.0,

    /*
    | Engineer approval comments box: [x, y, width, height].
    */
    'comments' => [37.9, 589.5, 520.0, 132.5],

    /*
    | Legend option maps (code => label). Also consumed by the web form.
    */
    'options' => [
        'type' => [
            'SD' => 'Shop Drawings',
            'TS' => 'Test Report',
            'CT' => 'Certificates',
            'MC' => 'Mock-up',
            'SM' => 'Sample',
            'RM' => 'Re-Measurement',
            'OT' => 'Other',
            'MD' => "Manufacturer's Data",
            'GT' => 'Guarantee',
            'VT' => 'Variation',
            'SC' => 'Structural Calculations',
            'AB' => 'As Built',
        ],
        'submitted_for' => [
            '1' => 'Approval',
            '2' => 'Your Information',
        ],
        'action' => [
            'A'  => 'Approved',
            'B'  => 'Approved as Noted',
            'BR' => 'Approved as noted, Resubmit',
            'C'  => 'Not Approved',
            'DR' => 'Information Required',
            'D'  => 'For Information Only',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Generic renderer declaration
    |--------------------------------------------------------------------------
    |
    | field_groups : config keys to draw, in order.
    | value_map    : PDF field key => model attribute, or [attribute, d|m|Y]
    |               for a date component.
    | centered     : field keys drawn centre-aligned.
    | small_font   : field keys drawn at small_font_size instead of font_size.
    |
    */

    'field_groups' => ['fields'],

    'value_map' => [
        'project_title' => 'project_title',
        'engineer'      => 'consultant',
        'contract_no'   => 'contract_no',
        'contractor'    => 'contractor',
        'tr_number'     => 'tr_number',
        'revision'      => 'revision',
        'date_day'      => ['date', 'd'],
        'date_month'    => ['date', 'm'],
        'date_year'     => ['date', 'Y'],
    ],

    'centered' => ['tr_number', 'date_day', 'date_month', 'date_year'],

    'small_font' => [],

    'comments_attribute' => 'engineer_approval_comments',

    'marks' => [],

    'rows' => [
        'relation' => 'items',
        'columns' => 'row_columns',
        'y' => 'row_y',
        'height' => 'row_h',
        'max' => 7,
        'options' => 'options',
        'centered' => ['qty', 'item_seq'],
        'font_size' => 8,
    ],

];
