<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Jadwalpelajaran extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'kelasjurusan',
        'hari',
        'jam',
        'matapelajaran',
        'guru',
        'waktu',
    ];

}