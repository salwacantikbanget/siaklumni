<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['alumni_id', 'perusahaan_id', 'jabatan', 'tahun_mulai', 'masa_tunggu', 'kesesuaian_bidang', 'rentang_penghasilan'])]
class Pekerjaan extends Model
{
    protected $table = 'pekerjaan';

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }
}