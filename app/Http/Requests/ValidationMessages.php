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


    public function inspectionValidationMessages(): array
    {
        return ([
            'required' => 'The :attribute field is required.',
            'string' => 'The :attribute field must be a string.',
            'array' => 'The :attribute field must be an array.',
            'max' => 'The :attribute field must not exceed :max characters.',
        ]);
    }


    public function inspectionGetValidationMessages(): array
    {
        return ([
            'forklift_id.required' => 'forklift id is required.',
            'forklift_id.exists' => 'forklift record not found.',
        ]);
    }

    public function driverFcmTokenUpdateValidationMessages(): array
    {
        return ([
            'fcm_token.required' => "fcm token is required",
        ]);
    }

    public function questionsGetValidationMessages(): array
    {
        return ([
            'group_id.required' => "group id is required",
            'sub_group_id.required' => "sub group id is required",
            'type.required' => "type is required",
            'type.in' => "type should be fuel or electric",
        ]);
    }
}
