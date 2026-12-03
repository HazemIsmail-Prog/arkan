<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Allowed attachment extensions
    |--------------------------------------------------------------------------
    |
    | Extensions accepted for user-uploaded attachments. Exotic formats such
    | as Primavera XER and AutoCAD DWG/DWF are validated by extension because
    | their MIME types cannot be detected reliably by content sniffing.
    |
    */

    'allowed_extensions' => [
        'pdf',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'ppt',
        'pptx',
        'zip',
        'xer',
        'dwg',
        'dwf',
        'jpg',
        'jpeg',
        'png',
        'gif',
        'svg',
        'webp',
    ],

];
