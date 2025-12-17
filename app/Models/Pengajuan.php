<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    protected $fillable = ['user_id', 'jabatan_tujuan', 'tanggal_pengajuan', 'status', 'catatan_admin'];

    // Relasi: Pengajuan milik User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Pengajuan punya banyak Dokumen
    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }
}
