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
            'forklift_type' => 'required|in:electric,fuel',
            'shift' => 'required',
            'shift_hours' => 'required',
            // 'group_id' => 'required',
            // 'sub_group_id' => 'required',
            'forklift_id' => 'required|exists:forklifts,id',
            'questions' => 'required|array'
        ];
    }
    public function inspectionGetValidationRules(): array
    {
        return [
            'forklift_id' => 'required|exists:forklifts,id',
        ];
    }

    public function questionsGetValidationRules(): array
    {
        return [
            // 'group_id' => 'required',
            // 'sub_group_id' => 'required',
            'type' => 'required|in:fuel,electric',
        ];
    }
}
