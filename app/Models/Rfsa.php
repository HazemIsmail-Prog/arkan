<?php

namespace App\Models;

use App\Models\Concerns\HasSubmittalBehaviour;
use Illuminate\Database\Eloquent\Model;

class Rfsa extends Model
{
    use HasSubmittalBehaviour;

    protected $table = 'rfsas';

    protected $casts = [
        'date' => 'date:Y-m-d',
        'attachment_types' => 'array',
    ];

    public function submittalKey(): string
    {
        return 'rfsa';
    }
}
