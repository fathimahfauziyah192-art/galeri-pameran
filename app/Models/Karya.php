<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Komentar;
use App\Models\Laporan;

class Karya extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'kategori',
        'gambar',
        'deskripsi',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function komentars(): HasMany
    {
        return $this->hasMany(Komentar::class);
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'target_id')
            ->where('jenis', 'karya');
    }
}
