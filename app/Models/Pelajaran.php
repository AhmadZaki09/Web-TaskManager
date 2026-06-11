<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pelajaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'matakuliah',
        'sks',
        'user_id',
    ];

    function task()
    {
        return $this->hasMany(Task::class);
    }

    function lecturer()
    {
        return $this->belongsToMany(Lecturer::class, 'pelajaran_lecturer');
    }

    function pengguna()
    {
        return $this->belongsTo(pengguna::class, 'user_id');
    }
}
