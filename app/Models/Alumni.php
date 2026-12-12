<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['user_id', 'nama', 'nim', 'angkatan', 'tahun_lulus', 'no_hp', 'status_verifikasi'])]
class Alumni extends Model
{
    protected $table = 'alumni';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function pekerjaan(): HasMany
{
    return $this->hasMany(Pekerjaan::class);
}

public function donasi(): HasMany
{
    return $this->hasMany(Donasi::class);
}
}