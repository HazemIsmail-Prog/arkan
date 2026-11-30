<?php

namespace App\Enums;

enum SubmittalStorageKind: string
{
    case Column = 'column';
    case TemplateData = 'template_data';
    case None = 'none';
}
