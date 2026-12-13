<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kuesioner_id', 'nama_pengisi', 'nilai_etika', 'nilai_keahlian', 'nilai_komunikasi', 'saran'])]
class JawabanKuesioner extends Model
{
    protected $table = 'jawaban_kuesioner';

    protected function casts(): array
{
    return [
        'dikirim_pada' => 'datetime',
    ];
}

    public function kuesioner(): BelongsTo
    {
        return $this->belongsTo(Kuesioner::class);
    }
}