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
            'name.required' => "name is required",
            'phone.required' => "phone is required",
            'address.required' => "address is required",
            'email.required' => "email is required",
        ]);
    }

    public function updatePasswordValidationMessages(): array
    {
        return ([
            'old_password.required' => "old password is required",
            'password.required' => "password is required",
        ]);
    }

    public function maintenanceCreateValidationMessages(): array
    {
        return ([
            'equipment_id.required' => "equipment id is required",
            'hour_meter.required' => "hour meter is required",
            'maintenance_type.required' => "maintenance type is required",
            'maintenance_type.in' => "Maintenance type must be one of: corrective, preventive, general",
            'maintenance_reason.required' => "maintenance reason is required",
            'maintenance_workplace.required' => "maintenance workplace is required",
            'start_date.required' => "start date is required",
            'start_time.required' => "start time is required",
            'last_required_repair.required' => "last required repair is required", 
            'description.required' => "description is required",
            'duration.required' => "duration is required",
            // 'end_date.required' => "end date is required",
            // 'end_time.required' => "end time is required",
            // 'effective_work_hour .required' => "effective work hour is required",
            // 'operational_equipment.required' => "operational equipment is required",
            // 'maintenance_company.required' => "maintenance company is required",
            // 'preformed_repair.required' => "preformed repair is required",
            // 'spare_part.required' => "spare part is required",
            // 'required_repair.required' => "required repair is required",
            // 'observation.required' => "observation is required",
        ]);
    }

    public function maintenanceUpdateValidationMessages(): array
    {
        return ([
            'maintenance_id.required' => "maintenance id is required",
            'equipment_id.required' => "equipment id is required",
            'hour_meter.required' => "hour meter is required",
            'maintenance_type.required' => "maintenance type is required",
            'maintenance_type.in' => "Maintenance type must be one of: corrective, preventive, general",
            'maintenance_reason.required' => "maintenance reason is required",
            'maintenance_workplace.required' => "maintenance workplace is required",
            'start_date.required' => "start date is required",
            'start_time.required' => "start time is required",
            'last_required_repair.required' => "last required repair is required", 
            'description.required' => "description is required",
            'duration.required' => "duration is required",
            // 'end_date.required' => "end date is required",
            // 'end_time.required' => "end time is required",
            // 'effective_work_hour .required' => "effective work hour is required",
            // 'operational_equipment.required' => "operational equipment is required",
            // 'maintenance_company.required' => "maintenance company is required",
            // 'preformed_repair.required' => "preformed repair is required",
            // 'spare_part.required' => "spare part is required",
            // 'required_repair.required' => "required repair is required",
            // 'observation.required' => "observation is required",
        ]);
    }

    public function scanValidationMessages(): array
    {
        return ([
            'reg_no.required' => "registration number is required",
        ]);
    }
    public function getLastCompletedValidationMessages(): array
    {
        return ([
            'forklift_id.required' => "forklift id is required",
            'type.required' => "type is required 0 for general, 1 for preventive, 2 for corrective ",
        ]);
    }
    public function getGroupsValidationMessages(): array
    {
        return ([
            'type.required' => "type is required 1 or 2 ",
        ]);
    }

    public function maintenanceDeleteValidationMessages(): array
    {
        return ([
            'maintenance_id.required' => "maintenance id is required",
        ]);
    }

    public function maintenanceCompleteValidationMessages(): array
    {
        return ([
            'maintenance_id.required' => "maintenance id is required",
            'technician_comment.required' => "comment is required"
        ]);
    }

    public function maintenanceGetValidationMessages(): array
    {
        return ([
            'maintenance_id.required' => "maintenance id is required",
        ]);
    }

    public function postQueryValidationMessages(): array
    {
        return ([
            // 'emails.required' => "emails is required",
            'title.required' => "title is required",
            'description.required' => "description is required",
            'forklift_id.required' => "forklift_id is required",
        ]);
    }
}
