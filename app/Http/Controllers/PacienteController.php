<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Http\Requests\StorePacienteRequest;
use App\Http\Requests\UpdatePacienteRequest;
use Illuminate\Http\Request;

class PacienteController extends Controller
{
    public function index()
    {
        return Paciente::query()->latest()->paginate(10);
    }

    public function store(StorePacienteRequest $request)
    {
        $paciente = Paciente::create($request->validated());
        return response()->json($paciente, 201);
    }

    public function show(Paciente $paciente)
    {
        return $paciente;
    }

    public function update(UpdatePacienteRequest $request, Paciente $paciente)
    {
        $data = $request->validated();
        // unique cpf ignorando o próprio
        if (isset($data['cpf']) && $data['cpf'] === $paciente->cpf) {
            unset($data['cpf']);
        }
        $paciente->update($data);
        return $paciente;
    }

    public function destroy(Paciente $paciente)
    {
        $paciente->delete();
        return response()->noContent();
    }
}
