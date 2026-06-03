<?php

namespace ValidatorPTBr\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use ValidatorPTBr\Rules\Concerns\HasValidationRule;

/**
 * @author Wallace Maxters <wallacemaxters@gmail.com>
 */
class Telefone implements ValidationRule
{
    use HasValidationRule;

    /**
     * Valida o formato do telefone
     * 
     * @param string $attribute
     * @param string $value
     * @return boolean
    */
    public function passes($attribute, $value)
    {
        return preg_match('/^\d{4}-\d{4}$/', $value) > 0;
    }


    public function message()
    {
    	return 'O campo :attribute não é um telefone válido.';
    }
}