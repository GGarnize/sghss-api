<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $table = 'consultas';

    protected $fillable = [
        'paciente_id','profissional_id','data_hora','status'
    ];

    protected $casts = ['data_hora' => 'datetime'];

    public function paciente() { return $this->belongsTo(Paciente::class); }
    public function profissional() { return $this->belongsTo(Profissional::class); }
    public function prontuario() { return $this->hasOne(Prontuario::class); }
}
