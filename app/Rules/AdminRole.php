<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\User;

class AdminRole implements Rule
{
    public function passes($attribute, $value)
    {
        return User::where('id', $value)->where('role', 'admin')->exists();
    }

    public function message()
    {
        return 'The selected adminId must refer to a user with an admin role.';
    }
}

