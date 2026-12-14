<?php

namespace App\Rules;

use App\Support\Phone;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Phone::isValid(is_string($value) ? $value : null)) {
            $fail('Numéro de téléphone invalide : 10 chiffres pour la Côte d\'Ivoire (ex. 07 00 00 00 00), ou +indicatif pour un autre pays.');
        }
    }
}
