<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrItem extends Model
{
    protected $table = 'tr_items';

    public function tr()
    {
        return $this->belongsTo(Tr::class);
    }
}
