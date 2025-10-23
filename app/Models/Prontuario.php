<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prontuario extends Model
{
    protected $table = 'prontuarios';
    protected $fillable = ['consulta_id','conteudo'];

    public function consulta() { return $this->belongsTo(Consulta::class); }
}
