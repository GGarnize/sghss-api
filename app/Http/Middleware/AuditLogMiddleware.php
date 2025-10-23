<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Logs;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Deixa passar e registra após resposta
        $response = $next($request);

        try {
            $user = $request->user();
            // Evitar logar login (sem token ainda) e listar logs (ruído)
            $rota = $request->path();
            if (!str_starts_with($rota, 'login')) {
                Logs::create([
                    'user_id' => $user?->id,
                    'rota' => $rota,
                    'metodo' => $request->method(),
                    'ip' => $request->ip(),
                    'payload_resumido' => substr(json_encode($request->except(['password', 'senha'])), 0, 1000),
                ]);
            }
        } catch (\Throwable $e) {
            // não quebra a aplicação
        }

        return $response;
    }
}


