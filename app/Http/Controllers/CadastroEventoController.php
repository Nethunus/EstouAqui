<?php

namespace App\Http\Controllers;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class CadastroEventoController extends Controller
{
    public function index(Request $request): View
    {
        $busca = $request->query('busca');
        $busca = is_string($busca) ? Str::substr(trim($busca), 0, 255) : '';
        $certificado = $request->query('certificado');
        $certificado = in_array($certificado, ['com', 'sem'], true) ? $certificado : '';

        $consulta = DB::table('eventos')
            ->leftJoin('ofertas_certificado as oferta', 'oferta.evento_id', '=', 'eventos.id')
            ->select('eventos.*', 'oferta.modelo_codigo', 'oferta.percentual_minimo')
            ->selectSub(DB::table('atividades')->selectRaw('COUNT(*)')->whereColumn('atividades.evento_id', 'eventos.id'), 'total_atividades');

        if ($busca !== '') {
            $textoLiteral = strtr($busca, ['!' => '!!', '%' => '!%', '_' => '!_']);
            $consulta->whereRaw("eventos.nome LIKE ? ESCAPE '!'", ['%'.$textoLiteral.'%']);
        }

        if ($certificado === 'com') {
            $consulta->whereNotNull('oferta.evento_id');
        } elseif ($certificado === 'sem') {
            $consulta->whereNull('oferta.evento_id');
        }

        $eventos = $consulta->orderBy('eventos.nome')->orderBy('eventos.id')->paginate(12)
            ->appends(array_filter(compact('busca', 'certificado'), static fn ($valor) => $valor !== ''));

        return view('administrador.eventos.index', compact('eventos', 'busca', 'certificado'));
    }

    public function criar(): View
    {
        return view('administrador.eventos.criar');
    }

    public function armazenar(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);
        $baseSlug = Str::slug($dados['nome']) ?: 'evento';
        $slug = rtrim(Str::substr($baseSlug, 0, 164), '-').'-'.Str::lower((string) Str::ulid());
        $caminhoImagem = $this->guardarImagem($request);

        try {
            DB::transaction(function () use ($dados, $slug, $caminhoImagem) {
                $evento = DB::table('eventos')->insertGetId([
                    'nome' => $dados['nome'],
                    'slug' => $slug,
                    'imagem_caminho' => $caminhoImagem,
                ]);

                $this->salvarCertificado($evento, $dados);
            });
        } catch (Throwable $erro) {
            $this->apagarImagem($caminhoImagem);

            throw $erro;
        }

        return redirect()->route('administrador.eventos.index')->with('evento_criado', $dados['nome']);
    }

    public function editar(string $evento): View
    {
        return view('administrador.eventos.criar', [
            'evento' => $this->encontrarEvento($evento),
            'certificado' => DB::table('ofertas_certificado')->where('evento_id', $evento)->first(),
        ]);
    }

    public function atualizar(Request $request, string $evento): RedirectResponse
    {
        $this->encontrarEvento($evento);
        $dados = $this->validar($request);
        $novaImagem = $this->guardarImagem($request);

        try {
            $imagemAnterior = DB::transaction(function () use ($evento, $dados, $novaImagem) {
                $registro = DB::table('eventos')->lockForUpdate()->find($evento) ?? abort(404);
                $alteracoes = ['nome' => $dados['nome']];

                if ($novaImagem !== null || ! empty($dados['remover_imagem'])) {
                    $alteracoes['imagem_caminho'] = $novaImagem;
                }

                DB::table('eventos')->where('id', $registro->id)->update($alteracoes);
                $this->salvarCertificado($registro->id, $dados);

                return array_key_exists('imagem_caminho', $alteracoes) ? $registro->imagem_caminho : null;
            });
        } catch (Throwable $erro) {
            $this->apagarImagem($novaImagem);

            throw $erro;
        }

        $this->apagarImagem($imagemAnterior);

        return redirect()->route('administrador.eventos.index')->with('evento_atualizado', $dados['nome']);
    }

    public function imagem(string $evento): StreamedResponse
    {
        $caminho = $this->encontrarEvento($evento)->imagem_caminho;
        $disco = Storage::disk('public');
        abort_unless($caminho && $disco->exists($caminho), 404);

        return $disco->response($caminho, headers: ['Cache-Control' => 'private, no-cache']);
    }

    public function confirmarExclusao(string $evento): View
    {
        return view('administrador.eventos.excluir', [
            'evento' => $this->encontrarEvento($evento),
            'possuiVinculos' => $this->possuiVinculos($evento),
        ]);
    }

    public function destruir(string $evento): RedirectResponse
    {
        $registro = DB::transaction(function () use ($evento) {
            $registro = DB::table('eventos')->lockForUpdate()->find($evento) ?? abort(404);

            if ($this->possuiVinculos($evento)) {
                return null;
            }

            DB::table('eventos')->where('id', $registro->id)->delete();

            return $registro;
        });

        if ($registro === null) {
            return redirect()->route('administrador.eventos.excluir', $evento);
        }

        $this->apagarImagem($registro->imagem_caminho);

        return redirect()->route('administrador.eventos.index')->with('evento_excluido', $registro->nome);
    }

    private function encontrarEvento(string $id): object
    {
        return DB::table('eventos')->find($id) ?? abort(404);
    }

    private function possuiVinculos(string $evento): bool
    {
        return DB::table('atividades')->where('evento_id', $evento)->exists()
            || DB::table('ofertas_certificado')->where('evento_id', $evento)->exists();
    }

    private function validar(Request $request): array
    {
        $semCertificado = ! $request->boolean('certificado');

        return $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'imagem' => ['bail', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'remover_imagem' => ['sometimes', 'boolean'],
            'certificado' => ['sometimes', 'boolean'],
            'percentual_minimo' => [Rule::excludeIf($semCertificado), 'required', 'numeric', 'decimal:0,2', 'between:0.01,100'],
            'modelo_codigo' => [Rule::excludeIf($semCertificado), 'bail', 'required', 'string', 'max:100'],
        ], [
            'nome.required' => 'Informe o título do evento.',
            'nome.string' => 'Informe o título do evento como texto.',
            'nome.max' => 'O título do evento deve ter até 255 caracteres.',
            'imagem.image' => 'Selecione uma imagem JPEG, PNG, WebP ou GIF.',
            'imagem.mimes' => 'Selecione uma imagem JPEG, PNG, WebP ou GIF.',
            'imagem.max' => 'A imagem deve ter até 2 MB.',
            'imagem.uploaded' => 'O envio da imagem falhou. Selecione uma imagem de até 2 MB e tente novamente.',
            'certificado.boolean' => 'Selecione se o evento oferece certificado.',
            'percentual_minimo.required' => 'Informe o percentual mínimo de presença.',
            'percentual_minimo.numeric' => 'Informe um percentual válido.',
            'percentual_minimo.decimal' => 'Use até duas casas decimais no percentual.',
            'percentual_minimo.between' => 'O percentual deve ser maior que 0% e até 100%.',
            'modelo_codigo.required' => 'Informe o código do modelo de certificado.',
            'modelo_codigo.string' => 'Informe o código do modelo como texto.',
            'modelo_codigo.max' => 'O código do modelo deve ter até 100 caracteres.',
        ]);
    }

    private function salvarCertificado(int|string $evento, array $dados): void
    {
        if (! array_key_exists('certificado', $dados)) {
            return;
        }

        $oferta = DB::table('ofertas_certificado')->where('evento_id', $evento);
        $atual = (clone $oferta)->lockForUpdate()->first();
        $modelo = $dados['modelo_codigo'] ?? null;

        if ($atual && $atual->modelo_codigo !== $modelo
            && DB::table('solicitacoes_certificado')->where('modelo_codigo', $atual->modelo_codigo)->exists()) {
            throw ValidationException::withMessages([
                'certificado' => 'Este certificado já tem solicitações. Mantenha o certificado habilitado e preserve o modelo atual.',
            ]);
        }

        if ($modelo === null) {
            $oferta->delete();

            return;
        }

        if ($atual && $atual->modelo_codigo === $modelo) {
            $oferta->update(['percentual_minimo' => $dados['percentual_minimo']]);

            return;
        }

        try {
            DB::table('ofertas_certificado')->updateOrInsert(['evento_id' => $evento], [
                'modelo_codigo' => $modelo,
                'percentual_minimo' => $dados['percentual_minimo'],
                'chave_referencia' => $modelo,
                'mapeamento_campos' => '{}',
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['modelo_codigo' => 'Este modelo de certificado já está vinculado a outra oferta.']);
        }
    }

    private function guardarImagem(Request $request): ?string
    {
        $caminhoImagem = $request->file('imagem')?->store('eventos', 'public');

        if ($caminhoImagem === false) {
            throw ValidationException::withMessages([
                'imagem' => 'Não foi possível salvar a imagem. Tente novamente.',
            ]);
        }

        return $caminhoImagem;
    }

    private function apagarImagem(?string $caminho): void
    {
        if ($caminho !== null) {
            Storage::disk('public')->delete($caminho);
        }
    }
}
