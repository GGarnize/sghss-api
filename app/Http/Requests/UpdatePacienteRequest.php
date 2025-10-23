<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePacienteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id' => ['exists:users,id'],
            'nome' => ['string','max:255'],
            'cpf' => ['string','max:20','unique:pacientes,cpf'],
            'nascimento' => ['date'],
            'telefone' => ['string','max:30'],
            'endereco' => ['string','max:255'],
        ];
    }
}


