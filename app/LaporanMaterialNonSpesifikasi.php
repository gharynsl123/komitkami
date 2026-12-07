<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanMaterialNonSpesifikasi extends Model
{
    use HasFactory;
    protected $table = 'laporan_material_nonspesifikasi';
    protected $guarded = [];
}
