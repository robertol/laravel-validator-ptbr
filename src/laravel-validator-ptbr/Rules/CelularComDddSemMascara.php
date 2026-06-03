<?php

namespace ValidatorPTBr\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use ValidatorPTBr\Rules\Concerns\HasValidationRule;

/**
 * @author Roberto Oliveira <smuxb@gmail.com>
 */
class CelularComDddSemMascara implements ValidationRule
{
    use HasValidationRule;

    public function passes($attribute, $value)
    {
        return preg_match('/^[1-9]{2}\s?\d{4,5}\d{4}$/', $value) > 0;
    }

    public function message()
    {
        return 'O campo :attribute não é um celular com DDD válido.';
    }
}
