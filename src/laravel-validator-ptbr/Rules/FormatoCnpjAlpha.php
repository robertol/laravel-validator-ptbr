<?php

namespace ValidatorPTBr\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use ValidatorPTBr\Rules\Concerns\HasValidationRule;

/**
 * @author Roberto Oliveira <smuxbr@gmail.com>
 */
class FormatoCnpjAlpha implements ValidationRule
{
    use HasValidationRule;

    public function passes($attribute, $value)
    {
        return preg_match('/^[0-9A-Z]{2}\.[0-9A-Z]{3}\.[0-9A-Z]{3}\/[0-9A-Z]{4}-\d{2}$/', $value) > 0;
    }

    public function message()
    {
        return 'O campo :attribute não possui o formato válido de CNPJ alfanumérico.';
    }
}
