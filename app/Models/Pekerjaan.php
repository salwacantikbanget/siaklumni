<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['alumni_id', 'perusahaan_id', 'jabatan', 'tahun_mulai', 'masa_tunggu', 'kesesuaian_bidang', 'rentang_penghasilan'])]
class Pekerjaan extends Model
{
    public const RENTANG_PENGHASILAN = [
    'Kurang dari 3 juta',
    '3 - 5 juta',
    '5 - 8 juta',
    '8 - 12 juta',
    'Lebih dari 12 juta',
];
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