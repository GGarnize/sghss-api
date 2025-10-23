<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    protected $table = 'pacientes';

    protected $fillable = [
        'user_id','nome','cpf','nascimento','telefone','endereco'
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function consultas() { return $this->hasMany(Consulta::class); }
    public function receitas() { return $this->hasMany(Receita::class); }
}
