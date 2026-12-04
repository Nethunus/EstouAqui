<?php

namespace Tests\Feature;

use App\Models\Administrador;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CadastroEventoTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('eventos', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 255);
            $table->string('slug', 191)->unique();
            $table->string('imagem_caminho', 255)->nullable();
        });
        Schema::create('atividades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos');
        });
        Schema::create('ofertas_certificado', function (Blueprint $table) {
            $table->string('modelo_codigo')->primary();
            $table->foreignId('evento_id')->unique()->constrained('eventos');
            $table->decimal('percentual_minimo', 5, 2);
            $table->string('chave_referencia')->default('referencia-configurada');
            $table->json('mapeamento_campos')->default('{}');
        });
        Schema::create('solicitacoes_certificado', function (Blueprint $table) {
            $table->id();
            $table->string('modelo_codigo');
            $table->foreign('modelo_codigo')->references('modelo_codigo')->on('ofertas_certificado');
        });
    }

    public function test_exige_login_para_acessar_e_salvar_eventos(): void
    {
        $this->get(route('administrador.eventos.index'))->assertRedirect(route('login'));
        $this->get(route('administrador.eventos.criar'))->assertRedirect(route('login'));
        $this->post(route('administrador.eventos.armazenar'))->assertRedirect(route('login'));
        $this->get(route('administrador.eventos.editar', 1))->assertRedirect(route('login'));
        $this->get(route('administrador.eventos.imagem', 1))->assertRedirect(route('login'));
        $this->get(route('administrador.eventos.excluir', 1))->assertRedirect(route('login'));
        $this->patch(route('administrador.eventos.atualizar', 1))->assertRedirect(route('login'));
        $this->delete(route('administrador.eventos.destruir', 1))->assertRedirect(route('login'));
        $this->assertDatabaseCount('eventos', 0);
    }

    public function test_cadastra_eventos_sem_datas_e_com_titulos_repetidos(): void
    {
        $this->autenticarAdministrador();
        $formulario = route('administrador.eventos.criar');
        $lista = route('administrador.eventos.index');
        $dados = ['nome' => 'Oficina de Vídeo'];

        $this->get(route('administrador.painel'))->assertSee($lista);
        $this->get($lista)->assertSee($formulario);
        $this->get($formulario)->assertOk()
            ->assertSee('Criar Evento')
            ->assertSee('Habilitar certificado')
            ->assertSee('Imagem ou logotipo do evento (opcional)')
            ->assertDontSee('name="data_inicio"', false)
            ->assertDontSee('name="data_fim"', false);

        $this->followingRedirects()->post(route('administrador.eventos.armazenar'), $dados)
            ->assertOk()->assertSee('Lista de eventos cadastrados')->assertSee('Evento “Oficina de Vídeo” criado com sucesso.');
        $this->post(route('administrador.eventos.armazenar'), $dados)->assertRedirect($lista);

        $this->assertDatabaseHas('eventos', $dados + ['imagem_caminho' => null]);
        $this->assertDatabaseCount('eventos', 2);
        $this->assertSame(2, DB::table('eventos')->distinct()->count('slug'));
    }

    public function test_cadastra_evento_com_imagem_no_armazenamento_publico(): void
    {
        Storage::fake('public');
        $this->autenticarAdministrador();

        $this->post(route('administrador.eventos.armazenar'), [
            'nome' => 'Oficina de Vídeo',
            'imagem' => UploadedFile::fake()->image('logotipo.png'),
        ])->assertRedirect(route('administrador.eventos.index'))->assertSessionHasNoErrors();

        $caminho = DB::table('eventos')->where('nome', 'Oficina de Vídeo')->value('imagem_caminho');
        $this->assertNotNull($caminho);
        $this->assertStringStartsWith('eventos/', $caminho);
        Storage::disk('public')->assertExists($caminho);
    }

    public function test_rejeita_arquivo_que_nao_e_imagem_e_exibe_erro_com_titulo_preenchido(): void
    {
        Storage::fake('public');
        $this->autenticarAdministrador();
        $formulario = route('administrador.eventos.criar');
        $arquivo = UploadedFile::fake()->createWithContent('arquivo.txt', 'Arquivo de texto');

        $this->from($formulario)->post(route('administrador.eventos.armazenar'), [
            'nome' => 'Oficina de Vídeo',
            'imagem' => new UploadedFile($arquivo->getPathname(), 'logotipo.png', 'image/png', UPLOAD_ERR_OK, true),
        ])->assertRedirect($formulario)->assertSessionHasErrors('imagem');

        $this->get($formulario)->assertOk()
            ->assertSee('value="Oficina de Vídeo"', false)
            ->assertSee('Selecione uma imagem JPEG, PNG, WebP ou GIF.');
        $this->assertDatabaseCount('eventos', 0);
        Storage::disk('public')->assertDirectoryEmpty('eventos');
    }

    public function test_lista_eventos_e_combina_busca_literal_com_filtro_de_certificado(): void
    {
        $this->autenticarAdministrador();
        $certificado = $this->inserirEvento('Seminário 100%', 'seminario-100');
        $this->inserirEvento('Seminário 100 anos', 'seminario-100-anos');
        $this->inserirEvento('Seminário 50%', 'seminario-50');
        DB::table('atividades')->insert(['evento_id' => $certificado]);
        DB::table('ofertas_certificado')->insert([
            'evento_id' => $certificado,
            'modelo_codigo' => 'MODELO-100',
            'percentual_minimo' => 75.5,
        ]);

        $this->get(route('administrador.eventos.index'))->assertOk()
            ->assertSee('Seminário 50%')->assertSee('Seminário 100 anos')->assertSee('Seminário 100%')
            ->assertSee('1 atividade vinculada')->assertSee('75,5%');
        $this->get(route('administrador.eventos.index', ['busca' => '100%', 'certificado' => 'com']))->assertOk()
            ->assertSee('Seminário 100%')->assertDontSee('Seminário 100 anos')->assertDontSee('Seminário 50%');
        $this->get(route('administrador.eventos.index', ['certificado' => 'sem']))->assertOk()
            ->assertSee('Seminário 50%')->assertDontSee('Seminário 100%');
    }

    public function test_cadastra_evento_com_certificado_antes_de_vincular_atividades(): void
    {
        $this->autenticarAdministrador();

        $this->post(route('administrador.eventos.armazenar'), [
            'nome' => 'Semana MultiRio',
            'certificado' => '1',
            'modelo_codigo' => 'SEMANA-MR',
            'percentual_minimo' => '75.50',
        ])->assertRedirect(route('administrador.eventos.index'))->assertSessionHasNoErrors();

        $evento = DB::table('eventos')->where('nome', 'Semana MultiRio')->value('id');
        $this->assertNotNull($evento);
        $this->assertDatabaseHas('ofertas_certificado', ['evento_id' => $evento, 'modelo_codigo' => 'SEMANA-MR', 'percentual_minimo' => 75.5]);
        $this->assertDatabaseCount('atividades', 0);
        $this->get(route('administrador.eventos.index', ['certificado' => 'com']))
            ->assertOk()->assertSee('Certificado configurado (75,5%)')->assertSee('0 atividades vinculadas');
    }

    public function test_edita_certificado_sem_atividades_e_preserva_configuracao_com_solicitacoes(): void
    {
        $this->autenticarAdministrador();
        $evento = $this->inserirEvento('Semana MultiRio', 'semana-multirio');
        $editar = route('administrador.eventos.editar', $evento);
        $atualizar = route('administrador.eventos.atualizar', $evento);
        $dados = ['nome' => 'Semana MultiRio', 'certificado' => '1', 'modelo_codigo' => 'SEMANA-MR', 'percentual_minimo' => '80'];

        $this->patch($atualizar, $dados)->assertRedirect(route('administrador.eventos.index'))->assertSessionHasNoErrors();
        $this->get($editar)->assertOk()->assertSee('value="SEMANA-MR"', false);
        $this->assertDatabaseHas('ofertas_certificado', ['evento_id' => $evento, 'percentual_minimo' => 80]);
        $this->assertDatabaseCount('atividades', 0);

        DB::table('solicitacoes_certificado')->insert(['modelo_codigo' => 'SEMANA-MR']);
        $this->from($editar)->patch($atualizar, ['nome' => 'Título alterado', 'certificado' => '0'])
            ->assertRedirect($editar)->assertSessionHasErrors('certificado');
        $this->assertDatabaseHas('eventos', ['id' => $evento, 'nome' => 'Semana MultiRio']);
        $this->assertDatabaseHas('ofertas_certificado', ['evento_id' => $evento, 'modelo_codigo' => 'SEMANA-MR']);
    }

    public function test_valida_percentual_e_modelo_e_desfaz_cadastro_quando_codigo_ja_esta_vinculado(): void
    {
        $this->autenticarAdministrador();
        $evento = $this->inserirEvento('Evento anterior', 'evento-anterior');
        DB::table('ofertas_certificado')->insert(['evento_id' => $evento, 'modelo_codigo' => 'MODELO-EXISTENTE', 'percentual_minimo' => 75]);
        $armazenar = route('administrador.eventos.armazenar');
        $criar = route('administrador.eventos.criar');

        $this->from($criar)->post($armazenar, ['nome' => 'Novo evento', 'certificado' => '1', 'percentual_minimo' => '0'])
            ->assertRedirect($criar)->assertSessionHasErrors(['percentual_minimo', 'modelo_codigo']);

        $this->from($criar)->post($armazenar, [
            'nome' => 'Novo evento', 'certificado' => '1', 'percentual_minimo' => '75', 'modelo_codigo' => 'MODELO-EXISTENTE',
        ])->assertRedirect($criar)->assertSessionHasErrors('modelo_codigo');
        $this->assertDatabaseMissing('eventos', ['nome' => 'Novo evento']);
    }

    public function test_edita_titulo_e_imagem_preservando_o_link_do_evento(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('eventos/original.png', 'imagem anterior');
        $this->autenticarAdministrador();
        $evento = $this->inserirEvento('Evento original', 'evento-original', 'eventos/original.png');
        $editar = route('administrador.eventos.editar', $evento);
        $atualizar = route('administrador.eventos.atualizar', $evento);

        $this->get($editar)->assertOk()->assertSee('Evento original')->assertSee('Remover imagem atual');
        $this->get(route('administrador.eventos.imagem', $evento))->assertOk();
        $this->patch($atualizar, ['nome' => 'Novo título'])->assertRedirect(route('administrador.eventos.index'));
        $this->assertDatabaseHas('eventos', [
            'id' => $evento, 'nome' => 'Novo título', 'slug' => 'evento-original', 'imagem_caminho' => 'eventos/original.png',
        ]);

        $this->post($atualizar, [
            '_method' => 'PATCH', 'nome' => 'Novo título', 'imagem' => UploadedFile::fake()->image('nova.png'),
        ])->assertRedirect(route('administrador.eventos.index'));
        $novaImagem = DB::table('eventos')->where('id', $evento)->value('imagem_caminho');
        $this->assertNotNull($novaImagem);
        Storage::disk('public')->assertExists($novaImagem)->assertMissing('eventos/original.png');

        $this->patch($atualizar, ['nome' => 'Novo título', 'remover_imagem' => '1'])->assertRedirect(route('administrador.eventos.index'));
        $this->assertDatabaseHas('eventos', ['id' => $evento, 'imagem_caminho' => null]);
        Storage::disk('public')->assertMissing($novaImagem);
    }

    public function test_exclui_evento_apos_confirmacao_e_preserva_eventos_com_vinculos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('eventos/livre.png', 'imagem');
        $this->autenticarAdministrador();
        $livre = $this->inserirEvento('Evento livre', 'evento-livre', 'eventos/livre.png');
        $vinculado = $this->inserirEvento('Com atividade', 'com-atividade');
        $certificado = $this->inserirEvento('Com certificado', 'com-certificado');
        DB::table('atividades')->insert(['evento_id' => $vinculado]);
        DB::table('ofertas_certificado')->insert(['evento_id' => $certificado, 'modelo_codigo' => 'C1', 'percentual_minimo' => 100]);

        $this->get(route('administrador.eventos.excluir', $livre))->assertOk()->assertSee('Confirme a exclusão permanente');
        $this->assertDatabaseHas('eventos', ['id' => $livre]);
        $this->delete(route('administrador.eventos.destruir', $livre))->assertRedirect(route('administrador.eventos.index'));
        $this->assertDatabaseMissing('eventos', ['id' => $livre]);
        Storage::disk('public')->assertMissing('eventos/livre.png');

        foreach ([$vinculado, $certificado] as $bloqueado) {
            $confirmacao = route('administrador.eventos.excluir', $bloqueado);
            $this->delete(route('administrador.eventos.destruir', $bloqueado))->assertRedirect($confirmacao);
            $this->get($confirmacao)->assertOk()->assertSee('A exclusão está bloqueada');
            $this->assertDatabaseHas('eventos', ['id' => $bloqueado]);
        }
    }

    private function inserirEvento(string $nome, string $slug, ?string $imagem = null): int
    {
        return DB::table('eventos')->insertGetId(['nome' => $nome, 'slug' => $slug, 'imagem_caminho' => $imagem]);
    }

    private function autenticarAdministrador(): void
    {
        $this->actingAs((new Administrador)->forceFill([
            'id' => 1,
            'nome' => 'Carolina Mendes',
            'ativo' => true,
            'senha_hash' => Hash::make('Senha de teste 2026'),
        ]));
    }
}
