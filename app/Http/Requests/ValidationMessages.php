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

    public function technicianLogInValidationMessages(): array
    {
        return ([
            'email.required' => "email is required",
            'email.email' => "Enter correct email address",
            'email.exists' => "Email not found",
            'password.required' => "password is required",
        ]);
    }

    public function updateProfileValidationMessages(): array
    {
        return ([
            'name' => "name is required",
            'phone' => "phone is required",
            'address' => "address is required",
            'email' => "email is required",
        ]);
    }

    public function updatePasswordValidationMessages(): array
    {
        return ([
            'old_password' => "old password is required",
            'password' => "password is required",
        ]);
    }

    public function maintenanceCreateValidationMessages(): array
    {
        return ([
            'equipment_id' => "equipment id is required",
            'preventive' => "preventive is required",
            'hour_meter' => "hour meter is required",
            'maintenance_type' => "maintenance type is required",
            'maintenance_reason' => "maintenance reason is required",
            'maintenance_workplace' => "maintenance workplace is required",
            'start_date' => "start date is required",
            'end_date' => "end date is required",
            'start_time' => "start time is required",
            'end_time' => "end time is required",
            'effective_work_hour ' => "effective work hour is required",
            'operational_equipment' => "operational equipment is required",
            'maintenance_company' => "maintenance company is required",
            'preformed_repair' => "preformed repair is required",
            'spare_part' => "spare part is required",
            'last_required_repair' => "last required repair is required", 
            'required_repair' => "required repair is required",
            'observation' => "observation is required",
            'description' => "description is required",
            'duration' => "description is required",
        ]);
    }

    public function maintenanceUpdateValidationMessages(): array
    {
        return ([
            'maintenance_id' => "maintenance id is required",
            'equipment_id' => "equipment id is required",
            'preventive' => "preventive is required",
            'hour_meter' => "hour meter is required",
            'maintenance_type' => "maintenance type is required",
            'maintenance_reason' => "maintenance reason is required",
            'maintenance_workplace' => "maintenance workplace is required",
            'start_date' => "start date is required",
            'end_date' => "end date is required",
            'start_time' => "start time is required",
            'end_time' => "end time is required",
            'effective_work_hour ' => "effective work hour is required",
            'operational_equipment' => "operational equipment is required",
            'maintenance_company' => "maintenance company is required",
            'preformed_repair' => "preformed repair is required",
            'spare_part' => "spare part is required",
            'last_required_repair' => "last required repair is required", 
            'required_repair' => "required repair is required",
            'observation' => "observation is required",
            'description' => "description is required",
            'duration' => "description is required",
        ]);
    }

    public function scanValidationMessages(): array
    {
        return ([
            'maintenance_id' => "maintenance id is required",
        ]);
    }

    public function maintenanceDeleteValidationMessages(): array
    {
        return ([
            'maintenance_id' => "maintenance id is required",
        ]);
    }

    public function maintenanceCompleteValidationMessages(): array
    {
        return ([
            'maintenance_id' => "maintenance id is required",
            'technician_comment' => "comment is required"
        ]);
    }

    public function maintenanceGetValidationMessages(): array
    {
        return ([
            'maintenance_id' => "maintenance id is required",
        ]);
    }
}
