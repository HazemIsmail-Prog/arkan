<?php

// Canonical schema for dr (Contractor's Daily Report) submittals.
return [
    'meta' => [
        'type' => 'dr',
        'label' => 'DR',
        'prefix' => 'DR',
        'number_field' => 'dr_number',
        'has_items' => true,
        'approval_field' => null,
        'action_field' => null,
        'action_fields' => [],
        'revisionable' => false,
        'eager_load' => [
            'creator',
            'actioner',
        ],
    ],
    'fields' => [
        'dr_number' => [
            'label' => [
                'en' => 'DR Number',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => true,
            'default' => '',
            'request_key' => 'dr_number',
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
                'en' => 'Contract No.',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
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
        'shift' => [
            'label' => [
                'en' => 'Shift',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'shift',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'shift',
            ],
            'validation' => [
                'string',
                'max:255',
            ],
        ],
        'day' => [
            'label' => [
                'en' => 'Day',
            ],
            'context' => 'entry',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'day',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'day',
            ],
            'validation' => [],
            'options' => [
                'sat' => 'Sat.',
                'sun' => 'Sun.',
                'mon' => 'Mon.',
                'tue' => 'Tue.',
                'wed' => 'Wed.',
                'thu' => 'Thu.',
                'fri' => 'Fri.',
            ],
        ],
        'temperature' => [
            'label' => [
                'en' => 'Temperature °C',
            ],
            'context' => 'entry',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'temperature',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'temperature',
            ],
            'validation' => [],
            'options' => [
                'zero' => '0°C',
                'zero_thirty' => '0°C - 30°C',
                'thirty_forty' => '30°C - 40°C',
                'forty_fifty' => '40°C - 50°C',
                'fifty_plus' => '50°C - up',
            ],
        ],
        'weather' => [
            'label' => [
                'en' => 'Weather',
            ],
            'context' => 'entry',
            'input_type' => 'multiselect',
            'required' => false,
            'default' => [],
            'request_key' => 'weather',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'weather',
            ],
            'validation' => [],
            'options' => [
                'bright_sun' => 'Bright Sun',
                'clear' => 'Clear',
                'overcast' => 'Overcast',
                'rain' => 'Rain',
                'dust' => 'Dust',
            ],
        ],
        'wind' => [
            'label' => [
                'en' => 'Wind',
            ],
            'context' => 'entry',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'wind',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'wind',
            ],
            'validation' => [],
            'options' => [
                'still' => 'Still',
                'moderate' => 'Moderate',
                'high' => 'High',
            ],
        ],
        'humidity' => [
            'label' => [
                'en' => 'Humidity',
            ],
            'context' => 'entry',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'humidity',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'humidity',
            ],
            'validation' => [],
            'options' => [
                'dry' => 'Dry',
                'moderate' => 'Moderate',
                'humid' => 'Humid',
            ],
        ],
        'sea' => [
            'label' => [
                'en' => 'Sea',
            ],
            'context' => 'entry',
            'input_type' => 'select',
            'required' => false,
            'default' => null,
            'request_key' => 'sea',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'sea',
            ],
            'validation' => [],
            'options' => [
                'still' => 'Still',
                'moderate' => 'Moderate',
                'high' => 'High',
            ],
        ],
    ],
    'items' => [
        'context' => 'mixed',
        'input_type' => 'repeater',
        'required' => false,
        'max' => 52,
        'group_field' => 'group',
        'groups' => [
            'staff' => [
                'label' => [
                    'en' => "Main Contractor's Staff",
                ],
                'max' => 26,
                'fields' => [
                    'profession',
                    'no',
                ],
            ],
            'labour' => [
                'label' => [
                    'en' => "Main Contractor's Labour",
                ],
                'max' => 26,
                'fields' => [
                    'profession',
                    'no',
                    'description',
                    'description_no',
                ],
            ],
        ],
        'totals' => [
            'staff_total' => [
                'group' => 'staff',
                'fields' => [
                    'no',
                ],
            ],
            'labour_total' => [
                'group' => 'labour',
                'fields' => [
                    'no',
                    'description_no',
                ],
            ],
        ],
        'fields' => [
            'group' => [
                'label' => [
                    'en' => 'Group',
                ],
                'context' => 'system',
                'input_type' => 'text',
                'required' => true,
                'default' => 'staff',
                'request_key' => 'group',
                'validation' => [
                    'string',
                    'in:staff,labour',
                ],
            ],
            'profession' => [
                'label' => [
                    'en' => 'Profession/Trade',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'profession',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'no' => [
                'label' => [
                    'en' => 'No.',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'no',
                'validation' => [
                    'integer',
                    'min:0',
                ],
            ],
            'description' => [
                'label' => [
                    'en' => 'Description',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'description',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'description_no' => [
                'label' => [
                    'en' => 'Description No.',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'description_no',
                'validation' => [
                    'integer',
                    'min:0',
                ],
            ],
        ],
    ],
    'pdf' => [
        'template' => public_path('templates/DR-baked.pdf'),
        'fields' => [
            'project_title' => [
                'x' => 112.8,
                'y' => 127.0,
                'w' => 440.5,
                'h' => 16.5,
            ],
            'engineer' => [
                'x' => 112.8,
                'y' => 143.5,
                'w' => 268.5,
                'h' => 15.6,
            ],
            'contract_no' => [
                'x' => 454.5,
                'y' => 143.5,
                'w' => 98.8,
                'h' => 15.6,
            ],
            'contractor' => [
                'x' => 112.8,
                'y' => 159.1,
                'w' => 268.5,
                'h' => 15.6,
            ],
            'dr_number' => [
                'x' => 454.5,
                'y' => 159.1,
                'w' => 98.8,
                'h' => 15.6,
            ],
            'shift' => [
                'x' => 112.8,
                'y' => 174.7,
                'w' => 268.5,
                'h' => 15.7,
            ],
            'date_day' => [
                'x' => 471.2,
                'y' => 177.4,
                'w' => 10.3,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_month' => [
                'x' => 494.5,
                'y' => 177.4,
                'w' => 10.3,
                'h' => 9.3,
                'fill' => true,
            ],
            'date_year' => [
                'x' => 517.5,
                'y' => 177.4,
                'w' => 19.3,
                'h' => 9.3,
                'fill' => true,
            ],
            'staff_total' => [
                'x' => 149.5,
                'y' => 730.9,
                'w' => 55.0,
                'h' => 14.8,
            ],
            'labour_total' => [
                'x' => 506.5,
                'y' => 730.9,
                'w' => 46.8,
                'h' => 14.8,
            ],
        ],
        'day_boxes' => [
            'sat' => ['x' => 120.98, 'y' => 197.34, 'w' => 11.04, 'h' => 11.04],
            'sun' => ['x' => 180.78, 'y' => 197.34, 'w' => 11.04, 'h' => 11.04],
            'mon' => ['x' => 243.34, 'y' => 197.34, 'w' => 11.04, 'h' => 11.04],
            'tue' => ['x' => 300.38, 'y' => 197.34, 'w' => 11.04, 'h' => 11.04],
            'wed' => ['x' => 365.70, 'y' => 197.34, 'w' => 11.04, 'h' => 11.04],
            'thu' => ['x' => 427.34, 'y' => 197.34, 'w' => 11.04, 'h' => 11.04],
            'fri' => ['x' => 490.82, 'y' => 197.34, 'w' => 11.04, 'h' => 11.04],
        ],
        'temperature_boxes' => [
            'zero' => ['x' => 120.98, 'y' => 212.06, 'w' => 11.04, 'h' => 11.04],
            'zero_thirty' => ['x' => 180.78, 'y' => 212.06, 'w' => 11.04, 'h' => 11.04],
            'thirty_forty' => ['x' => 243.34, 'y' => 212.06, 'w' => 11.04, 'h' => 11.04],
            'forty_fifty' => ['x' => 300.38, 'y' => 212.06, 'w' => 11.04, 'h' => 11.04],
            'fifty_plus' => ['x' => 365.70, 'y' => 212.06, 'w' => 11.04, 'h' => 11.04],
        ],
        'weather_boxes' => [
            'bright_sun' => ['x' => 120.98, 'y' => 227.70, 'w' => 11.04, 'h' => 11.04],
            'clear' => ['x' => 180.78, 'y' => 227.70, 'w' => 11.04, 'h' => 11.04],
            'overcast' => ['x' => 243.34, 'y' => 227.70, 'w' => 11.04, 'h' => 11.04],
            'rain' => ['x' => 300.38, 'y' => 227.70, 'w' => 11.04, 'h' => 11.04],
            'dust' => ['x' => 365.70, 'y' => 227.70, 'w' => 11.04, 'h' => 11.04],
        ],
        'wind_boxes' => [
            'still' => ['x' => 120.98, 'y' => 243.34, 'w' => 11.04, 'h' => 11.04],
            'moderate' => ['x' => 180.78, 'y' => 243.34, 'w' => 11.04, 'h' => 11.04],
            'high' => ['x' => 243.34, 'y' => 243.34, 'w' => 11.04, 'h' => 11.04],
        ],
        'humidity_boxes' => [
            'dry' => ['x' => 120.98, 'y' => 258.98, 'w' => 11.04, 'h' => 11.04],
            'moderate' => ['x' => 180.78, 'y' => 258.98, 'w' => 11.04, 'h' => 11.04],
            'humid' => ['x' => 243.34, 'y' => 258.98, 'w' => 11.04, 'h' => 11.04],
        ],
        'sea_boxes' => [
            'still' => ['x' => 120.98, 'y' => 274.62, 'w' => 11.04, 'h' => 11.04],
            'moderate' => ['x' => 180.78, 'y' => 274.62, 'w' => 11.04, 'h' => 11.04],
            'high' => ['x' => 243.34, 'y' => 274.62, 'w' => 11.04, 'h' => 11.04],
        ],
        'staff_row_columns' => [
            'profession' => [
                'x' => 37.0,
                'w' => 110.6,
            ],
            'no' => [
                'x' => 149.5,
                'w' => 55.0,
            ],
        ],
        'labour_row_columns' => [
            'profession' => [
                'x' => 211.5,
                'w' => 113.5,
            ],
            'no' => [
                'x' => 326.5,
                'w' => 54.5,
            ],
            'description' => [
                'x' => 382.5,
                'w' => 123.0,
            ],
            'description_no' => [
                'x' => 506.5,
                'w' => 46.8,
            ],
        ],
        'row_h' => 15.7,
        'staff_row_y' => [
            323.8,
            339.5,
            355.1,
            370.8,
            386.4,
            402.0,
            417.7,
            433.3,
            449.0,
            464.6,
            480.2,
            495.9,
            511.5,
            527.2,
            542.8,
            558.4,
            574.1,
            589.7,
            605.4,
            621.0,
            636.6,
            652.3,
            667.9,
            683.6,
            699.2,
            714.8,
        ],
        'labour_row_y' => [
            323.8,
            339.5,
            355.1,
            370.8,
            386.4,
            402.0,
            417.7,
            433.3,
            449.0,
            464.6,
            480.2,
            495.9,
            511.5,
            527.2,
            542.8,
            558.4,
            574.1,
            589.7,
            605.4,
            621.0,
            636.6,
            652.3,
            667.9,
            683.6,
            699.2,
            714.8,
        ],
        'field_groups' => [
            'fields',
        ],
        'value_map' => [
            'project_title' => 'project_title',
            'engineer' => 'engineer',
            'contract_no' => 'contract_no',
            'contractor' => 'contractor',
            'dr_number' => 'dr_number',
            'shift' => 'shift',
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
            'staff_total' => 'staff_total',
            'labour_total' => 'labour_total',
        ],
        'centered' => [
            'dr_number',
            'date_day',
            'date_month',
            'date_year',
            'staff_total',
            'labour_total',
        ],
        'small_font' => [
            'project_title',
        ],
        'small_font_size' => 8,
        'font_size' => 9,
        'comments_attribute' => null,
        'marks' => [
            [
                'boxes' => 'day_boxes',
                'attribute' => 'day',
            ],
            [
                'boxes' => 'temperature_boxes',
                'attribute' => 'temperature',
            ],
            [
                'boxes' => 'weather_boxes',
                'attribute' => 'weather',
                'multiple' => true,
            ],
            [
                'boxes' => 'wind_boxes',
                'attribute' => 'wind',
            ],
            [
                'boxes' => 'humidity_boxes',
                'attribute' => 'humidity',
            ],
            [
                'boxes' => 'sea_boxes',
                'attribute' => 'sea',
            ],
        ],
        'images' => [],
        'rows' => [
            'relation' => 'items',
            'height' => 'row_h',
            'font_size' => 8,
            'blocks' => [
                'staff' => [
                    'group' => 'staff',
                    'group_field' => 'group',
                    'columns' => 'staff_row_columns',
                    'y' => 'staff_row_y',
                    'max' => 26,
                    'centered' => [
                        'no',
                    ],
                ],
                'labour' => [
                    'group' => 'labour',
                    'group_field' => 'group',
                    'columns' => 'labour_row_columns',
                    'y' => 'labour_row_y',
                    'max' => 26,
                    'centered' => [
                        'no',
                        'description_no',
                    ],
                ],
            ],
        ],
    ],
];
