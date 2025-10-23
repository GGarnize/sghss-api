<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRole
{
    public function handle(Request $request, Closure $next, $roles = '')
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['mensagem' => 'Não autenticado.'], 401);
        }

        $permitidos = array_filter(array_map('trim', explode(',', $roles)));
        if (empty($permitidos) || in_array($user->role, $permitidos, true)) {
            return $next($request);
        }

        return response()->json(['mensagem' => 'Acesso negado.'], 403);
    }
}


