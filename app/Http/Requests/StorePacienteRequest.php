<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePacienteRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id' => ['exists:users,id'],
            'nome' => ['required','string','max:255'],
            'cpf' => ['nullable','string','max:20','unique:pacientes,cpf'],
            'nascimento' => ['nullable','date'],
            'telefone' => ['nullable','string','max:30'],
            'endereco' => ['nullable','string','max:255'],
        ];
    }
}


