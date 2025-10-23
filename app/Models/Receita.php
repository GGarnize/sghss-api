<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receita extends Model
{
    protected $table = 'receitas';
    protected $fillable = ['paciente_id','profissional_id','itens','observacoes'];

    public function paciente() { return $this->belongsTo(Paciente::class); }
    public function profissional() { return $this->belongsTo(Profissional::class); }
}
