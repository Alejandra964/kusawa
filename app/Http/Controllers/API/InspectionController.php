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
use App\Models\InspectionGroup;
use App\Models\InspectionQuestion;
use App\Models\Shift;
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
                $inspection = ForkliftInspection::where('forklift_id', $forklift->id)->where('operator_id',  $request->user()->id)->where('rotuine', 1)->where('created_at',">",now()->format('Y-m-d'))->first();
                if($inspection != null){
                    $data->created_at = date('Y-m-d H:i:s',strtotime($inspection->created_at . ' +4 hours'));
                }else{
                    $data->created_at = null;
                }
            }
            return $this->apiJsonResponse(200, "Success", $data, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
 
    }

    public function store(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->inspectionValidationRules(), $this->validationMessages->inspectionValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        } 
        $forkliftInspection = new ForkliftInspection;
        $forkliftInspection->operator_id = $request->user()->id; 
        $forkliftInspection->forklift_id = $request->forklift_id;
        $forkliftInspection->shift = $request->shift;
        $forkliftInspection->shift_hours = $request->shift_hours;
        $forkliftInspection->forklift_type = $request->forklift_type;
        // $forkliftInspection->sub_group_id = $request->sub_group_id;
        $forkliftInspection->submitted = 1;
        $forkliftInspection->custom = 1;
        $forkliftInspection->rotuine = 1;
        $forkliftInspection->save();

        foreach ($request->questions as $item) {
            $group_id =$item['group_id'] ?? null;
            $question =  new CustomInspectionQuestions();
            $question->inspection_id = $forkliftInspection->id;
            $question->question = $item['question'];
            $question->remark = $item['remark'];
            $question->condition = $item['condition'];
            $question->group_id = $group_id;
            $question->sub_group_id = $item['sub_group_id'] ?? null;
            $question->save();
        } 
        $forkliftInspection->group_id = $group_id;
        $forkliftInspection->save();

        return $this->apiJsonResponse(200, "Inspection Added Successfuly", "", "");
    }

    public function rotuineInspectionQuestions(Request $request, Validate $validate)
    {
         $validationErrors = $validate->validate($request, $this->rules->questionsGetValidationRules(), $this->validationMessages->inspectionGetValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $inspections = InspectionQuestion::where('company_id',  $request->user()->company_id)->where('group_id',$request->group_id)
            // ->where('group_id',$request->group_id)
            // ->where('sub_group_id',$request->sub_group_id)
            // ->with('group','subgroup')
            ->get();
            
            $groups = InspectionGroup::where('id',$request->group_id)->with('subGroups')->get();

            $responseArray = [];
            
            foreach($groups as $g){
                $responseArray[$g->name] = [];
                foreach($g->subgroups as $sub){
                    $responseArray[$g->name][$sub->name] = [];
                    foreach ($inspections as $key => $inspection) {
                        if($inspection->sub_group_id == $sub->id){
                            $responseArray[$g->name][$sub->name][] = $inspection;

                        }

                    }
                }

            }
                // $response = new stdClass();
                // // $response->id = $inspection->id;
                // $response->created_at = $inspection->created_at->format('d-M-Y');
                // $responseArray[$key] = $inspection->question;
            return $this->apiJsonResponse(200, "Success", $responseArray, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function groups(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->getGroupsValidationRules(), $this->validationMessages->getGroupsValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $inspections = InspectionGroup::where('company_id',  $request->user()->company_id)->where('type',$request->type)->with('subGroups')->get();
            return $this->apiJsonResponse(200, "Success", $inspections, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }
    public function getAllForklifts(Request $request)
    {
        try {
            $forklift = Forklift::where('company_id',$request->user()->company_id)->get();
            return $this->apiJsonResponse(200, "Success", $forklift, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }


    public function getAllShifts(Request $request)
    {   
        try {
            $shifts = Shift::where('company_id',$request->user()->company_id)->get();
            return $this->apiJsonResponse(200, "Success", $shifts, "");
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
