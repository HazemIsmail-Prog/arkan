<?php

namespace App\Models;

use App\Models\Concerns\HasSubmittalBehaviour;
use Illuminate\Database\Eloquent\Model;

class Tr extends Model
{
    use HasSubmittalBehaviour;

    protected $table = 'trs';

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    public function submittalKey(): string
    {
        return 'tr';
    }

    public function items()
    {
        return $this->hasMany(TrItem::class)->orderBy('sort_order');
    }
}
