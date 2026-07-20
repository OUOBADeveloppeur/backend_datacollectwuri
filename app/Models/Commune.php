<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commune extends Model
{
    protected $fillable = ['id', 'province_id', 'name'];
    public $incrementing = false;

    public function province()
    {
        return $this->belongsTo(Province::class);
    }
}
