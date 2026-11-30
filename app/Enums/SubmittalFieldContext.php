<?php

namespace App\Enums;

enum SubmittalFieldContext: string
{
    case Entry = 'entry';
    case Action = 'action';
    case System = 'system';
}
