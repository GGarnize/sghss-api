<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfissionalRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id' => ['required','exists:users,id'],
            'nome' => ['required','string','max:255'],
            'especialidade' => ['nullable','string','max:255'],
            'registro_conselho' => ['nullable','string','max:100'],
        ];
    }
}


