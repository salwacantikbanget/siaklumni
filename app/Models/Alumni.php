<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'nama', 'nim', 'angkatan', 'tahun_lulus', 'no_hp', 'status_verifikasi'])]
class Alumni extends Model
{
    protected $table = 'alumni';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}