<?php

namespace App\Rules;

use Illuminate\Validation\Rules\Password;

class PasswordPolicy
{
    /**
     * Min 8 characters, at least one uppercase + one lowercase letter,
     * one number, and one symbol.
     */
    public static function rule(): Password
    {
        return Password::min(8)
            ->mixedCase()
            ->numbers()
            ->symbols();
    }
}
