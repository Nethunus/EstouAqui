<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Rules\NovaSenhaAdministrador;
use App\Services\EnvioRecuperacaoSenha;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecuperacaoSenhaAdministradorController extends Controller
{
    public function criar(): View
    {
        return view('administrador.esqueci-senha');
    }

    public function enviar(Request $request, EnvioRecuperacaoSenha $envio): RedirectResponse
    {
        $dados = $request->validate(['email' => ['required', 'email', 'max:254']], [
            'email.required' => 'Informe seu e-mail institucional.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.max' => 'O e-mail pode ter até 254 caracteres.',
        ]);

        $envio->enviar(Administrador::where('email', mb_strtolower($dados['email'])));

        return redirect()->route('administrador.senha.solicitar')->with('recuperacao_solicitada', true);
    }

    public function editar(string $token): Response
    {
        $valido = DB::table('recuperacoes_senha')
            ->join('administradores', 'administradores.id', '=', 'recuperacoes_senha.administrador_id')
            ->where('administradores.ativo', true)
            ->where('token_hash', hash('sha256', $token, true))
            ->where('expira_em', '>', now())->exists();

        return response()->view('administrador.redefinir-senha', compact('token', 'valido'))
            ->header('Cache-Control', 'no-store')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function atualizar(Request $request, string $token): RedirectResponse
    {
        $dados = $request->validate(['password' => ['bail', 'required', 'string', new NovaSenhaAdministrador, 'confirmed']], [
            'password.required' => 'Informe a nova senha.',
            'password.string' => 'Informe uma senha válida.',
            'password.confirmed' => 'As senhas precisam ser iguais.',
        ]);

        $tokenHash = hash('sha256', $token, true);
        $recuperacao = DB::table('recuperacoes_senha')->where('token_hash', $tokenHash)->first();

        $alterada = $recuperacao && DB::transaction(function () use ($recuperacao, $tokenHash, $dados) {
            $administrador = Administrador::whereKey($recuperacao->administrador_id)
                ->where('ativo', true)->lockForUpdate()->first();

            if (! $administrador || ! DB::table('recuperacoes_senha')
                ->where('administrador_id', $administrador->id)->where('token_hash', $tokenHash)
                ->where('expira_em', '>', now())->delete()) {
                return false;
            }

            $administrador->definirSenha($dados['password']);

            return true;
        });

        if (! $alterada) {
            return redirect()->route('administrador.senha.redefinir', ['token' => $token]);
        }

        Auth::logoutCurrentDevice();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('senha_redefinida', true);
    }
}
