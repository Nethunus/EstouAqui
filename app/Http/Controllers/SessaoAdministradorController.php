<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SessaoAdministradorController extends Controller
{
    public function criar(Request $request): View|RedirectResponse
    {
        if ($request->user()?->ativo && $request->user()->getAuthPassword()) {
            return redirect()->route('administrador.painel');
        }

        return view('administrador.login');
    }

    public function armazenar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'email.required' => 'Informe seu e-mail institucional.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.max' => 'O e-mail pode ter até 254 caracteres.',
            'password.required' => 'Informe sua senha.',
            'password.string' => 'Informe uma senha válida.',
            'password.max' => 'Informe uma senha válida.',
        ]);

        $email = mb_strtolower($dados['email']);
        $credenciais = ['email' => $email, 'password' => $dados['password'], 'ativo' => true];

        if (! Auth::attempt($credenciais, $request->boolean('lembrar'))) {
            return back()->withErrors(['credenciais' => 'E-mail ou senha inválidos.'])->withInput($request->only('email', 'lembrar'));
        }

        $request->session()->regenerate();
        $administrador = $request->user();
        $request->session()->put('password_hash_web', Auth::guard('web')->hashPasswordForCookie($administrador->getAuthPassword()));
        $administrador->ultimo_acesso_em = now();
        $administrador->save();

        return redirect()->intended(route('administrador.painel'));
    }

    public function destruir(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
