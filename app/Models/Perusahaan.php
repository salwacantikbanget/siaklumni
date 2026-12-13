<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama', 'alamat', 'nama_pimpinan', 'kontak_pimpinan','provinsi','kota'])]
class Perusahaan extends Model
{
    protected $table = 'perusahaan';

    public function pekerjaan(): HasMany
    {
        return $this->hasMany(Pekerjaan::class);
    }
}