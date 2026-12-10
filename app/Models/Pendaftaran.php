<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        'nama',
        'nim',
        'email',
        'no_hp',
        'divisi',
        'alasan',
        'status',
    ];
}