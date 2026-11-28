<?php

namespace App\Models;

use App\Models\Concerns\HasSubmittalBehaviour;
use Illuminate\Database\Eloquent\Model;

class Mir extends Model
{
    use HasSubmittalBehaviour;

    protected $table = 'mirs';

    protected $casts = [
        'date' => 'date:Y-m-d',
        'inspection_date' => 'date:Y-m-d',
    ];

    public function submittalKey(): string
    {
        return 'mir';
    }
}
