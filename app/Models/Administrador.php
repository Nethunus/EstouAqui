<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Administrador extends Authenticatable
{
    use Notifiable;

    protected $table = 'administradores';

    public $timestamps = false;

    protected $authPasswordName = 'senha_hash';

    protected $rememberTokenName = 'token_lembrar_sessao';

    protected $hidden = ['senha_hash', 'token_lembrar_sessao'];

    public function definirSenha(string $senha): void
    {
        $this->senha_hash = Hash::make($senha);
        $this->setRememberToken(null);
        $this->save();
    }

    protected function casts(): array
    {
        return ['ativo' => 'boolean', 'ultimo_acesso_em' => 'datetime'];
    }
}
