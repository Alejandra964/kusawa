<?php

namespace App\Http\Controllers\API\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Validate;
use App\Http\Requests\ValidationMessages;
use App\Http\Requests\ValidationRules;
use App\Http\Resources\ErrorResource;
use App\Mail\PostQueryMail;
use App\Models\CompanyEmail;
use App\Models\Forklift;
use App\Models\Maintenance;
use App\Models\MaintenanceParameter;
use App\Models\PostQuery;
use App\Services\TcDeviceService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Mail;
use stdClass;
use URL;

class MaintenanceController extends Controller
{
    protected $validationMessages, $TcDeviceService, $rules;


    public function __construct(TcDeviceService $TcDeviceService, ValidationRules $rules, ValidationMessages $validationMessages)
    {
        $this->rules = $rules;
        $this->validationMessages = $validationMessages;
        $this->TcDeviceService = $TcDeviceService;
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

    public function apiJsonResponseError($code, $message, $data, $error)
    {
        $response = new stdClass();
        $response->status_code = $code;
        $response->message = $message;
        $response->errors = $error;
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
            $maintenance = Maintenance::where('id', $request->maintenance_id)->first();
            if ($maintenance->image) {
                $maintenance->image = URL::asset($maintenance->image);
            }

            if (!$maintenance) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }

            return $this->apiJsonResponseError(200, "Data Found", $maintenance, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function getPending(Request $request, Validate $validate)
    {
        try {
            $maintenances = Maintenance::where('technician', $request->user()->id)->where('status', 0)->with('forklift', 'user')->orderBy('id', 'desc')->get();

            if ($maintenances->isEmpty()) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }

            foreach ($maintenances as $maintenance) {
                if ($maintenance->image) {
                    $maintenance->image = URL::asset($maintenance->image);
                }
            }


            return $this->apiJsonResponseError(200, "Data Found", $maintenances, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function getComplete(Request $request, Validate $validate)
    {
        try {
            $maintenances = Maintenance::where('technician', $request->user()->id)->where('status', 1)->with('forklift', 'user')->orderBy('id', 'desc')->get();

            if ($maintenances->isEmpty()) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }

            foreach ($maintenances as $maintenance) {
                if ($maintenance->image) {
                    $maintenance->image = URL::asset($maintenance->image);
                }
            }


            return $this->apiJsonResponseError(200, "Data Found", $maintenances, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function create(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceCreateValidationRules(), $this->validationMessages->maintenanceCreateValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {

            $parameter = MaintenanceParameter::where('forklift_id', $request->equipment_id)->first();
            if ($request->maintenance_type != 'corrective' && $parameter == null) {
                return $this->apiJsonResponse(400, "No parammeter found for selected forklift", "", "");
            }

            $device = Forklift::where('id', $request->equipment_id)->with('device')->first();
            if ($device->device == null) {
                return $this->apiJsonResponse(400, "No device attached to selected forklift", "", "");
            } else {
                $device = $device->device->tc_device_id;
            }

            $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
            // dd($position);
            if (isset($position[0]->attributes->io449)) {
                $engineHours = $position[0]->attributes->io449;
                $engineHours = floor($engineHours / 3600);
            } else {
                $engineHours = 0;
            }

            $maintenance = new Maintenance();
            $maintenance->technician = $request->user()->id;
            $maintenance->forklift_id = $request->equipment_id;

            // $maintenance->preventive = $request->maintenance_type;
            if ($request->maintenance_type == 'preventive') {
                $maintenance->hours = $parameter->preventive_hours;
                $maintenance->engine_hours = $engineHours;
                $maintenance->preventive = 1;
                $maintenance->status = 0;
            } elseif ($request->maintenance_type == 'general') {
                $maintenance->hours = $parameter->general_hours;
                $maintenance->engine_hours = $engineHours;
                $maintenance->preventive = 0;
                $maintenance->status = 0;
            } elseif ($request->maintenance_type == 'corrective') {
                $maintenance->status = 1;
                $maintenance->preventive = 2;
            }

            $maintenance->end_date = date('Y-m-d', strtotime($request->end_date));
            $maintenance->start_date = date('Y-m-d', strtotime($request->start_date));
            $maintenance->hour_meter = $request->hour_meter;
            $maintenance->type = 'Time';
            $maintenance->reason = $request->maintenance_reason;
            $maintenance->workplace = $request->maintenance_workplace;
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
            // $maintenance->description = $request->description;
            // $maintenance->days = $request->duration;
            if ($request->image) {
                $base64image = $request->input('image');
                if ($base64image) {
                    $base64image = preg_replace('#^data:image/[^;]+;base64,#', '', $base64image);
                    $imageData = base64_decode($base64image);
                    if ($imageData !== false) {
                        $filename = uniqid() . '.jpg';
                        $savePath = public_path('assets/media/storage');
                        if (!file_exists($savePath)) {
                            mkdir($savePath, 0777, true);
                        }
                        $fullPath = $savePath . '/' . $filename;
                        file_put_contents($fullPath, $imageData);
                        $maintenance->image = 'assets/media/storage/' . $filename;
                    }
                }
            }
            // dd($maintenance);
            $maintenance->save();
            return $this->apiJsonResponse(200, "successfully created", "", "");
        } catch (\Throwable $e) {
            Log::error($e->getMessage());
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function update(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceUpdateValidationRules(), $this->validationMessages->maintenanceUpdateValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $parameter = MaintenanceParameter::where('forklift_id', $request->equipment_id)->first();
            // dd($parameter);
            if ($request->maintenance_type != 'corrective' && $parameter == null) {
                return $this->apiJsonResponse(400, "No parammeter found for selected forklift", "", "");
            }

            $device = Forklift::where('id', $request->equipment_id)->with('device')->first();
            if ($device->device == null) {
                return $this->apiJsonResponse(400, "No device attached to selected forklift", "", "");
            } else {
                $device = $device->device->tc_device_id;
            }

            $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
            $engineHours = isset($position[0]->attributes->io449) ? round($position[0]->attributes->io449 / 3600) : 0;
            $engineHours = floor($engineHours / 3600);

            $maintenance = Maintenance::find($request->maintenance_id);
            if (!$maintenance) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }
            // dd($maintenance);
            // $maintenance->preventive = $request->maintenance_type;
            if ($request->maintenance_type == 'preventive') {
                $maintenance->hours = $parameter->preventive_hours;
                $maintenance->engine_hours = $engineHours;
                $maintenance->preventive = 1;
            } elseif ($request->maintenance_type == 'general') {
                $maintenance->hours = $parameter->general_hours;
                $maintenance->engine_hours = $engineHours;
                $maintenance->preventive = 0;
            }
            $maintenance->hour_meter = $request->hour_meter;
            $maintenance->type = 'Time';
            $maintenance->reason = $request->maintenance_reason;
            $maintenance->workplace = $request->maintenance_workplace;
            $maintenance->start_date = date('Y-m-d', strtotime($request->start_date));
            $maintenance->end_date = date('Y-m-d', strtotime($request->end_date));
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
            // $maintenance->description = $request->description;
            // $maintenance->days = $request->duration;
            if ($request->image) {
                $base64image = $request->input('image');
                if ($base64image) {
                    $base64image = preg_replace('#^data:image/[^;]+;base64,#', '', $base64image);
                    $imageData = base64_decode($base64image);
                    if ($imageData !== false) {
                        $filename = uniqid() . '.jpg';
                        $savePath = public_path('assets/media/storage');
                        if (!file_exists($savePath)) {
                            mkdir($savePath, 0777, true);
                        }
                        $fullPath = $savePath . '/' . $filename;
                        file_put_contents($fullPath, $imageData);
                        $maintenance->image = 'assets/media/storage/' . $filename;
                    }
                }
            }
            $maintenance->save();
            return $this->apiJsonResponse(200, "successfully update", "", "");
        } catch (\Throwable $e) {
            Log::error($e->getMessage());
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function delete(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceDeleteValidationRules(), $this->validationMessages->maintenanceDeleteValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = Maintenance::where('id', $request->maintenance_id)->first();
            if (!$maintenance) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }
            $maintenance->delete();
            return $this->apiJsonResponse(200, "successfully delete", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function complete(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->maintenanceCompleteValidationRules(), $this->validationMessages->maintenanceCompleteValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $maintenance = Maintenance::where('id', $request->maintenance_id)->first();

            if (isset($request->start_date)) {
                $maintenance->start_date = date('Y-m-d', strtotime($request->start_date));
            }
            if (isset($request->end_date)) {
                $maintenance->end_date = date('Y-m-d', strtotime($request->end_date));
            }
            if (isset($request->start_time)) {
                $maintenance->start_time = $request->start_time;
            }
            if (isset($request->end_time)) {
                $maintenance->end_time = $request->end_time;
            }
            if (isset($request->effective_work_hour)) {
                $maintenance->effective_work_hour = $request->effective_work_hour;
            }
            if (isset($request->operational_equipment)) {
                $maintenance->operational_eq = $request->operational_equipment;
            }
            if (isset($request->maintenance_company)) {
                $maintenance->maintenance_company = $request->maintenance_company;
            }
            if (isset($request->preformed_repair)) {
                $maintenance->performed_repair = $request->preformed_repair;
            }
            if (isset($request->spare_part)) {
                $maintenance->spare_part = $request->spare_part;
            }
            if (isset($request->required_repair)) {
                $maintenance->required_repair = $request->required_repair;
            }
            if (isset($request->last_required_repair)) {
                $maintenance->last_required_repair = $request->last_required_repair;
            }
            if (isset($request->observation)) {
                $maintenance->observation = $request->observation;
            }
            if ($request->image) {
                $base64image = $request->input('image');
                if ($base64image) {
                    $base64image = preg_replace('#^data:image/[^;]+;base64,#', '', $base64image);
                    $imageData = base64_decode($base64image);
                    if ($imageData !== false) {
                        $filename = uniqid() . '.jpg';
                        $savePath = public_path('assets/media/storage');
                        if (!file_exists($savePath)) {
                            mkdir($savePath, 0777, true);
                        }
                        $fullPath = $savePath . '/' . $filename;
                        file_put_contents($fullPath, $imageData);
                        $maintenance->image = 'assets/media/storage/' . $filename;
                    }
                }
            }
            $maintenance->status = 1;
            $maintenance->completed_at = Carbon::now();
            if (isset($request->technician_comment)) {
                $maintenance->technician_comment = $request->technician_comment;
            }
            $maintenance->save();

            if ($maintenance->save()) {
                $parameter = MaintenanceParameter::where('forklift_id', $maintenance->forklift_id)->first();

                $device = Forklift::where('id', $maintenance->forklift_id)->with('device')->first();
                if ($device->device == null) {
                    return $this->apiJsonResponseError(200, "Maintenance completed successfully but no device is attached to the forklift. New maintenance cannot be created", "", "");
                } else {
                    $device = $device->device->tc_device_id;
                }

                $position = $this->TcDeviceService->devicePosition("deviceId=" . $device);
                if (isset($position[0]->attributes->io449)) {
                    $engineHours = $position[0]->attributes->io449;
                    $engineHours = floor($engineHours / 3600);
                } else {
                    $engineHours = 0;
                }
                $newMaintenance = new Maintenance();
                $newMaintenance->forklift_id = $maintenance->forklift_id;
                $newMaintenance->technician = $maintenance->technician;
                $newMaintenance->preventive = $maintenance->preventive;
                if ($maintenance->preventive == 1) {
                    $newMaintenance->hours = $parameter->preventive_hours;
                    $newMaintenance->engine_hours = $engineHours;
                } elseif ($maintenance->preventive == 0) {
                    $newMaintenance->hours = $parameter->general_hours;
                    $newMaintenance->engine_hours = $engineHours;
                }
                $newMaintenance->maintenance_at = date('Y-m-d H:i:s', strtotime('now'));
                $newMaintenance->type = "Time";
                // $newMaintenance->description = $maintenance->description;
                // $newMaintenance->days = $maintenance->duration;
                $newMaintenance->status = 0;
                $newMaintenance->save();

                return $this->apiJsonResponse(200, "maintenance completed successfully", "", "");
            }
            return $this->apiJsonResponse(400, "Something went wrong", "", "");
        } catch (\Throwable $e) {
            Log::error($e->getMessage());
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function scan(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->scanValidationRules(), $this->validationMessages->scanValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $forklift = Forklift::where('reg_no', $request->reg_no)->first();
            if (!$forklift) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }
            return $this->apiJsonResponseError(200, "record found", $forklift, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function getLastCompleted(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->getLastCompletedValidationRules(), $this->validationMessages->getLastCompletedValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $forklift = Maintenance::where('forklift_id', $request->forklift_id)->where('preventive', $request->type)->where('status', 1)->latest()->first();
            if (!$forklift) {
                return $this->apiJsonResponse(200, "No record found", "", "");
            }
            return $this->apiJsonResponseError(200, "record found", $forklift, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    // post query
    public function postQuery(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->postQueryValidationRules(), $this->validationMessages->postQueryValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $forklift = Forklift::where('id', $request->forklift_id)->first();
            $emails = CompanyEmail::where('company_id', $request->user()->company_id)->first();
            $postQuery = new PostQuery();
            $postQuery->company_id = $request->user()->company_id;
            $postQuery->forklift_id = $request->forklift_id;
            $postQuery->operator_id = $request->user()->id;
            $postQuery->title = $request->title;
            $postQuery->description = $request->description;
            $postQuery->Save();

            try {
                if ($emails != null) {
                    $emails = explode(',', $emails->emails);
                    foreach ($emails as $email) {
                        if ($email != '')
                            Mail::to($email)->queue(new PostQueryMail($request->title, $request->description, $forklift, $request->user()->name));
                    }
                }
            } catch (\Throwable $th) {
                Log::error("Mail sending error: " . $th->getMessage());
            }
            return $this->apiJsonResponseError(200, "Query submitted successfully", "", "");
        } catch (\Throwable $e) {
            Log::error("Post query error: " . $e->getMessage());
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function getPostQuery(Request $request)
    {
        try {
            $postQuery = PostQuery::where('company_id', $request->user()->company_id)->with('forklift')->orderBy('id', 'desc')->get();
            if ($postQuery->isEmpty()) {
                return $this->apiJsonResponseError(200, "no record found", "", "");
            }
            return $this->apiJsonResponseError(200, "record found", $postQuery, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }
}
