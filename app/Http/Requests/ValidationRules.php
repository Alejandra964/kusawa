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

    public function technicianLogInValidationRules(): array
    {
        return [
            'email' => 'required|exists:users,email,type,Technician',
            'password' => 'required',
        ];
    }

    public function updateProfileValidationRules(): array
    {
        return [
            'name' => "required",
            'phone' => "required",
            'address' => "required",
            'email' => "required",
        ];
    }

    public function updatePasswordValidationRules(): array
    {
        return [
            'old_password' => "required",
            'password' => "required",
        ];
    }

    public function maintenanceCreateValidationRules(): array
    {
        return [
            'equipment_id' => "required",
            'hour_meter' => "required",
            'maintenance_type' => "required|in:corrective,preventive,general",
            'maintenance_reason' => "required",
            'maintenance_workplace' => "required",
            'start_date' => "required",
            'start_time' => "required",
            'last_required_repair' => "required",
            // 'description' => "required",
            // 'duration' => "required",
            // 'end_date' => "required",
            // 'end_time' => "required",
            // 'effective_work_hour' => "required",
            // 'operational_equipment' => "required",
            // 'maintenance_company' => "required",
            // 'preformed_repair' => "required",
            // 'spare_part' => "required",
            // 'required_repair' => "required",
            // 'observation' => "required",
        ];
    }

    public function maintenanceUpdateValidationRules(): array
    {
        return [
            'maintenance_id' => "required",
            'equipment_id' => "required",
            'hour_meter' => "required",
            'maintenance_type' => "required|in:corrective,preventive,general",
            'maintenance_reason' => "required",
            'maintenance_workplace' => "required",
            'start_date' => "required",
            'start_time' => "required",
            'last_required_repair' => "required",
            // 'description' => "required",
            // 'duration' => "required",
            // 'end_date' => "required",
            // 'end_time' => "required",
            // 'effective_work_hour' => "required",
            // 'operational_equipment' => "required",
            // 'maintenance_company' => "required",
            // 'preformed_repair' => "required",
            // 'spare_part' => "required",
            // 'required_repair' => "required",
            // 'observation' => "required",
        ];
    }

    public function scanValidationRules(): array
    {
        return [
            'reg_no' => "required",
        ];
    }

    public function getLastCompletedValidationRules(): array
    {
        return [
            'forklift_id' => "required|exists:forklifts,id",
            'type' => "required|in:0,1,2",
        ];
    }
  
    public function getGroupsValidationRules(): array
    {
        return [
            'type' => "required|in:1,2",
        ];
    }
    public function maintenanceDeleteValidationRules(): array
    {
        return [
            'maintenance_id' => "required",
        ];
    }
    public function maintenanceCompleteValidationRules(): array
    {
        return [
            'maintenance_id' => "required",
            'technician_comment' => "required", 
        ];
    }

    public function maintenanceGetValidationRules(): array
    {
        return [
            'maintenance_id' => "required",
        ];
    }

    public function postQueryValidationRules(): array
    {
        return [
            // 'emails' => "required",
            'title' => "required",
            'description' => "required",
            'forklift_id' => "required",
        ];
    }
}
