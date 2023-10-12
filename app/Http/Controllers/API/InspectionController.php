<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ForkliftInspection;
use App\Http\Requests\Validate;
use App\Http\Requests\ValidationRules;
use App\Http\Requests\ValidationMessages;
use App\Http\Resources\ErrorResource;
use App\Helpers\Curl;
use App\Models\CustomInspectionQuestions;
use App\Models\Device;
use App\Models\Forklift;
use App\Models\InspectionQuestion;
use App\Services\TcDeviceService;
// use Illuminate\Support\Facades\Config;
// use App\Models\User;
use \stdClass;

class InspectionController extends Controller
{
    protected $rules;
    protected $TcDeviceService;
    protected $validationMessages;
    use curl;

    public function __construct(ValidationRules $rules, ValidationMessages $validationMessages, TcDeviceService $TcDeviceService)
    {
        $this->rules = $rules;
        $this->validationMessages = $validationMessages;
        $this->TcDeviceService = $TcDeviceService;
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


    public function getForklift(Request $request, Validate $validate)
    {
        // $validationErrors = $validate->validate($request, $this->rules->inspectionGetValidationRules(), $this->validationMessages->inspectionGetValidationMessages());
        // if ($validationErrors) {
        //     return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        // }

        try {
            $data = new stdClass();
            $forklift = Forklift::whereRaw("FIND_IN_SET(?, operator_id)", [$request->user()->id])->first();
            if($forklift == null){
                $data->forklift_id = null;
                $data->created_at = null;
            }else{
                $data->forklift_id = $forklift->id;
                $inspection = ForkliftInspection::where('forklift_id', $forklift->id)->where('operator_id',  $request->user()->id)->where('routine', 1)->where('created_at',">",now()->format('Y-m-d'))->first();
                if($inspection != null){
                    $data->created_at = date('Y-m-d H:i:s',strtotime($inspection->created_at . ' -4 hours'));
                }else{
                    $data->created_at = null;
                }
            }
            return $this->apiJsonResponse(200, "Success", $data, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }

        // $this->adminLogin();
        // $inspection = ForkliftInspection::where('created_at',">",now()->format('Y-m-d'))->where('operator_id',$request->user()->id)->first();
        // if($inspection == null){
        //     return $this->apiJsonResponse(200, "You can create an inspection for today", "", "");
        // }

        // $forklifts = Forklift::whereRaw("FIND_IN_SET(?, operator_id)", [$request->user()->id])->pluck('device_id');
        // $devices = Device::whereIn('id',$forklifts)->pluck('tc_device_id');
        // // dd($devices);
        // $device_ids = '';
        // foreach($devices as $key =>$value ){
        //     $device_ids .= "deviceId=" . $value;
        //     if($key < (count($devices) - 1)){
        //         $device_ids .= "&";
        //     }
        // }
        // $respone = $this->TcDeviceService->getEvents($device_ids);
        // // dd($respone);
        // // dd($request->user()->ibutton_key);
        // $current_id = null;
        // foreach($respone as $value){
        //     $attr = ($value->attributes);
        //     if(isset($attr->driverUniqueId)){
        //         if($attr->driverUniqueId == $request->user()->ibutton_key){
        //             $current_id = $value->deviceId;
        //         }
        //         // dd($value);
        //     }
        // }
        // if($current_id != null){
        //     $forklift_id = Device::where('tc_device_id',$current_id)->join('forklifts','forklifts.device_id','devices.id')->pluck('forklifts.id');
        //     $inspection = ForkliftInspection::where('created_at',">",now()->format('Y-m-d'))->where('operator_id',$request->user()->id)->where('forklift_id',$forklift_id)->first();
        //     if($inspection == null){
        //         return $this->apiJsonResponse(200, "You can create an inspection for today", "", "");
        //     }
    
        // }
        // dd($forklift_id);
        // $sessionId = session('cookie');
    }

    public function store(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->inspectionValidationRules(), $this->validationMessages->inspectionValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        // dd($request->all());
        $forkliftInspection = new ForkliftInspection;
        $forkliftInspection->operator_id = $request->user()->id;
        $forklift = Forklift::whereRaw("FIND_IN_SET(?, operator_id)", [$request->user()->id])->first();
        $forkliftInspection->forklift_id = $forklift->id;
        $forkliftInspection->submitted = 1;
        $forkliftInspection->custom = 1;
        $forkliftInspection->rotuine = 1;
        $forkliftInspection->save();

        foreach ($request->questions as $item) {
            // $question = CustomInspectionQuestions::find($item['id']);
            $question =  new CustomInspectionQuestions();
            $question->inspection_id = $forkliftInspection->id;
            $question->question = $item['question'];
            $question->remark = $item['remark'];
            $question->condition = $item['condition'];
            $question->save();
        }
        // $inspection = ForkliftInspection::find($question->inspection_id);
        // $inspection->submitted = 1;
        // $inspection->save();
        // if(isset($request->radiator_level) && isset($request->engine_oil)){
        //     $forkliftInspection->radiator_level = $request->radiator_level;
        //     $forkliftInspection->radiator_level_remark = $request->radiator_level_remark;
        //     $forkliftInspection->engine_oil = $request->engine_oil;
        //     $forkliftInspection->engine_oil_remark = $request->engine_oil_remark;
        // }
        // $forkliftInspection->hydraulic_oil = $request->hydraulic_oil;
        // $forkliftInspection->hydraulic_oil_remark = $request->hydraulic_oil_remark;
        // $forkliftInspection->brake_fluid = $request->brake_fluid;
        // $forkliftInspection->brake_fluid_remark = $request->brake_fluid_remark;
        // $forkliftInspection->battery_electrolyte = $request->battery_electrolyte;
        // $forkliftInspection->battery_electrolyte_remark = $request->battery_electrolyte_remark;
        // $forkliftInspection->fuel = $request->fuel;
        // $forkliftInspection->fuel_remark = $request->fuel_remark;
        // $forkliftInspection->Leaks = $request->Leaks;
        // $forkliftInspection->Leaks_remark = $request->Leaks_remark;
        // $forkliftInspection->mast_chains = $request->mast_chains;
        // $forkliftInspection->mast_chains_remark = $request->mast_chains_remark;
        // $forkliftInspection->hydraulic_drive = $request->hydraulic_drive;
        // $forkliftInspection->hydraulic_drive_remark = $request->hydraulic_drive_remark;
        // $forkliftInspection->hydraulic_hoses = $request->hydraulic_hoses;
        // $forkliftInspection->hydraulic_hoses_remark = $request->hydraulic_hoses_remark;
        // $forkliftInspection->mirrors = $request->mirrors;
        // $forkliftInspection->mirrors_remark = $request->mirrors_remark;
        // $forkliftInspection->pedals = $request->pedals;
        // $forkliftInspection->pedals_remark = $request->pedals_remark;
        // $forkliftInspection->tires = $request->tires;
        // $forkliftInspection->tires_remark = $request->tires_remark;
        // $forkliftInspection->forks = $request->forks;
        // $forkliftInspection->forks_remark = $request->forks_remark;
        // $forkliftInspection->retro_horn = $request->retro_horn;
        // $forkliftInspection->retro_horn_remark = $request->retro_horn_remark;
        // $forkliftInspection->flasher_beacon = $request->flasher_beacon;
        // $forkliftInspection->flasher_beacon_remark = $request->flasher_beacon_remark;
        return $this->apiJsonResponse(200, "Success", "", "");
    }

    public function rotuineInspectionQuestions(Request $request, Validate $validate)
    {
        try {
            $inspections = InspectionQuestion::where('company_id',  $request->user()->company_id)->get();

            $responseArray = [];
            foreach ($inspections as $key => $inspection) {
                $response = new stdClass();
                // $response->id = $inspection->id;
                $response->created_at = $inspection->created_at->format('d-M-Y');
                $responseArray[$key] = $inspection->question;
            }
            return $this->apiJsonResponse(200, "Success", $responseArray, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function customInspections(Request $request, Validate $validate)
    {
        try {
            $inspections = ForkliftInspection::where('custom', 1)->where('operator_id',  $request->user()->id)->where('submitted', 0)->where('rotuine', 0)->get();

            $responseArray = [];
            foreach ($inspections as $key => $inspection) {
                $response = new stdClass();
                $response->id = $inspection->id;
                $response->created_at = $inspection->created_at->format('d-M-Y');
                $responseArray[$key] = $response;
            }
            return $this->apiJsonResponse(200, "Success", $responseArray, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function customInspectionsDetails($id)
    {
        try {
            $details = CustomInspectionQuestions::where('inspection_id', $id)->get();
            $responseArray = [];
            foreach ($details as $key => $detail) {
                $response = new stdClass();
                $response->id = $detail->id;
                $response->question = $detail->question;
                $response->condition = $detail->condition;
                $response->remark = $detail->remark;
                $responseArray[$key] = $response;
            }
            return $this->apiJsonResponse(200, "Success", $responseArray, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function storeCustomInspectionsDetails(Request $request)
    {
        try {
            foreach ($request->data as $item) {
                $question = CustomInspectionQuestions::find($item['id']);
                $question->remark = $item['remark'];
                $question->condition = $item['condition'];
                $question->save();
            }
            $inspection = ForkliftInspection::find($question->inspection_id);
            $inspection->submitted = 1;
            $inspection->save();
            return $this->apiJsonResponse(200, "Success", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

}
