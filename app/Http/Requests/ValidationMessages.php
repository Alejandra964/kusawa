<?php

namespace App\Http\Requests;


class ValidationMessages 
{


    public function driverLoginAuthenticationValidationMessages(): array
    {
        return ([
            'email.required' => "email is required",
            'email.email' => "Enter correct email address",
            'email.exists' => "Email not found",
            'password.required' => "password is required",
        ]);
    }




}
