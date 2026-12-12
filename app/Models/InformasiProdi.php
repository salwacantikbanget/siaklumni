<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['judul', 'isi', 'jenis'])]
class InformasiProdi extends Model
{
    protected $table = 'informasi_prodi';
}