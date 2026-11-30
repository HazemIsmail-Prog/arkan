<?php

namespace App\Enums;

enum SubmittalInputType: string
{
    case Text = 'text';
    case Textarea = 'textarea';
    case Select = 'select';
    case MultiSelect = 'multiselect';
    case Date = 'date';
    case Number = 'number';
}
