<?php

namespace App\Http\Requests;


class ValidationRules
{
    public function driverLoginAuthenticationValidationRules(): array
    {
        return [
            'email' => 'required|exists:users,email,type,Forklift Operator',
            'password' => 'required',
        ];
    }
    
    public function driverFcmTokenUpdateValidationRules(): array
    {
        return [
            'fcm_token' => 'required',
        ];
    }

    public function inspectionValidationRules(): array
    {
        return [
            'questions' => 'required|array'
        ];
    }
    public function inspectionGetValidationRules(): array
    {
        return [
            'forklift_id' => 'required|exists:forklifts,id',
        ];
    }
}
