<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BasisPengetahuan extends Model
{
   protected $fillable = ['penyakit_id', 'gejala_id', 'nilai_bobot'];

public function gejala() {
    return $this->belongsTo(Gejala::class, 'gejala_id');
}
public function penyakit() {
    return $this->belongsTo(Penyakit::class, 'penyakit_id');
}
}
