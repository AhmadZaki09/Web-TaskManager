<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecturer extends Model
{
    protected $fillable = [
        'name'
    ];

    function pelajaran()
    {
        return $this->belongsToMany(Pelajaran::class, 'pelajaran_lecturer');
    }
}
