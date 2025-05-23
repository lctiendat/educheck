<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class OnlyLettersAndSpacesRule implements ValidationRule
{
    public function __construct(protected ?string $label = null) {}

    /**
     * Run the validation rule.
     *
     * @param  string   $attribute
     * @param  mixed    $value
     * @param  \Closure $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!is_string($value) || !preg_match('/^[\pL\s]+$/u', $value)) {
            $label = $this->label ?? str_replace('_', ' ', $attribute);
            $fail("The {$label} may only contain letters and spaces.");
        }
    }
}
