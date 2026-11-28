<?php

namespace App\Models;

use App\Models\Concerns\HasSubmittalBehaviour;
use Illuminate\Database\Eloquent\Model;

class Rfssa extends Model
{
    use HasSubmittalBehaviour;

    protected $table = 'rfssas';

    protected $casts = [
        'date' => 'date:Y-m-d',
        'requested_commencement_date' => 'date:Y-m-d',
    ];

    public function submittalKey(): string
    {
        return 'rfssa';
    }
}
