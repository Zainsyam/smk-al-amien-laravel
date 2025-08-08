<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guru extends Model
{
    protected $table = 'guru';

    protected $guarded = ['id'];

    protected $casts = [
        'birth_date' => 'date'
    ];

    public function jadwalPelajarans(): HasMany
    {
        return $this->hasMany(Jadwalpelajaran::class, 'guru_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
