<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConsultaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'paciente_id' => ['exists:pacientes,id'],
            'profissional_id' => ['exists:profissionais,id'],
            'data_hora' => ['date'],
            'status' => ['in:marcada,realizada,cancelada'],
        ];
    }
}


