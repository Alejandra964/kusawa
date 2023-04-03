<?php

namespace App\Http\Requests;


class ValidationRules
{
    public function driverLoginAuthenticationValidationRules(): array
    {
        return [
            'email' => 'required|email|exists:users,email,type,Forklift Operator',
            'password' => 'required',
        ];
    }

}
