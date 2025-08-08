<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Model;

class Tahunajaran extends Model
{
    use HasFactory, Notifiable;
    protected $fillable = [
        'tahun',
        'semester',
        'status',
    ];

    protected $primaryKey = 'idtahunajaran';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}
