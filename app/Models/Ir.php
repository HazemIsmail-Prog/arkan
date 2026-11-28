<?php

namespace App\Models;

use App\Models\Concerns\HasSubmittalBehaviour;
use Illuminate\Database\Eloquent\Model;

class Ir extends Model
{
    use HasSubmittalBehaviour;

    protected $table = 'irs';

    protected $casts = [
        'date' => 'date:Y-m-d',
        'inspection_date' => 'date:Y-m-d',
    ];

    public function submittalKey(): string
    {
        return 'ir';
    }
}
