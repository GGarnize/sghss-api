<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profissional extends Model
{
    protected $table = 'profissionais';

    protected $fillable = [
        'user_id','nome','especialidade','registro_conselho'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function consultas() { return $this->hasMany(Consulta::class); }
    public function receitas() { return $this->hasMany(Receita::class); }
}
