<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Rules\NovaSenhaAdministrador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TrocaSenhaAdministradorController extends Controller
{
    public function editar(): View
    {
        return view('administrador.trocar-senha');
    }

    public function atualizar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'current_password' => ['required', 'string', 'max:255'],
            'password' => ['bail', 'required', 'string', new NovaSenhaAdministrador, 'confirmed'],
        ], [
            'current_password.required' => 'Informe sua senha atual.',
            'current_password.string' => 'Informe uma senha atual válida.',
            'current_password.max' => 'Informe uma senha atual válida.',
            'password.required' => 'Informe a nova senha.',
            'password.string' => 'Informe uma senha válida.',
            'password.confirmed' => 'As senhas precisam ser iguais.',
        ]);

        DB::transaction(function () use ($request, $dados) {
            $administrador = Administrador::whereKey($request->user()->getAuthIdentifier())
                ->where('ativo', true)->lockForUpdate()->first();
            abort_unless($administrador, 403);

            if (! Hash::check($dados['current_password'], $administrador->getAuthPassword())) {
                throw ValidationException::withMessages(['current_password' => 'A senha atual está incorreta.']);
            }

            $administrador->definirSenha($dados['password']);
            DB::table('recuperacoes_senha')->where('administrador_id', $administrador->id)->delete();
        });

        Auth::logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('senha_redefinida', true);
    }
}
