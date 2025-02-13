<?php

namespace App\Http\Controllers\API\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Validate;
use App\Http\Requests\ValidationMessages;
use App\Http\Requests\ValidationRules;
use App\Http\Resources\ErrorResource;
use App\Models\Maintenance;
use Illuminate\Http\Request;
use stdClass;
use URL;

class MaintenanceController extends Controller
{
    protected $rules;
    protected $validationMessages;

    public function __construct(ValidationRules $rules, ValidationMessages $validationMessages)
    {
        $this->rules = $rules;
        $this->validationMessages = $validationMessages;
    }

    public function noTokenFound()
    {
        $response = new stdClass();
        $response->status_code = "401";
        $response->message = "Unauthorized";
        $response->error = "user access token is required";
        $response->data = "";
        return response()->json($response, $response->status_code);
    }

    public function apiJsonResponse($code, $message, $data, $error)
    {
        $response = new stdClass();
        $response->status_code = $code;
        $response->message = $message;
        $response->error = $error;
        $response->data = $data;
        return response()->json($response, $response->status_code);
    }

    public function get(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceGetValidationRules(), $this->validationMessages->maintenanceGetValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = Maintenance::where('technician', $request->user()->id)->where('forklift_id', $request->equipment_ids)->first();
            $maintenance->image = URL::asset($maintenance->image);

            if (!$maintenance) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }

            return $this->apiJsonResponse(200, "Data Found", $maintenance, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function create(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceCreateValidationRules(), $this->validationMessages->maintenanceCreateValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = new Maintenance();
            $maintenance->technician = $request->user()->id;
            $maintenance->forklift_id = $request->equipment_id;
            $maintenance->hour_meter = $request->hour_meter;
            $maintenance->type = $request->maintenance_type;
            $maintenance->reason = $request->maintenance_reason;
            $maintenance->workplace = $request->maintenance_workplace;
            $maintenance->start_date = $request->start_date;
            $maintenance->end_date = $request->end_date;
            $maintenance->start_time = $request->start_time;
            $maintenance->end_time = $request->end_time;
            $maintenance->effective_work_hour = $request->effective_work_hour;
            $maintenance->operational_eq = $request->operational_equipment;
            $maintenance->maintenance_company = $request->maintenance_company;
            $maintenance->performed_repair = $request->preformed_repair;
            $maintenance->spare_part = $request->spare_part;
            $maintenance->last_required_repair = $request->last_required_repair;
            $maintenance->required_repair = $request->required_repair;
            $maintenance->observation = $request->observation;
            $maintenance->status = 0;
            if ($request->image) {
                $base64image = $request->input('image');
                if ($base64image) {
                    $base64image = preg_replace('#^data:image/[^;]+;base64,#', '', $base64image);
                    $imageData = base64_decode($base64image);
                    if ($imageData !== false) {
                        $filename = uniqid() . '.jpg';
                        $savePath = public_path('assets/media/user-profile-images');
                        if (!file_exists($savePath)) {
                            mkdir($savePath, 0777, true);
                        }
                        $fullPath = $savePath . '/' . $filename;
                        file_put_contents($fullPath, $imageData);
                        $maintenance->image = 'assets/media/user-profile-images/' . $filename;
                    }
                }
            }
            $maintenance->save();
            return $this->apiJsonResponse(200, "successfully created", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function update(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceUpdateValidationRules(), $this->validationMessages->maintenanceUpdateValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = Maintenance::where('technician', $request->user()->id)->where('forklift_id', $request->equipment_id)->first();
            if (!$maintenance) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }
            // dd($maintenance);
            $maintenance->hour_meter = $request->hour_meter;
            $maintenance->type = $request->maintenance_type;
            $maintenance->reason = $request->maintenance_reason;
            $maintenance->workplace = $request->maintenance_workplace;
            $maintenance->start_date = $request->start_date;
            $maintenance->end_date = $request->end_date;
            $maintenance->start_time = $request->start_time;
            $maintenance->end_time = $request->end_time;
            $maintenance->effective_work_hour = $request->effective_work_hour;
            $maintenance->operational_eq = $request->operational_equipment;
            $maintenance->maintenance_company = $request->maintenance_company;
            $maintenance->performed_repair = $request->preformed_repair;
            $maintenance->spare_part = $request->spare_part;
            $maintenance->last_required_repair = $request->last_required_repair;
            $maintenance->required_repair = $request->required_repair;
            $maintenance->observation = $request->observation;
            $maintenance->status = 0;
            if ($request->image) {
                $base64image = $request->input('image');
                if ($base64image) {
                    $base64image = preg_replace('#^data:image/[^;]+;base64,#', '', $base64image);
                    $imageData = base64_decode($base64image);
                    if ($imageData !== false) {
                        $filename = uniqid() . '.jpg';
                        $savePath = public_path('assets/media/user-profile-images');
                        if (!file_exists($savePath)) {
                            mkdir($savePath, 0777, true);
                        }
                        $fullPath = $savePath . '/' . $filename;
                        file_put_contents($fullPath, $imageData);
                        $maintenance->image = 'assets/media/user-profile-images/' . $filename;
                    }
                }
            }
            $maintenance->save();
            return $this->apiJsonResponse(200, "successfully update", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function delete(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceDeleteValidationRules(), $this->validationMessages->maintenanceDeleteValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = Maintenance::where('technician', $request->user()->id)->where('forklift_id', $request->equipment_id)->first();
            if (!$maintenance) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }
            $maintenance->delete();
            return $this->apiJsonResponse(200, "successfully delete", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function scan(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->scanValidationRules(), $this->validationMessages->scanValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = Maintenance::where('forklift_id', $request->equipment_id)->first();
            if (!$maintenance) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }
            return $this->apiJsonResponse(200, "record found", $maintenance, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function complete(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceCompleteValidationRules(), $this->validationMessages->maintenanceCompleteValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = Maintenance::where('technician', $request->user()->id)->where('forklift_id', $request->equipment_id)->first();
            $maintenance->status = 1;
            $maintenance->save();
            return $this->apiJsonResponse(200, "maintenance complete successfully", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }
}
