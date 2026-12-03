<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Submittal numbering
    |--------------------------------------------------------------------------
    |
    | Generated PDF filenames follow:
    |
    |   [TYPE]-{project}-{location}-{year}-{sequence}.pdf
    |
    | Revisions other than "00" are appended when the file is generated:
    |
    |   [TYPE]-ARKAN-BP1-UP-2026-001-Rev-01.pdf
    |
    */

    'project_code' => env('SUBMITTAL_PROJECT_CODE', 'ARKAN-BP1'),

    'location_code' => env('SUBMITTAL_LOCATION_CODE', 'UP'),

    'revision_prefix' => 'Rev',

    'sequence_padding' => 3,

];
