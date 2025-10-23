<?php

namespace App\Http\Controllers;

use App\Models\Receita;
use Illuminate\Http\Request;

class ReceitaController extends Controller
{
    public function index(Request $request)
    {
        $q = Receita::with(['paciente','profissional'])->latest();

        if ($request->user()->role === 'paciente') {
            $q->whereHas('paciente', fn($qq) => $qq->where('user_id', $request->user()->id));
        } elseif ($request->user()->role === 'profissional') {
            $q->whereHas('profissional', fn($qq) => $qq->where('user_id', $request->user()->id));
        }

        // Filtros opcionais por paciente/profissional (aceita id de domínio ou user_id)
        if ($pid = ($request->query('paciente_id') ?? $request->query('paciente'))) {
            $q->where('paciente_id', $pid);
        }
        if ($puid = $request->query('paciente_user_id')) {
            $q->whereHas('paciente', fn($qq) => $qq->where('user_id', $puid));
        }
        if ($profId = $request->query('profissional_id')) {
            $q->where('profissional_id', $profId);
        }
        if ($profUserId = $request->query('profissional_user_id')) {
            $q->whereHas('profissional', fn($qq) => $qq->where('user_id', $profUserId));
        }

        return $q->paginate(10);
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'profissional') {
            return response()->json(['mensagem' => 'Apenas profissional pode emitir receita.'], 403);
        }

        // Aceita paciente por id de domínio OU por user_id
        $data = $request->validate([
            'paciente_id' => ['nullable','integer','exists:pacientes,id'],
            'paciente_user_id' => ['nullable','integer','exists:users,id'],
            'itens' => ['required','string'],
            'observacoes' => ['nullable','string'],
        ]);

        if (empty($data['paciente_id']) && empty($data['paciente_user_id'])) {
            return response()->json(['mensagem' => 'Informe paciente_id ou paciente_user_id.'], 422);
        }

        if (empty($data['paciente_id']) && !empty($data['paciente_user_id'])) {
            $paciente = \App\Models\Paciente::where('user_id', $data['paciente_user_id'])->first();
            if (!$paciente) {
                return response()->json(['mensagem' => 'Paciente não vinculado ao usuário informado.'], 422);
            }
            $data['paciente_id'] = $paciente->id;
        }
        unset($data['paciente_user_id']);

        $data['profissional_id'] = $request->user()->id
            ? optional($request->user()->loadMissing('profissional'))->profissional?->id
            : null;

        if (!$data['profissional_id']) {
            return response()->json(['mensagem' => 'Profissional não vinculado.'], 422);
        }

        $rec = Receita::create($data);
        return response()->json($rec, 201);
    }

    public function show(Receita $receita)
    {
        $user = request()->user();
        $receita->loadMissing(['paciente','profissional']);

        $podeVer = ($user->role === 'admin')
            || ($user->role === 'paciente' && optional($receita->paciente)->user_id === $user->id)
            || ($user->role === 'profissional' && optional($receita->profissional)->user_id === $user->id);

        if (!$podeVer) {
            return response()->json(['mensagem' => 'Acesso negado à receita.'], 403);
        }

        return $receita;
    }
}
