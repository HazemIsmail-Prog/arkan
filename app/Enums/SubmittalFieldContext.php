<?php

namespace App\Enums;

enum SubmittalFieldContext: string
{
    case Entry = 'entry';
    case Respond = 'respond';
    case Action = 'action';
    case System = 'system';
}
