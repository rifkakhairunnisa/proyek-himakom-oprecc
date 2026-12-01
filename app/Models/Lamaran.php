<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    protected $fillable = [
        'user_id',
        'divisi',
        'alasan',
        'no_hp',
        'status',
    ];
}