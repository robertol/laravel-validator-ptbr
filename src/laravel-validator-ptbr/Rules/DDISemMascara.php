<?php

namespace ValidatorPTBr\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use ValidatorPTBr\Rules\Concerns\HasValidationRule;

/**
 * @author Roberto Oliveira <smuxbr@gmail.com>
 */
class DDISemMascara implements ValidationRule
{
    use HasValidationRule;

    public function passes($attribute, $value)
    {
        $value = preg_replace('/^\+/', '', $value);

        return preg_match('/^([1-9]\d{0,2})$/', $value) > 0;
    }

    public function message()
    {
        return 'O campo :attribute não é um DDI válido. Exemplo de DDI válido: 55';
    }
}
