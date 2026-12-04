<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NovaSenhaAdministrador implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $caracteres = mb_strlen($value);
        $erro = match (true) {
            $caracteres < 8 => 'Use pelo menos 8 caracteres.',
            $caracteres > 72 => 'Use até 72 caracteres.',
            ! preg_match('/^(?=.*\p{Lu})(?=.*[0-9])/us', $value) => 'Inclua ao menos uma letra maiúscula e um número.',
            str_contains($value, "\0") => 'A senha contém um caractere inválido.',
            strlen($value) > 72 => 'Use uma senha mais curta. Caracteres acentuados podem ocupar mais espaço.',
            default => null,
        };

        if ($erro !== null) {
            $fail($erro);
        }
    }
}
