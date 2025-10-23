<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Prontuario;
use Illuminate\Http\Request;

class ProntuarioController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'consulta_id' => ['required','exists:consultas,id'],
            'conteudo' => ['required','string'],
        ]);

        $consulta = Consulta::findOrFail($data['consulta_id']);

        // Apenas o profissional da consulta pode registrar
        if ($request->user()->role !== 'profissional' || $consulta->profissional?->user_id !== $request->user()->id) {
            return response()->json(['mensagem' => 'Apenas o profissional da consulta pode registrar.'], 403);
        }

        $pr = Prontuario::updateOrCreate(
            ['consulta_id' => $consulta->id],
            ['conteudo' => $data['conteudo']]
        );

        return response()->json($pr, 201);
    }

    public function show(Consulta $consulta, Request $request)
    {
        // Paciente da consulta e profissional envolvido podem ver
        $user = $request->user();

        $podeVer = ($user->role === 'admin')
            || ($user->role === 'profissional' && $consulta->profissional?->user_id === $user->id)
            || ($user->role === 'paciente' && $consulta->paciente?->user_id === $user->id);

        if (!$podeVer) {
            return response()->json(['mensagem' => 'Acesso negado ao prontuário.'], 403);
        }

        return $consulta->prontuario ?: response()->json(['mensagem' => 'Sem prontuário.'], 404);
    }
}
