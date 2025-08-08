<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Siswa extends Model
{
    protected $table = 'siswa';

    protected $casts = [
        'birth_date' => 'date'
    ];

    protected $guarded = ['id'];

    public function jadwalPelajarans(): HasMany
    {
        return $this->hasMany(Jadwalpelajaran::class, 'kelas_id', 'kelas_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
