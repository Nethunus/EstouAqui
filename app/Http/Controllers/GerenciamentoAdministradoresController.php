<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use App\Services\EnvioRecuperacaoSenha;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GerenciamentoAdministradoresController extends Controller
{
    public function index(Request $request, ?Administrador $administrador = null): View
    {
        $busca = $request->query('busca');
        $busca = is_string($busca) ? mb_substr(trim($busca), 0, 254) : '';
        $status = $request->query('status');
        $consulta = Administrador::query();

        if ($busca !== '') {
            $termo = '%'.strtr(mb_strtolower($busca), ['!' => '!!', '%' => '!%', '_' => '!_']).'%';
            $consulta->whereRaw("(LOWER(nome) LIKE ? ESCAPE '!' OR LOWER(email) LIKE ? ESCAPE '!')", [$termo, $termo]);
        }

        match ($status) {
            'ativos' => $consulta->where('ativo', true)->whereNotNull('senha_hash'),
            'inativos' => $consulta->where('ativo', false),
            'pendentes' => $consulta->where('ativo', true)->whereNull('senha_hash'),
            default => null,
        };

        $totais = Administrador::selectRaw('COUNT(*) AS total, COUNT(CASE WHEN ativo = 1 AND senha_hash IS NOT NULL THEN 1 END) AS ativos')->first();
        $administradores = $consulta->orderBy('nome')->orderBy('id')->get();
        $exibirFormulario = $administrador !== null || $request->boolean('novo');

        return view('administrador.gerenciamento', compact('administradores', 'totais', 'busca', 'status', 'administrador', 'exibirFormulario'));
    }

    public function armazenar(Request $request): RedirectResponse
    {
        $dados = $this->validarDados($request);

        try {
            (new Administrador)->forceFill($dados)->save();
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['email' => 'Já existe uma conta com este e-mail.'])->withInput();
        }

        return redirect()->route('administrador.gerenciamento.index')->with('sucesso', 'Administrador cadastrado. O titular pode definir a senha pelo fluxo de primeiro acesso.');
    }

    public function atualizar(Request $request, Administrador $administrador): RedirectResponse
    {
        $dados = $this->validarDados($request, $administrador);

        try {
            DB::transaction(function () use ($administrador, $dados) {
                $conta = Administrador::whereKey($administrador->id)->lockForUpdate()->firstOrFail();
                $conta->forceFill($dados);

                if ($conta->isDirty('email')) {
                    DB::table('recuperacoes_senha')->where('administrador_id', $conta->id)->delete();
                }

                $conta->save();
            });
        } catch (UniqueConstraintViolationException) {
            return back()->withErrors(['email' => 'Já existe uma conta com este e-mail.'])->withInput();
        }

        return redirect()->route('administrador.gerenciamento.index')->with('sucesso', 'Dados do administrador atualizados.');
    }

    public function status(Request $request, Administrador $administrador): RedirectResponse
    {
        $request->validate(['ativo' => ['required', 'boolean']]);
        $ativar = $request->boolean('ativo');
        $responsavel = $request->user();

        if (! $ativar && $responsavel->is($administrador)) {
            return back()->withErrors(['status' => 'Você precisa de outra conta administrativa para desativar a sua.']);
        }

        DB::transaction(function () use ($responsavel, $administrador, $ativar) {
            $contas = Administrador::whereKey([$responsavel->id, $administrador->id])
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            abort_unless($contas->get($responsavel->id)?->ativo, 403);
            $conta = $contas->get($administrador->id);
            abort_unless($conta, 404);

            if (! $ativar) {
                $conta->setRememberToken(null);
                DB::table('recuperacoes_senha')->where('administrador_id', $conta->id)->delete();
            }

            $conta->ativo = $ativar;
            $conta->save();
        });

        return back()->with('sucesso', $ativar ? 'Conta ativada.' : 'Conta desativada.');
    }

    public function redefinicao(Administrador $administrador, EnvioRecuperacaoSenha $envio): RedirectResponse
    {
        return match ($envio->enviar(Administrador::whereKey($administrador->id))) {
            EnvioRecuperacaoSenha::ENVIADO => back()->with('sucesso', 'As instruções foram enviadas para o e-mail cadastrado.'),
            EnvioRecuperacaoSenha::AGUARDE => back()->withErrors(['redefinicao' => 'Aguarde um minuto entre envios para a mesma conta.']),
            EnvioRecuperacaoSenha::INDISPONIVEL => back()->withErrors(['redefinicao' => 'Ative a conta para enviar o link de recuperação.']),
            default => back()->withErrors(['redefinicao' => 'O envio falhou. Tente novamente.']),
        };
    }

    private function validarDados(Request $request, ?Administrador $administrador = null): array
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => mb_strtolower($request->input('email'))]);
        }

        $emailUnico = Rule::unique('administradores', 'email');
        if ($administrador) {
            $emailUnico->ignore($administrador);
        }

        return $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:254', $emailUnico],
        ], [
            'nome.required' => 'Informe o nome completo.',
            'nome.string' => 'Informe um nome válido.',
            'nome.max' => 'O nome pode ter até 255 caracteres.',
            'email.required' => 'Informe o e-mail institucional.',
            'email.email' => 'Informe um endereço de e-mail válido.',
            'email.max' => 'O e-mail pode ter até 254 caracteres.',
            'email.unique' => 'Já existe uma conta com este e-mail.',
        ]);
    }
}
