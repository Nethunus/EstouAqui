<?php

namespace App\Services;

use App\Models\Administrador;
use App\Notifications\LinkDeRecuperacao;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class EnvioRecuperacaoSenha
{
    public const ENVIADO = 'enviado';

    public const INDISPONIVEL = 'indisponivel';

    public const AGUARDE = 'aguarde';

    public const FALHOU = 'falhou';

    /** @param Builder<Administrador> $contas */
    public function enviar(Builder $contas): string
    {
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token, true);

        $resultado = DB::transaction(function () use ($contas, $tokenHash) {
            $administrador = $contas->where('ativo', true)->lockForUpdate()->first();

            if (! $administrador) {
                return self::INDISPONIVEL;
            }

            $agora = now();
            $recuperacoes = DB::table('recuperacoes_senha')->where('administrador_id', $administrador->id);

            if ((clone $recuperacoes)->where('expira_em', '>', $agora->copy()->addMinutes(29))->exists()) {
                return self::AGUARDE;
            }

            $recuperacoes->updateOrInsert(['administrador_id' => $administrador->id], [
                'token_hash' => $tokenHash,
                'expira_em' => $agora->addMinutes(30),
            ]);

            return $administrador;
        });

        if (! $resultado instanceof Administrador) {
            return $resultado;
        }

        try {
            $resultado->notify(new LinkDeRecuperacao($token));
        } catch (TransportExceptionInterface $erro) {
            report($erro);
            DB::table('recuperacoes_senha')->where('administrador_id', $resultado->id)
                ->where('token_hash', $tokenHash)->delete();

            return self::FALHOU;
        }

        return self::ENVIADO;
    }
}
