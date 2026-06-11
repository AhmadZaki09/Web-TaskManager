<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'pelajaran_id',
        'description',
        'status',
        'deadline'
    ];

    function pelajaran()
    {
        return $this->belongsTo(Pelajaran::class);
    }

    function pengguna()
    {
        return $this->belongsTo(pengguna::class, 'user_id');
    }

    protected $dates = ['deadline'];

    protected $casts = [
        'deadline' => 'datetime',
    ];
}
