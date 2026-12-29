<?php

// Canonical schema for dr (Contractor's Daily Report) submittals.
// One record fills all five sheets; the generated PDF contains one page per sheet.
return [
    'meta' => [
        'type' => 'dr',
        'label' => 'Contractor\'s Daily Report',
        'prefix' => 'DR',
        'number_field' => 'dr_number',
        'has_items' => true,
        'approval_field' => null,
        'action_field' => null,
        'action_fields' => [
        ],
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
            'validation' => [
            ],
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
        'sub_contractor' => [
            'label' => [
                'en' => 'Sub Contractor',
            ],
            'context' => 'entry',
            'input_type' => 'text',
            'required' => false,
            'default' => '',
            'request_key' => 'sub_contractor',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'sub_contractor',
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
            'validation' => [
            ],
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
            'validation' => [
            ],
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
            'default' => [
            ],
            'request_key' => 'weather',
            'storage' => [
                'kind' => 'template_data',
                'key' => 'weather',
            ],
            'validation' => [
            ],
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
            'validation' => [
            ],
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
            'validation' => [
            ],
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
            'validation' => [
            ],
            'options' => [
                'still' => 'Still',
                'moderate' => 'Moderate',
                'high' => 'High',
            ],
        ],
        'engineer_comments' => [
            'label' => [
                'en' => 'Engineer\'s Representative\'s Comments',
            ],
            'context' => 'entry',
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
    ],
    'items' => [
        'context' => 'mixed',
        'input_type' => 'repeater',
        'required' => false,
        'max' => 273,
        'group_field' => 'group',
        'groups' => [
            'staff' => [
                'label' => [
                    'en' => 'Main Contractor\'s Staff',
                ],
                'max' => 26,
                'fields' => [
                    'profession',
                    'no',
                ],
            ],
            'labour' => [
                'label' => [
                    'en' => 'Main Contractor\'s Labour',
                ],
                'max' => 26,
                'fields' => [
                    'profession',
                    'no',
                    'description',
                    'description_no',
                ],
            ],
            'machinery_left' => [
                'label' => [
                    'en' => 'Main Contractor\'s Equipment & Machinery Used (Left)',
                ],
                'max' => 34,
                'fields' => [
                    'description',
                    'size',
                    'no_on_site',
                    'down_time',
                ],
            ],
            'machinery_right' => [
                'label' => [
                    'en' => 'Main Contractor\'s Equipment & Machinery Used (Right)',
                ],
                'max' => 34,
                'fields' => [
                    'description',
                    'size',
                    'no_on_site',
                    'down_time',
                ],
            ],
            'sub_staff' => [
                'label' => [
                    'en' => 'Sub Contractor\'s Staff',
                ],
                'max' => 31,
                'fields' => [
                    'profession',
                    'no',
                ],
            ],
            'sub_labour' => [
                'label' => [
                    'en' => 'Sub Contractor\'s Labour',
                ],
                'max' => 31,
                'fields' => [
                    'profession',
                    'no',
                    'description',
                    'description_no',
                ],
            ],
            'sub_machinery_left' => [
                'label' => [
                    'en' => 'Sub Contractor\'s Equipment & Machinery Used (Left)',
                ],
                'max' => 31,
                'fields' => [
                    'description',
                    'size',
                    'no_on_site',
                    'down_time',
                ],
            ],
            'sub_machinery_right' => [
                'label' => [
                    'en' => 'Sub Contractor\'s Equipment & Machinery Used (Right)',
                ],
                'max' => 31,
                'fields' => [
                    'description',
                    'size',
                    'no_on_site',
                    'down_time',
                ],
            ],
            'material' => [
                'label' => [
                    'en' => 'Material Delivered to Site',
                ],
                'max' => 9,
                'fields' => [
                    'item_no',
                    'description',
                    'location',
                    'qty',
                    'units',
                    'origin_manufacturer',
                ],
            ],
            'work_in_progress' => [
                'label' => [
                    'en' => 'Work in Progress',
                ],
                'max' => 20,
                'fields' => [
                    'cpm_act_no',
                    'description',
                    'location',
                    'starting_date',
                    'todays_date',
                    'cumulative_percentage',
                    'completion_date',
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
            'sub_staff_total' => [
                'group' => 'sub_staff',
                'fields' => [
                    'no',
                ],
            ],
            'sub_labour_total' => [
                'group' => 'sub_labour',
                'fields' => [
                    'no',
                    'description_no',
                ],
            ],
            'total_available_manpower' => [
                'groups' => [
                    'sub_staff',
                    'sub_labour',
                ],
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
                    'in:staff,labour,machinery_left,machinery_right,sub_staff,sub_labour,sub_machinery_left,sub_machinery_right,material,work_in_progress',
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
            'size' => [
                'label' => [
                    'en' => 'Size',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'size',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'no_on_site' => [
                'label' => [
                    'en' => 'No. on Site',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'no_on_site',
                'validation' => [
                    'integer',
                    'min:0',
                ],
            ],
            'down_time' => [
                'label' => [
                    'en' => 'Down Time',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'down_time',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'item_no' => [
                'label' => [
                    'en' => 'Item No.',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'item_no',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'location' => [
                'label' => [
                    'en' => 'Location',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'location',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'qty' => [
                'label' => [
                    'en' => 'Qty.',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'qty',
                'validation' => [
                    'numeric',
                    'min:0',
                ],
            ],
            'units' => [
                'label' => [
                    'en' => 'Units',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'units',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'origin_manufacturer' => [
                'label' => [
                    'en' => 'Origin/Manufacturer',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'origin_manufacturer',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'cpm_act_no' => [
                'label' => [
                    'en' => 'CPM Act. No.',
                ],
                'context' => 'entry',
                'input_type' => 'text',
                'required' => false,
                'default' => '',
                'request_key' => 'cpm_act_no',
                'validation' => [
                    'string',
                    'max:255',
                ],
            ],
            'starting_date' => [
                'label' => [
                    'en' => 'Starting Date',
                ],
                'context' => 'entry',
                'input_type' => 'date',
                'required' => false,
                'default' => null,
                'request_key' => 'starting_date',
                'validation' => [
                    'date',
                ],
            ],
            'todays_date' => [
                'label' => [
                    'en' => 'Today\'s Date',
                ],
                'context' => 'entry',
                'input_type' => 'date',
                'required' => false,
                'default' => null,
                'request_key' => 'todays_date',
                'validation' => [
                    'date',
                ],
            ],
            'cumulative_percentage' => [
                'label' => [
                    'en' => 'Cumulative % Completed',
                ],
                'context' => 'entry',
                'input_type' => 'number',
                'required' => false,
                'default' => null,
                'request_key' => 'cumulative_percentage',
                'validation' => [
                    'numeric',
                    'min:0',
                    'max:100',
                ],
            ],
            'completion_date' => [
                'label' => [
                    'en' => 'Completion Date',
                ],
                'context' => 'entry',
                'input_type' => 'date',
                'required' => false,
                'default' => null,
                'request_key' => 'completion_date',
                'validation' => [
                    'date',
                ],
            ],
        ],
    ],
    'pdf' => [
        'pages' => [
            [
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
                    'sat' => [
                        'x' => 120.98,
                        'y' => 197.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'sun' => [
                        'x' => 180.78,
                        'y' => 197.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'mon' => [
                        'x' => 243.34,
                        'y' => 197.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'tue' => [
                        'x' => 300.38,
                        'y' => 197.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'wed' => [
                        'x' => 365.7,
                        'y' => 197.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'thu' => [
                        'x' => 427.34,
                        'y' => 197.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'fri' => [
                        'x' => 490.82,
                        'y' => 197.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                ],
                'temperature_boxes' => [
                    'zero' => [
                        'x' => 120.98,
                        'y' => 212.06,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'zero_thirty' => [
                        'x' => 180.78,
                        'y' => 212.06,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'thirty_forty' => [
                        'x' => 243.34,
                        'y' => 212.06,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'forty_fifty' => [
                        'x' => 300.38,
                        'y' => 212.06,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'fifty_plus' => [
                        'x' => 365.7,
                        'y' => 212.06,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                ],
                'weather_boxes' => [
                    'bright_sun' => [
                        'x' => 120.98,
                        'y' => 227.7,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'clear' => [
                        'x' => 180.78,
                        'y' => 227.7,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'overcast' => [
                        'x' => 243.34,
                        'y' => 227.7,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'rain' => [
                        'x' => 300.38,
                        'y' => 227.7,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'dust' => [
                        'x' => 365.7,
                        'y' => 227.7,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                ],
                'wind_boxes' => [
                    'still' => [
                        'x' => 120.98,
                        'y' => 243.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'moderate' => [
                        'x' => 180.78,
                        'y' => 243.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'high' => [
                        'x' => 243.34,
                        'y' => 243.34,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                ],
                'humidity_boxes' => [
                    'dry' => [
                        'x' => 120.98,
                        'y' => 258.98,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'moderate' => [
                        'x' => 180.78,
                        'y' => 258.98,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'humid' => [
                        'x' => 243.34,
                        'y' => 258.98,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                ],
                'sea_boxes' => [
                    'still' => [
                        'x' => 120.98,
                        'y' => 274.62,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'moderate' => [
                        'x' => 180.78,
                        'y' => 274.62,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
                    'high' => [
                        'x' => 243.34,
                        'y' => 274.62,
                        'w' => 11.04,
                        'h' => 11.04,
                    ],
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
                'images' => [
                ],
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
            [
                'template' => public_path('templates/DR2-baked.pdf'),
                'fields' => [
                    'project_title' => [
                        'x' => 106.5,
                        'y' => 124.0,
                        'w' => 410.0,
                        'h' => 15.2,
                    ],
                    'engineer' => [
                        'x' => 106.5,
                        'y' => 139.2,
                        'w' => 242.5,
                        'h' => 15.2,
                    ],
                    'contract_no' => [
                        'x' => 414.4,
                        'y' => 139.2,
                        'w' => 102.1,
                        'h' => 15.2,
                    ],
                    'contractor' => [
                        'x' => 106.5,
                        'y' => 154.4,
                        'w' => 242.5,
                        'h' => 15.2,
                    ],
                    'date_day' => [
                        'x' => 435.5,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_month' => [
                        'x' => 456.2,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_year' => [
                        'x' => 476.9,
                        'y' => 172.5,
                        'w' => 18.4,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'shift' => [
                        'x' => 106.5,
                        'y' => 169.6,
                        'w' => 242.5,
                        'h' => 15.2,
                    ],
                    'dr_number' => [
                        'x' => 414.4,
                        'y' => 154.4,
                        'w' => 102.1,
                        'h' => 15.2,
                    ],
                ],
                'machinery_left_columns' => [
                    'description' => [
                        'x' => 36.8,
                        'w' => 105.5,
                    ],
                    'size' => [
                        'x' => 142.3,
                        'w' => 35.7,
                    ],
                    'no_on_site' => [
                        'x' => 178.0,
                        'w' => 51.9,
                    ],
                    'down_time' => [
                        'x' => 229.9,
                        'w' => 47.6,
                    ],
                ],
                'machinery_right_columns' => [
                    'description' => [
                        'x' => 282.6,
                        'w' => 96.1,
                    ],
                    'size' => [
                        'x' => 378.7,
                        'w' => 35.7,
                    ],
                    'no_on_site' => [
                        'x' => 414.4,
                        'w' => 51.9,
                    ],
                    'down_time' => [
                        'x' => 466.3,
                        'w' => 50.2,
                    ],
                ],
                'row_h' => 15.2,
                'machinery_row_y' => [
                    219.9,
                    235.1,
                    250.3,
                    265.5,
                    280.6,
                    295.8,
                    311.0,
                    326.2,
                    341.3,
                    356.5,
                    371.7,
                    386.9,
                    402.1,
                    417.2,
                    432.4,
                    447.6,
                    462.8,
                    477.9,
                    493.1,
                    508.3,
                    523.5,
                    538.7,
                    553.8,
                    569.0,
                    584.2,
                    599.4,
                    614.5,
                    629.7,
                    644.9,
                    660.1,
                    675.3,
                    690.4,
                    705.6,
                    720.8,
                ],
                'field_groups' => [
                    'fields',
                ],
                'value_map' => [
                    'project_title' => 'project_title',
                    'engineer' => 'engineer',
                    'contract_no' => 'contract_no',
                    'contractor' => 'contractor',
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
                    'dr_number' => 'dr_number',
                ],
                'centered' => [
                    'dr_number',
                    'date_day',
                    'date_month',
                    'date_year',
                ],
                'small_font' => [
                    'project_title',
                ],
                'small_font_size' => 8,
                'font_size' => 9,
                'comments_attribute' => null,
                'marks' => [
                ],
                'images' => [
                ],
                'rows' => [
                    'relation' => 'items',
                    'height' => 'row_h',
                    'font_size' => 8,
                    'blocks' => [
                        'machinery_left' => [
                            'group' => 'machinery_left',
                            'group_field' => 'group',
                            'columns' => 'machinery_left_columns',
                            'y' => 'machinery_row_y',
                            'max' => 34,
                            'centered' => [
                                'no_on_site',
                            ],
                        ],
                        'machinery_right' => [
                            'group' => 'machinery_right',
                            'group_field' => 'group',
                            'columns' => 'machinery_right_columns',
                            'y' => 'machinery_row_y',
                            'max' => 34,
                            'centered' => [
                                'no_on_site',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'template' => public_path('templates/DR3-baked.pdf'),
                'fields' => [
                    'project_title' => [
                        'x' => 106.5,
                        'y' => 124.0,
                        'w' => 250.1,
                        'h' => 15.2,
                    ],
                    'shift' => [
                        'x' => 422.9,
                        'y' => 124.0,
                        'w' => 95.3,
                        'h' => 15.2,
                    ],
                    'engineer' => [
                        'x' => 106.5,
                        'y' => 139.2,
                        'w' => 250.1,
                        'h' => 15.2,
                    ],
                    'contract_no' => [
                        'x' => 422.9,
                        'y' => 139.2,
                        'w' => 95.3,
                        'h' => 15.2,
                    ],
                    'contractor' => [
                        'x' => 106.5,
                        'y' => 154.4,
                        'w' => 250.1,
                        'h' => 15.2,
                    ],
                    'sub_contractor' => [
                        'x' => 106.5,
                        'y' => 169.6,
                        'w' => 250.1,
                        'h' => 15.2,
                    ],
                    'date_day' => [
                        'x' => 440.6,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_month' => [
                        'x' => 461.3,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_year' => [
                        'x' => 482.0,
                        'y' => 172.5,
                        'w' => 18.5,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'total_available_manpower' => [
                        'x' => 193.3,
                        'y' => 710.4,
                        'w' => 324.9,
                        'h' => 15.2,
                    ],
                    'sub_staff_total' => [
                        'x' => 141.4,
                        'y' => 690.4,
                        'w' => 51.9,
                        'h' => 15.2,
                    ],
                    'sub_labour_total' => [
                        'x' => 471.5,
                        'y' => 690.4,
                        'w' => 46.7,
                        'h' => 15.2,
                    ],
                    'dr_number' => [
                        'x' => 422.9,
                        'y' => 154.4,
                        'w' => 95.3,
                        'h' => 15.2,
                    ],
                ],
                'staff_row_columns' => [
                    'profession' => [
                        'x' => 36.8,
                        'w' => 104.6,
                    ],
                    'no' => [
                        'x' => 141.4,
                        'w' => 51.9,
                    ],
                ],
                'labour_row_columns' => [
                    'profession' => [
                        'x' => 198.4,
                        'w' => 106.3,
                    ],
                    'no' => [
                        'x' => 304.7,
                        'w' => 51.9,
                    ],
                    'description' => [
                        'x' => 356.6,
                        'w' => 114.9,
                    ],
                    'description_no' => [
                        'x' => 471.5,
                        'w' => 46.7,
                    ],
                ],
                'row_h' => 15.2,
                'staff_row_y' => [
                    219.9,
                    235.1,
                    250.3,
                    265.5,
                    280.6,
                    295.8,
                    311.0,
                    326.2,
                    341.3,
                    356.5,
                    371.7,
                    386.9,
                    402.1,
                    417.2,
                    432.4,
                    447.6,
                    462.8,
                    477.9,
                    493.1,
                    508.3,
                    523.5,
                    538.7,
                    553.8,
                    569.0,
                    584.2,
                    599.4,
                    614.5,
                    629.7,
                    644.9,
                    660.1,
                    675.3,
                ],
                'labour_row_y' => [
                    219.9,
                    235.1,
                    250.3,
                    265.5,
                    280.6,
                    295.8,
                    311.0,
                    326.2,
                    341.3,
                    356.5,
                    371.7,
                    386.9,
                    402.1,
                    417.2,
                    432.4,
                    447.6,
                    462.8,
                    477.9,
                    493.1,
                    508.3,
                    523.5,
                    538.7,
                    553.8,
                    569.0,
                    584.2,
                    599.4,
                    614.5,
                    629.7,
                    644.9,
                    660.1,
                    675.3,
                ],
                'field_groups' => [
                    'fields',
                ],
                'value_map' => [
                    'project_title' => 'project_title',
                    'engineer' => 'engineer',
                    'contract_no' => 'contract_no',
                    'contractor' => 'contractor',
                    'sub_contractor' => 'sub_contractor',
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
                    'total_available_manpower' => 'total_available_manpower',
                    'sub_staff_total' => 'sub_staff_total',
                    'sub_labour_total' => 'sub_labour_total',
                    'dr_number' => 'dr_number',
                ],
                'centered' => [
                    'dr_number',
                    'date_day',
                    'date_month',
                    'date_year',
                    'sub_staff_total',
                    'sub_labour_total',
                    'total_available_manpower',
                ],
                'small_font' => [
                    'project_title',
                ],
                'small_font_size' => 8,
                'font_size' => 9,
                'comments_attribute' => null,
                'marks' => [
                ],
                'images' => [
                ],
                'rows' => [
                    'relation' => 'items',
                    'height' => 'row_h',
                    'font_size' => 8,
                    'blocks' => [
                        'staff' => [
                            'group' => 'sub_staff',
                            'group_field' => 'group',
                            'columns' => 'staff_row_columns',
                            'y' => 'staff_row_y',
                            'max' => 31,
                            'centered' => [
                                'no',
                            ],
                        ],
                        'labour' => [
                            'group' => 'sub_labour',
                            'group_field' => 'group',
                            'columns' => 'labour_row_columns',
                            'y' => 'labour_row_y',
                            'max' => 31,
                            'centered' => [
                                'no',
                                'description_no',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'template' => public_path('templates/DR4-baked.pdf'),
                'fields' => [
                    'project_title' => [
                        'x' => 106.5,
                        'y' => 124.0,
                        'w' => 408.3,
                        'h' => 15.2,
                    ],
                    'engineer' => [
                        'x' => 106.5,
                        'y' => 139.2,
                        'w' => 238.2,
                        'h' => 15.2,
                    ],
                    'contract_no' => [
                        'x' => 412.7,
                        'y' => 139.2,
                        'w' => 102.1,
                        'h' => 15.2,
                    ],
                    'contractor' => [
                        'x' => 106.5,
                        'y' => 154.4,
                        'w' => 238.2,
                        'h' => 15.2,
                    ],
                    'shift' => [
                        'x' => 106.5,
                        'y' => 169.6,
                        'w' => 238.2,
                        'h' => 15.2,
                    ],
                    'date_day' => [
                        'x' => 433.8,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_month' => [
                        'x' => 454.5,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_year' => [
                        'x' => 475.2,
                        'y' => 172.5,
                        'w' => 18.5,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'dr_number' => [
                        'x' => 412.7,
                        'y' => 154.4,
                        'w' => 102.1,
                        'h' => 15.2,
                    ],
                ],
                'sub_machinery_left_columns' => [
                    'description' => [
                        'x' => 36.8,
                        'w' => 101.2,
                    ],
                    'size' => [
                        'x' => 138.0,
                        'w' => 35.7,
                    ],
                    'no_on_site' => [
                        'x' => 173.7,
                        'w' => 51.9,
                    ],
                    'down_time' => [
                        'x' => 225.6,
                        'w' => 47.6,
                    ],
                ],
                'sub_machinery_right_columns' => [
                    'description' => [
                        'x' => 278.3,
                        'w' => 98.7,
                    ],
                    'size' => [
                        'x' => 377.0,
                        'w' => 35.7,
                    ],
                    'no_on_site' => [
                        'x' => 412.7,
                        'w' => 51.9,
                    ],
                    'down_time' => [
                        'x' => 464.6,
                        'w' => 50.2,
                    ],
                ],
                'row_h' => 15.2,
                'block1_row_y' => [
                    219.9,
                    235.1,
                    250.3,
                    265.5,
                    280.6,
                    295.8,
                    311.0,
                    326.2,
                    341.3,
                    356.5,
                    371.7,
                    386.9,
                    402.1,
                    417.2,
                    432.4,
                ],
                'block2_row_y' => [
                    482.8,
                    497.9,
                    513.1,
                    528.3,
                    543.5,
                    558.7,
                    573.8,
                    589.0,
                    604.2,
                    619.4,
                    634.5,
                    649.7,
                    664.9,
                    680.1,
                    695.3,
                    710.4,
                ],
                'field_groups' => [
                    'fields',
                ],
                'value_map' => [
                    'project_title' => 'project_title',
                    'engineer' => 'engineer',
                    'contract_no' => 'contract_no',
                    'contractor' => 'contractor',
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
                    'dr_number' => 'dr_number',
                ],
                'centered' => [
                    'dr_number',
                    'date_day',
                    'date_month',
                    'date_year',
                ],
                'small_font' => [
                    'project_title',
                ],
                'small_font_size' => 8,
                'font_size' => 9,
                'comments_attribute' => null,
                'marks' => [
                ],
                'images' => [
                ],
                'rows' => [
                    'relation' => 'items',
                    'height' => 'row_h',
                    'font_size' => 8,
                    'blocks' => [
                        'sub_machinery_left_1' => [
                            'group' => 'sub_machinery_left',
                            'group_field' => 'group',
                            'columns' => 'sub_machinery_left_columns',
                            'y' => 'block1_row_y',
                            'max' => 15,
                            'centered' => [
                                'no_on_site',
                            ],
                        ],
                        'sub_machinery_right_1' => [
                            'group' => 'sub_machinery_right',
                            'group_field' => 'group',
                            'columns' => 'sub_machinery_right_columns',
                            'y' => 'block1_row_y',
                            'max' => 15,
                            'centered' => [
                                'no_on_site',
                            ],
                        ],
                        'sub_machinery_left_2' => [
                            'group' => 'sub_machinery_left',
                            'group_field' => 'group',
                            'columns' => 'sub_machinery_left_columns',
                            'y' => 'block2_row_y',
                            'max' => 16,
                            'offset' => 15,
                            'centered' => [
                                'no_on_site',
                            ],
                        ],
                        'sub_machinery_right_2' => [
                            'group' => 'sub_machinery_right',
                            'group_field' => 'group',
                            'columns' => 'sub_machinery_right_columns',
                            'y' => 'block2_row_y',
                            'max' => 16,
                            'offset' => 15,
                            'centered' => [
                                'no_on_site',
                            ],
                        ],
                    ],
                ],
            ],
            [
                'template' => public_path('templates/DR5-baked.pdf'),
                'fields' => [
                    'project_title' => [
                        'x' => 101.4,
                        'y' => 124.0,
                        'w' => 416.1,
                        'h' => 15.2,
                    ],
                    'engineer' => [
                        'x' => 101.4,
                        'y' => 139.2,
                        'w' => 187.2,
                        'h' => 15.2,
                    ],
                    'contract_no' => [
                        'x' => 360.0,
                        'y' => 139.2,
                        'w' => 157.5,
                        'h' => 15.2,
                    ],
                    'contractor' => [
                        'x' => 101.4,
                        'y' => 154.4,
                        'w' => 187.2,
                        'h' => 15.2,
                    ],
                    'shift' => [
                        'x' => 101.4,
                        'y' => 169.6,
                        'w' => 187.2,
                        'h' => 15.2,
                    ],
                    'date_day' => [
                        'x' => 408.8,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_month' => [
                        'x' => 429.5,
                        'y' => 172.5,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'date_year' => [
                        'x' => 450.2,
                        'y' => 172.5,
                        'w' => 18.4,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'pm_name' => [
                        'x' => 163.0,
                        'y' => 614.0,
                        'w' => 190.0,
                        'h' => 14.0,
                        'fill' => true,
                    ],
                    'pm_date_day' => [
                        'x' => 415.2,
                        'y' => 617.4,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'pm_date_month' => [
                        'x' => 435.9,
                        'y' => 617.4,
                        'w' => 9.2,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'pm_date_year' => [
                        'x' => 456.6,
                        'y' => 617.4,
                        'w' => 18.4,
                        'h' => 9.3,
                        'fill' => true,
                    ],
                    'dr_number' => [
                        'x' => 360.0,
                        'y' => 154.4,
                        'w' => 157.5,
                        'h' => 15.2,
                    ],
                ],
                'material_row_columns' => [
                    'item_no' => [
                        'x' => 36.8,
                        'w' => 53.6,
                    ],
                    'description' => [
                        'x' => 90.4,
                        'w' => 137.8,
                    ],
                    'location' => [
                        'x' => 228.2,
                        'w' => 60.4,
                    ],
                    'qty' => [
                        'x' => 288.6,
                        'w' => 35.7,
                    ],
                    'units' => [
                        'x' => 324.3,
                        'w' => 35.7,
                    ],
                    'origin_manufacturer' => [
                        'x' => 360.0,
                        'w' => 157.5,
                    ],
                ],
                'work_in_progress_row_columns' => [
                    'cpm_act_no' => [
                        'x' => 36.8,
                        'w' => 53.6,
                    ],
                    'description' => [
                        'x' => 90.4,
                        'w' => 168.4,
                    ],
                    'location' => [
                        'x' => 258.8,
                        'w' => 65.5,
                    ],
                    'starting_date' => [
                        'x' => 324.3,
                        'w' => 48.5,
                        'format' => 'd/m/Y',
                    ],
                    'todays_date' => [
                        'x' => 372.8,
                        'w' => 48.5,
                        'format' => 'd/m/Y',
                    ],
                    'cumulative_percentage' => [
                        'x' => 421.3,
                        'w' => 51.1,
                    ],
                    'completion_date' => [
                        'x' => 472.4,
                        'w' => 45.1,
                        'format' => 'd/m/Y',
                    ],
                ],
                'row_h' => 15.2,
                'wip_row_h' => 9.9,
                'material_row_y' => [
                    219.9,
                    235.1,
                    250.3,
                    265.5,
                    280.6,
                    295.8,
                    311.0,
                    326.2,
                    341.3,
                ],
                'work_in_progress_row_y' => [
                    402.0,
                    411.9,
                    421.7,
                    431.6,
                    441.5,
                    451.3,
                    461.2,
                    471.1,
                    480.9,
                    490.8,
                    500.6,
                    510.5,
                    520.4,
                    530.2,
                    540.1,
                    550.0,
                    559.8,
                    569.7,
                    579.6,
                    589.4,
                ],
                'field_groups' => [
                    'fields',
                ],
                'value_map' => [
                    'project_title' => 'project_title',
                    'engineer' => 'engineer',
                    'contract_no' => 'contract_no',
                    'contractor' => 'contractor',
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
                    'pm_name' => 'creator.name',
                    'pm_date_day' => [
                        'date',
                        'd',
                    ],
                    'pm_date_month' => [
                        'date',
                        'm',
                    ],
                    'pm_date_year' => [
                        'date',
                        'Y',
                    ],
                    'dr_number' => 'dr_number',
                ],
                'centered' => [
                    'dr_number',
                    'date_day',
                    'date_month',
                    'date_year',
                    'pm_date_day',
                    'pm_date_month',
                    'pm_date_year',
                ],
                'small_font' => [
                    'project_title',
                ],
                'small_font_size' => 8,
                'font_size' => 9,
                'comments_attribute' => 'engineer_comments',
                'comments' => [
                    36.8,
                    664.0,
                    480.7,
                    71.9,
                ],
                'marks' => [
                ],
                'images' => [
                    [
                        'attribute' => 'creator.signature_path',
                        'disk' => 'public',
                        'x' => 255.0,
                        'y' => 606.0,
                        'w' => 110.0,
                        'h' => 20.0,
                    ],
                ],
                'rows' => [
                    'relation' => 'items',
                    'height' => 'row_h',
                    'font_size' => 8,
                    'blocks' => [
                        'material' => [
                            'group' => 'material',
                            'group_field' => 'group',
                            'columns' => 'material_row_columns',
                            'y' => 'material_row_y',
                            'max' => 9,
                            'centered' => [
                                'qty',
                            ],
                        ],
                        'work_in_progress' => [
                            'group' => 'work_in_progress',
                            'group_field' => 'group',
                            'columns' => 'work_in_progress_row_columns',
                            'y' => 'work_in_progress_row_y',
                            'height' => 'wip_row_h',
                            'max' => 20,
                            'centered' => [
                                'cumulative_percentage',
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ],
];
