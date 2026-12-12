<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['alumni_id', 'perusahaan_id', 'token', 'status', 'dikirim_pada'])]
class Kuesioner extends Model
{
    protected $table = 'kuesioner';

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function jawaban(): HasOne
    {
        return $this->hasOne(JawabanKuesioner::class);
    }
}
