<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Http\Requests\StoreConsultaRequest;
use App\Http\Requests\UpdateConsultaRequest;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ConsultaController extends Controller
{
    public function index(Request $request)
    {
        $q = Consulta::with(['paciente','profissional'])->latest();

        // Escopo automático por usuário autenticado
        if ($request->user()->role === 'paciente') {
            $q->whereHas('paciente', fn($qq) => $qq->where('user_id', $request->user()->id));
        } elseif ($request->user()->role === 'profissional') {
            $q->whereHas('profissional', fn($qq) => $qq->where('user_id', $request->user()->id));
        }

        // Filtros opcionais (aceita id de domínio ou user_id)
        if ($pid = $request->query('paciente_id')) {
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

    public function store(StoreConsultaRequest $request)
    {
        try {
            $consulta = Consulta::create($request->validated());
            return response()->json($consulta, 201);
        } catch (QueryException $e) {
            // SQLite e outros bancos lançam erro 23000 em violação de unique
            if ((int)($e->errorInfo[1] ?? 0) === 19 || str_contains(strtolower($e->getMessage()), 'unique')) {
                return response()->json([
                    'mensagem' => 'Conflito de agenda: profissional já possui consulta neste horário.'
                ], 409);
            }
            throw $e;
        }
    }

    public function show(Consulta $consulta)
    {
        $user = request()->user();
        $consulta->loadMissing(['paciente','profissional','prontuario']);

        $podeVer = ($user->role === 'admin')
            || ($user->role === 'profissional' && optional($consulta->profissional)->user_id === $user->id)
            || ($user->role === 'paciente' && optional($consulta->paciente)->user_id === $user->id);

        if (!$podeVer) {
            return response()->json(['mensagem' => 'Acesso negado à consulta.'], 403);
        }

        return $consulta;
    }

    public function update(UpdateConsultaRequest $request, Consulta $consulta)
    {
        try {
            $consulta->update($request->validated());
            return $consulta;
        } catch (QueryException $e) {
            if ((int)($e->errorInfo[1] ?? 0) === 19 || str_contains(strtolower($e->getMessage()), 'unique')) {
                return response()->json([
                    'mensagem' => 'Conflito de agenda: profissional já possui consulta neste horário.'
                ], 409);
            }
            throw $e;
        }
    }

    public function destroy(Consulta $consulta)
    {
        $consulta->delete();
        return response()->noContent();
    }
}
