<?php

namespace Tests\Feature;

use App\Models\Administrador;
use App\Notifications\LinkDeRecuperacao;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AutenticacaoAdministradorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('administradores', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('email')->unique();
            $table->string('senha_hash')->nullable();
            $table->boolean('ativo')->default(true);
            $table->dateTime('ultimo_acesso_em')->nullable();
            $table->string('token_lembrar_sessao', 100)->nullable();
        });

        Schema::create('recuperacoes_senha', function (Blueprint $table) {
            $table->foreignId('administrador_id')->primary()->constrained('administradores')->cascadeOnDelete();
            $table->binary('token_hash', length: 32, fixed: true)->unique();
            $table->dateTime('expira_em');
        });
    }

    public function test_apenas_administrador_ativo_inicia_e_encerra_sessao(): void
    {
        $senha = 'Senha de teste 2026';
        $administrador = $this->administrador(['senha_hash' => Hash::make($senha)]);

        $this->get(route('administrador.painel'))->assertRedirect(route('login'));
        $this->get(route('login'))->assertOk()->assertSee('Esqueci a senha');

        $this->from(route('login'))->post(route('administrador.login'), [
            'email' => $administrador->email, 'password' => 'incorreta',
        ])->assertSessionHasErrors('credenciais');
        $this->assertGuest();

        $this->post(route('administrador.login'), [
            'email' => strtoupper($administrador->email), 'password' => $senha, 'lembrar' => '1',
        ])->assertRedirect(route('administrador.painel'))->assertCookie(Auth::guard()->getRecallerName());
        $this->assertAuthenticatedAs($administrador);
        $this->assertNotNull($administrador->fresh()->ultimo_acesso_em);
        $this->get(route('administrador.painel'))->assertOk()->assertSee($administrador->nome);

        $this->post(route('administrador.sair'))->assertRedirect(route('login'));
        $this->assertGuest();

        $administrador->forceFill(['ativo' => false])->save();
        $this->from(route('login'))->post(route('administrador.login'), [
            'email' => $administrador->email, 'password' => $senha,
        ])->assertSessionHasErrors('credenciais');
        $this->assertGuest();
    }

    public function test_primeiro_acesso_define_senha_com_link_de_uso_unico(): void
    {
        Notification::fake();
        $administrador = $this->administrador();
        $this->get(route('administrador.senha.solicitar'))->assertOk()->assertSee('Enviar link de recuperação');
        $this->post(route('administrador.senha.enviar'), ['email' => $administrador->email]);

        $notificacao = Notification::sent($administrador, LinkDeRecuperacao::class)->sole();
        $link = $notificacao->toMail($administrador)->actionUrl;
        $this->assertSame(route('administrador.senha.redefinir', ['token' => $notificacao->token]), $link);
        $this->assertSame(hash('sha256', $notificacao->token, true), DB::table('recuperacoes_senha')->value('token_hash'));
        $this->get($link)->assertOk()->assertSee('Salvar nova senha');

        $senha = 'Senha de teste 2026';
        $this->post($link, ['password' => $senha, 'password_confirmation' => $senha])
            ->assertRedirect(route('login'))->assertSessionHas('senha_redefinida');
        $this->assertTrue(Hash::check($senha, $administrador->fresh()->senha_hash));
        $this->get($link)->assertSee('Este link é inválido, expirou ou já foi usado.');

        $outraSenha = 'Outra senha 2026';
        $this->post($link, ['password' => $outraSenha, 'password_confirmation' => $outraSenha])->assertRedirect($link);
        $this->assertTrue(Hash::check($senha, $administrador->fresh()->senha_hash));
    }

    public function test_recuperacao_preserva_privacidade_e_rejeita_link_expirado(): void
    {
        Notification::fake();
        $administrador = $this->administrador();
        $inativo = $this->administrador(['email' => 'inativo@example.org', 'ativo' => false]);

        $rota = route('administrador.senha.enviar');
        foreach ([$administrador->email, $inativo->email, 'desconhecido@example.org'] as $email) {
            $this->post($rota, ['email' => $email])
                ->assertRedirect(route('administrador.senha.solicitar'))->assertSessionHas('recuperacao_solicitada', true);
        }

        Notification::assertCount(1);
        $token = Notification::sent($administrador, LinkDeRecuperacao::class)->sole()->token;
        $link = route('administrador.senha.redefinir', ['token' => $token]);

        $this->travel(30)->minutes();
        $this->get($link)->assertSee('Este link é inválido, expirou ou já foi usado.');
        $this->post($link, ['password' => 'Nova senha 2026', 'password_confirmation' => 'Nova senha 2026'])
            ->assertRedirect($link);
        $this->assertNull($administrador->fresh()->senha_hash);
    }

    public function test_recuperacao_renderiza_e_envia_o_email_com_a_url_configurada(): void
    {
        config(['app.url' => 'https://estouaqui.example.org/app']);
        $administrador = $this->administrador();

        $this->post(route('administrador.senha.enviar'), ['email' => $administrador->email])
            ->assertSessionHas('recuperacao_solicitada', true);

        $email = Mail::mailer('array')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
        $this->assertSame($administrador->email, $email->getTo()[0]->getAddress());
        $this->assertMatchesRegularExpression(
            '~https://estouaqui\.example\.org/app/administrador/redefinir-senha/[a-f0-9]{64}~',
            $email->getHtmlBody(),
        );
    }

    public function test_home_autenticada_tem_apenas_a_estrutura_e_o_gerenciamento_exige_login(): void
    {
        $nomeRota = 'administrador.gerenciamento.index';
        $this->get(route($nomeRota))->assertRedirect(route('login'));
        $this->post(route('administrador.gerenciamento.armazenar'))->assertRedirect(route('login'));

        $administrador = $this->administrador(['senha_hash' => Hash::make('Senha de teste 2026')]);
        $this->actingAs($administrador)->get(route('administrador.painel'))
            ->assertOk()->assertSee($administrador->nome)->assertSee('Prefeitura da Cidade do Rio de Janeiro')
            ->assertSee(route($nomeRota))->assertDontSee('Administradores do sistema');
    }

    public function test_troca_de_senha_exige_sessao_senha_atual_e_confirmacao(): void
    {
        $formulario = route('administrador.senha.trocar');
        $alteracao = route('administrador.senha.alterar');
        $senha = 'Senha atual 2026';
        $novaSenha = 'Nova senha 2026';
        $this->get($formulario)->assertRedirect(route('login'));
        $this->patch($alteracao)->assertRedirect(route('login'));

        $administrador = $this->administrador(['senha_hash' => Hash::make($senha)]);
        $this->actingAs($administrador)->get(route('administrador.painel'))->assertSee($formulario);
        $this->get($formulario)->assertOk()->assertSee('Senha atual')->assertSee('Confirmar nova senha');

        $this->from($formulario)->patch($alteracao, [
            'current_password' => 'Senha incorreta', 'password' => $novaSenha, 'password_confirmation' => $novaSenha,
        ])->assertRedirect($formulario)->assertSessionHasErrors('current_password')
            ->assertSessionMissing('_old_input.current_password')->assertSessionMissing('_old_input.password');

        $this->from($formulario)->patch($alteracao, [
            'current_password' => $senha, 'password' => 'notempo', 'password_confirmation' => 'notempo',
        ])->assertSessionHasErrors('password');

        $this->from($formulario)->patch($alteracao, [
            'current_password' => $senha, 'password' => $novaSenha, 'password_confirmation' => 'Senha diferente 2026',
        ])->assertSessionHasErrors('password')->assertSessionMissing('_old_input.password_confirmation');

        $this->assertAuthenticatedAs($administrador);
        $this->assertTrue(Hash::check($senha, $administrador->fresh()->senha_hash));
    }

    public function test_troca_de_senha_revoga_recuperacao_e_exige_novo_login(): void
    {
        $senha = ' Senha atual 2026 ';
        $novaSenha = ' Nova senha 2026 ';
        $administrador = $this->administrador(['senha_hash' => Hash::make($senha)]);
        $hashSessaoAnterior = Auth::guard('web')->hashPasswordForCookie($administrador->getAuthPassword());
        DB::table('recuperacoes_senha')->insert([
            'administrador_id' => $administrador->id,
            'token_hash' => hash('sha256', 'link anterior', true),
            'expira_em' => now()->addMinutes(30),
        ]);

        $login = route('administrador.login');
        $this->post($login, ['email' => $administrador->email, 'password' => $senha, 'lembrar' => '1'])
            ->assertRedirect(route('administrador.painel'));
        $this->assertNotNull($administrador->fresh()->token_lembrar_sessao);

        $this->patch(route('administrador.senha.alterar'), [
            'current_password' => $senha, 'password' => $novaSenha, 'password_confirmation' => $novaSenha,
        ])->assertRedirect(route('login'))->assertSessionHas('senha_redefinida');

        $this->assertGuest();
        $this->assertNull($administrador->fresh()->token_lembrar_sessao);
        $this->assertDatabaseMissing('recuperacoes_senha', ['administrador_id' => $administrador->id]);
        $this->post($login, ['email' => $administrador->email, 'password' => $senha])->assertSessionHasErrors('credenciais');
        $this->post($login, ['email' => $administrador->email, 'password' => $novaSenha])->assertRedirect(route('administrador.painel'));
        $this->assertAuthenticatedAs($administrador);

        $this->withSession(['password_hash_web' => $hashSessaoAnterior])->get(route('administrador.painel'))
            ->assertRedirect(route('login'));
    }

    public function test_gerenciamento_cadastra_edita_e_filtra_administradores(): void
    {
        $responsavel = $this->administrador(['senha_hash' => Hash::make('Senha de teste 2026')]);
        $this->actingAs($responsavel);
        $lista = route('administrador.gerenciamento.index');
        $cadastro = route('administrador.gerenciamento.index', ['novo' => 1]);
        $this->get($cadastro)->assertOk()->assertSee('Salvar administrador');

        $dados = ['nome' => 'Rafael Tavares', 'email' => 'RAFAEL@example.org'];
        $this->from($cadastro)->post(route('administrador.gerenciamento.armazenar'), $dados)->assertRedirect($lista);
        $this->assertDatabaseHas('administradores', ['email' => 'rafael@example.org', 'senha_hash' => null, 'ativo' => true]);
        $this->from($cadastro)->post(route('administrador.gerenciamento.armazenar'), $dados)->assertSessionHasErrors('email');

        $conta = Administrador::where('email', 'rafael@example.org')->firstOrFail();
        $editar = route('administrador.gerenciamento.editar', $conta);
        $this->get($editar)->assertOk()->assertSee('Editar administrador')->assertSee('rafael@example.org');
        $this->from($editar)->patch(route('administrador.gerenciamento.atualizar', $conta), [
            'nome' => 'Rafael de Souza', 'email' => 'souza@example.org',
        ])->assertRedirect($lista);

        $this->get(route('administrador.gerenciamento.index', ['busca' => 'souza@', 'status' => 'pendentes']))
            ->assertOk()->assertSee('Rafael de Souza')->assertDontSee($responsavel->email);
        $this->get(route('administrador.gerenciamento.index', ['busca' => 'souza@', 'status' => 'ativos']))
            ->assertOk()->assertSee('Nenhum administrador encontrado.');
    }

    public function test_gerenciamento_envia_redefinicao_e_revoga_o_link_ao_desativar_a_conta(): void
    {
        Notification::fake();
        $responsavel = $this->administrador(['senha_hash' => Hash::make('Senha de teste 2026')]);
        $conta = $this->administrador(['nome' => 'Rafael Tavares', 'email' => 'rafael@example.org']);
        $this->actingAs($responsavel);
        $lista = route('administrador.gerenciamento.index');

        $envio = route('administrador.gerenciamento.redefinicao', $conta);
        $this->from($lista)->post($envio)->assertSessionHas('sucesso');
        Notification::assertSentTo($conta, LinkDeRecuperacao::class);
        $this->assertDatabaseHas('recuperacoes_senha', ['administrador_id' => $conta->id]);

        $this->from($lista)->patch(route('administrador.gerenciamento.status', $responsavel), ['ativo' => 0])
            ->assertSessionHasErrors('status');
        $this->assertTrue($responsavel->fresh()->ativo);

        $status = route('administrador.gerenciamento.status', $conta);
        $this->from($lista)->patch($status, ['ativo' => 0])->assertSessionHas('sucesso');
        $this->assertFalse($conta->fresh()->ativo);
        $this->assertDatabaseMissing('recuperacoes_senha', ['administrador_id' => $conta->id]);
        $this->from($lista)->post($envio)->assertSessionHasErrors('redefinicao');
        Notification::assertCount(1);

        $this->from($lista)->patch($status, ['ativo' => 1])->assertSessionHas('sucesso');
        $this->assertTrue($conta->fresh()->ativo);
    }

    private function administrador(array $atributos = []): Administrador
    {
        $administrador = new Administrador;
        $administrador->forceFill($atributos + ['nome' => 'Carolina Mendes', 'email' => 'carolina@example.org'])->save();

        return $administrador->refresh();
    }
}
