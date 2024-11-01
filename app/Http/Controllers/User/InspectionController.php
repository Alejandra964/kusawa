<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ForkliftInspection;
use App\Models\CustomInspectionQuestions;
use App\Models\Forklift;
use App\Models\InspectionQuestion;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class InspectionController extends Controller
{

    public function fileStore($fileName)
    {
        $fileStoreName = "";
        if (request()->hasFile($fileName)) {
            $fileExt = request()->file($fileName)->getClientOriginalExtension();
            $fileStoreName = time() . '.' . $fileExt;
            request()->file($fileName)->storeAs('public/user-profile-images', $fileStoreName);
            $fileStoreName = 'storage/user-profile-images/' . $fileStoreName;
        }
        return $fileStoreName;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            // dd($forklift_ids);
            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)->where('custom', 1)->where('rotuine', 1)->with('forklift', 'operator', 'bad')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)->get();
        // dd($questions);
        return view('user/inspections', compact('questions'));
    }
    public function fuel(Request $request)
    {
        if ($request->ajax()) {
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            // dd($forklift_ids);
            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)->where('custom', 1)->where('forklift_type','fuel')->where('rotuine', 1)->with('forklift', 'operator', 'bad')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)->where('type','fuel')->get();
        // dd($questions);
        return view('user.fuel_inspections', compact('questions'));
    }
    public function electric(Request $request)
    {
        if ($request->ajax()) {
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            // dd($forklift_ids);
            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)->where('custom', 1)->where('forklift_type','electric')->where('rotuine', 1)->with('forklift', 'operator', 'bad')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)->where('type','electric')->get();
        // dd($questions);
        return view('user.electric_inspections', compact('questions'));
    }

    public function details($id)
    {
        $detail = ForkliftInspection::where('id', $id)->with('forklift', 'operator')->first();
        $questions = CustomInspectionQuestions::where('inspection_id', $id)->get();
        // dd($questions);
        return view('user/inspection_detail', compact('detail', 'questions'));
    }

    public function customInspections(Request $request)
    {
        if ($request->ajax()) {
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)->where('custom', 1)->where('rotuine', 0)->with('forklift', 'operator', 'bad')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        // $operatorIds = Forklift::where('company_id', Auth::user()->company_id)->pluck('operator_id');
        // $operatorIdsArray = explode(',', $operatorIds); // Split the comma-separated string into an array of IDs
        // $operatorIdsArray = array_map(function ($operatorId) {
        //     $operatorId = trim($operatorId, "[]\"");
        //     return ($operatorId !== "null") ? $operatorId : null;
        // }, $operatorIdsArray);
        // $operatorIdsArray = array_unique(array_filter($operatorIdsArray));
        $operators = User::where('type', 'Forklift Operator')
            ->where('company_id', Auth::user()->company_id)
            ->get();
        //dd($operators);

        return view('user/custom_inspections', compact('operators'));
    }

    public function storeCustomQuestions(Request $request)
    {
        foreach ($request->operators as $operator) {
            // $forklift = Forklift::where('operator_id',$operator)->with('warehouse','operator')->first();
            // $forklift = Forklift::where(function ($query) use ($operator) {
            //     $query->whereRaw("FIND_IN_SET('$operator', operator_id) = 0")
            //         ->orWhereNull('operator_id');
            // })
            //     ->with('warehouse')
            //     ->first();
            $forklift = Forklift::where(function ($query) use ($operator) {
                $query->whereRaw("FIND_IN_SET('$operator', operator_id) > 0");
            })->with('warehouse')->first();
            // dd($forklift);
            $forkliftInspection = new ForkliftInspection;
            $forkliftInspection->operator_id = $operator;
            $forkliftInspection->forklift_id = $forklift->id;
            $forkliftInspection->custom = 1;
            $forkliftInspection->rotuine = 0;
            $forkliftInspection->submitted = 0;
            $forkliftInspection->save();
            $id = $forkliftInspection->id;

            $operatorIdsArray = explode(',', $forklift->operator_id);

            if (in_array($operator, $operatorIdsArray)) {
                $user = User::find($operator);
                if ($user->fcm_token != null) {
                    $this->messageToOperator($user->fcm_token);
                }
            }
            foreach ($request->question as $question) {
                $customInspectionQuestion = new CustomInspectionQuestions;
                $customInspectionQuestion->question = $question;
                $customInspectionQuestion->inspection_id = $id;
                $customInspectionQuestion->save();
            }
        }
        return redirect()->back()->with('success', 'Custom Inspection created successfully.');
    }

    public function customInspectionDetails($id)
    {
        $detail = ForkliftInspection::where('id', $id)->with('forklift')->first();
        $questions = CustomInspectionQuestions::where('inspection_id', $id)->get();
        return view('user/custom_inspection_details', compact('questions', 'detail'));
    }
    public function disableChecklist($forklift)
    {
        $inspection = ForkliftInspection::where('forklift_id', $forklift)->where('created_at', '>=', date('Y-m-d', strtotime('now')))->where('custom', null)->first();
        if ($inspection != null) {
            return $inspection->delete();
        }
        return false;
    }
    public function messageToOperator($fcm_token)
    {
        //dd(env('FIREBASE_SERVER_API_KEY')); 
        $SERVER_API_KEY = env('FIREBASE_SERVER_API_KEY');
        $data = [
            "to" => $fcm_token,

            "notification" => [

                "title" => 'Inspection due',
                "body" => 'please fill inspection details',
                'icon' => '',

            ]
        ];
        $dataString = json_encode($data);
        $headers = [
            'Authorization: key=' . $SERVER_API_KEY,
            'Content-Type: application/json',
        ];
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

        $response = curl_exec($ch);
        if ($response === false) {
            $error = curl_error($ch);
        }

        $responseData = json_decode($response, true);
    }

    public function inspectionQuestions(Request $request)
    {
        // dd($request->all());
        if (!isset($request->questions)) {
            InspectionQuestion::where('company_id', Auth::user()->company_id)->where('type',$request->ins_type)->delete();
            return redirect('inspections')->with('success', 'Questions deleted successfully');
        }
        $ids = [];
        if (count($request->questions) > 0)
            foreach ($request->questions as $value) {
                if (isset($value['id']) && $value['id'] != null) {
                    $question = InspectionQuestion::find($value['id']);
                } else {
                    $question = new InspectionQuestion();
                }
                $question->type = $request->ins_type;
                $question->question = $value['question'];
                $question->company_id = Auth::user()->company_id;
                $question->save();
                array_push($ids, $question->id);
            }
        InspectionQuestion::where('company_id', Auth::user()->company_id)->whereNotIn('id', $ids)->where('type',$request->ins_type)->delete();
        return redirect()->back()->with('success', 'Questions udpated successfully');
    }
}
