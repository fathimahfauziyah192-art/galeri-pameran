<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Laporan;

class Komentar extends Model
{
    protected $fillable = [
        'user_id',
        'karya_id',
        'isi',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function laporans(): HasMany
    {
        return $this->hasMany(Laporan::class, 'target_id')
            ->where('jenis', 'komentar');
    }

    public function karya(): BelongsTo
    {
        return $this->belongsTo(Karya::class);
    }
}
