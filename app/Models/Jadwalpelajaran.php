<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;

class Jadwalpelajaran extends Model
{
    use HasFactory, Notifiable;
    protected $table = 'jadwalpelajarans';
    protected $fillable = [
        'kelas_id',
        'hari',
        'jam',
        'guru_id',
        'waktu',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(Guru::class);
    }
}
