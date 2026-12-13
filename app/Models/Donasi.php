<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['alumni_id', 'nominal', 'tujuan', 'tanggal', 'bukti_donasi'])]
class Donasi extends Model
{
    protected $table = 'donasi';

    protected function casts(): array
{
    return [
        'tanggal' => 'date',
    ];
}

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }
}