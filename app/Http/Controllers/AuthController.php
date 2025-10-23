<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Paciente;
use App\Models\Profissional;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (!Auth::attempt($cred)) {
            return response()->json(['mensagem' => 'Credenciais inválidas.'], 401);
        }

        $user = User::where('email', $cred['email'])->firstOrFail();
        $token = $user->createToken('acesso')->plainTextToken;

        return response()->json([
            'token' => $token,
            'usuario' => [
                'id' => $user->id,
                'nome' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
            ]
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        return response()->json(['mensagem' => 'Logout efetuado.']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function register(Request $request)
    {
        $this->authorizeAdmin($request);

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:6'],
            'role' => ['required', Rule::in(['admin','profissional','paciente'])],
            'paciente_id' => ['integer','exists:pacientes,id'],
            'profissional_id' => ['integer','exists:profissionals,id'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email'=> $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
            ]);

            // verifica se o paciente ou profissional já existe e vincula ao usuário
            if ($user->role === 'paciente') {
                if (isset($data['paciente_id'])) {
                    $paciente = Paciente::find($data['paciente_id']);
                    if (!$paciente) {
                        return response()->json(['mensagem' => 'Paciente não encontrado.'], 422);
                    }
                    $paciente->user_id = $user->id;
                    $paciente->save();
                } else {
                    $paciente = Paciente::create([
                        'user_id' => $user->id,
                        'nome' => $user->name,
                    ]);
                }
                $user->loadMissing('paciente');
            } elseif ($user->role === 'profissional') {
                //verificar se existe achave no data:
                if (isset($data['profissional_id'])) {
                    $profissional = Profissional::find($data['profissional_id']);
                    if (!$profissional) {
                        return response()->json(['mensagem' => 'Profissional não encontrado.'], 422);
                    }
                    $profissional->user_id = $user->id;
                    $profissional->save();
                } else {
                    $profissional = Profissional::create([
                        'user_id' => $user->id,
                        'nome' => $user->name,
                    ]);
                }
                $user->loadMissing('profissional');
            }

            return $user;
        });

        return response()->json($user, 201);
    }

    private function authorizeAdmin(Request $request): void
    {
        if ($request->user()->role !== 'admin') {
            abort(403, 'Apenas admin pode cadastrar usuários.');
        }
    }
}


