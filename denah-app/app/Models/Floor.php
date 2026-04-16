<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Floor extends Model
{
    protected $guarded = [];

    // Fungsi ini HARUS di dalam kurung kurawal class
    public function objects()
    {
        return $this->hasMany(MapObject::class);
    }
} // Kurung penutup class harus ada di paling bawah