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
    
    public function driverFcmTokenUpdateValidationRules(): array
    {
        return [
            'fcm_token' => 'required',
        ];
    }

    public function inspectionValidationRules(): array
    {
        return [
            // 'radiator_level' => 'required|string|max:255',
            // 'radiator_level_remark' => 'nullable|string|max:255',
            // 'engine_oil' => 'required|string|max:255',
            // 'engine_oil_remark' => 'nullable|string|max:255',
            'hydraulic_oil' => 'required|string|max:255',
            'hydraulic_oil_remark' => 'nullable|string|max:255',
            'brake_fluid' => 'required|string|max:255',
            'brake_fluid_remark' => 'nullable|string|max:255',
            'battery_electrolyte' => 'required|string|max:255',
            'battery_electrolyte_remark' => 'nullable|string|max:255',
            'fuel' => 'required|string|max:255',
            'fuel_remark' => 'nullable|string|max:255',
            'Leaks' => 'required|string|max:255',
            'Leaks_remark' => 'nullable|string|max:255',
            'mast_chains' => 'required|string|max:255',
            'mast_chains_remark' => 'nullable|string|max:255',
            'hydraulic_drive' => 'required|string|max:255',
            'hydraulic_drive_remark' => 'nullable|string|max:255',
            'hydraulic_hoses' => 'required|string|max:255',
            'hydraulic_hoses_remark' => 'nullable|string|max:255',
            'mirrors' => 'required|string|max:255',
            'mirrors_remark' => 'nullable|string|max:255',
            'pedals' => 'required|string|max:255',
            'pedals_remark' => 'nullable|string|max:255',
            'tires' => 'required|string|max:255',
            'tires_remark' => 'nullable|string|max:255',
            'forks' => 'required|string|max:255',
            'forks_remark' => 'nullable|string|max:255',
            'retro_horn' => 'required|string|max:255',
            'retro_horn_remark' => 'nullable|string|max:255',
            'flasher_beacon' => 'required|string|max:255',
            'flasher_beacon_remark' => 'nullable|string|max:255',
        ];
    }
    public function inspectionGetValidationRules(): array
    {
        return [
            'forklift_id' => 'required|exists:forklifts,id',
        ];
    }
}
