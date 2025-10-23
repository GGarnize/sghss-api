<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfissionalRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id' => ['exists:users,id'],
            'nome' => ['string','max:255'],
            'especialidade' => ['string','max:255'],
            'registro_conselho' => ['string','max:100'],
        ];
    }
}


