<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\CustomInspectionQuestions;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\InspectionGroup;
use App\Models\InspectionQuestion;
use App\Models\InspectionSubGroup;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Auth;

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
            $users = ForkliftInspection::where('custom', 1)->where('rotuine', 1)->with('forklift', 'operator', 'bad')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        return view('admin/inspections');
    }

    public function groupQuestions($type, $group, $subgroup)
    {
        $questions = InspectionQuestion::where('type', $type)->where('group_id', $group)->where('sub_group_id', $subgroup)->get();
        return response()->json(['questions' => $questions]);
    }

    public function fuel(Request $request)
    {
        if ($request->ajax()) {

            $nowInBolivia = Carbon::now()->addHours(4);
            $startOfDay = $nowInBolivia->copy()->startOfDay();
            $endOfDay = $nowInBolivia->copy()->endOfDay();
            if ($request->company_id && $request->company_id != 0) {
                $forklift_ids = Forklift::where('company_id', $request->company_id)->pluck('id');
            } else {
                $forklift_ids = Forklift::where('id', '>', 0)->pluck('id');
            }

            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)
                ->where('custom', 1)
                ->where('forklift_type', 'fuel')
                ->where('rotuine', 1)
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->with('forklift.company', 'operator', 'bad', 'group', 'subgroup')
                ->orderBy('created_at', 'desc')
                ->get();

            return DataTables::of($users)->make(true);
        }

        $companies = Company::all();
        return view('admin.real_time.dashboard.geoliftcheck.fuel_inspections', compact('companies'));
    }
    public function electric(Request $request)
    {
        if ($request->ajax()) {
            $nowInBolivia = Carbon::now()->addHours(4);
            $startOfDay = $nowInBolivia->copy()->startOfDay();
            $endOfDay = $nowInBolivia->copy()->endOfDay();
            if ($request->company_id && $request->company_id != 0) {
                $forklift_ids = Forklift::where('company_id', $request->company_id)->pluck('id');
            } else {
                $forklift_ids = Forklift::where('id', '>', 0)->pluck('id');
            }
            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)->where('custom', 1)->where('forklift_type', 'electric')->where('rotuine', 1)->whereBetween('created_at', [$startOfDay, $endOfDay])->with('forklift.company', 'operator', 'bad', 'group', 'subgroup')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        $companies = Company::all();
        return view('admin.real_time.dashboard.geoliftcheck.electric_inspections', compact('companies'));
    }

    public function details($id)
    {
        $detail = ForkliftInspection::where('id', $id)->with('forklift', 'operator')->first();
        $questions = CustomInspectionQuestions::where('inspection_id', $id)->with('group', 'subgroup')->get();
        // dd($questions);
        return view('admin.real_time.dashboard.geoliftcheck.inspection_detail', compact('detail', 'questions'));
    }

    public function customInspections(Request $request)
    {
        if ($request->ajax()) {
            $users = ForkliftInspection::where('custom', 1)->where('rotuine', 0)->with('forklift', 'operator', 'bad')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        // $operatorIds = Forklift::pluck('operator_id');
        // $operatorIdsArray = explode(',', $operatorIds); // Split the comma-separated string into an array of IDs
        // $operatorIdsArray = array_map(function ($operatorId) {
        //     $operatorId = trim($operatorId, "[]\"");
        //     return ($operatorId !== "null") ? $operatorId : null;
        // }, $operatorIdsArray);
        // $operatorIdsArray = array_unique(array_filter($operatorIdsArray));
        $operators = User::where('type', 'Forklift Operator')
            // ->where('company_id', Auth::user()->company_id)
            ->get();
        //dd($operators);
        return view('admin/custom_inspections', compact('operators'));
    }

    public function storeCustomQuestions(Request $request)
    {
        $operators_not_found = '';
        $operators_found = '';
        foreach ($request->operators as $operator) {
            // $forklift = Forklift::where('operator_id',$operator)->with('warehouse')->first();
            $forklift = Forklift::where(function ($query) use ($operator) {
                $query->whereRaw("FIND_IN_SET('$operator', operator_id) = 0")
                    ->orWhereNull('operator_id');
            })
                ->with('warehouse')
                ->first();

            $user = User::find($operator);
            if ($forklift == null) {
                $operators_not_found .= $user->name . ', ';
                continue;
            } else {
                $operators_found .= $user->name . ', ';

            }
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
        if ($operators_not_found != '') {
            $operators_not_found = rtrim($operators_not_found, ', ');
            $message['error'] = 'Inspections not created for: ' . $operators_not_found . " no forklift assigned";
        }
        if ($operators_found != '') {
            $operators_found = rtrim($operators_found, ', ');
            $message['success'] = 'Custom Inspection created successfully for: ' . $operators_found;
        }
        return redirect()->back()->with('success', 'Custom Inspection created successfully.');
    }

    public function customInspectionDetails($id)
    {
        $detail = ForkliftInspection::where('id', $id)->with('forklift')->first();
        $questions = CustomInspectionQuestions::where('inspection_id', $id)->get();
        return view('admin/custom_inspection_details', compact('questions', 'detail'));
    }
    public function disableChecklist($forklift)
    {
        $inspection = ForkliftInspection::where('forklift_id', $forklift)->where('created_at', '>=', date('Y-m-d', strtotime('now')))->where('custom', 1)->where('rotuine',1)->first();
        if ($inspection != null) {
            return $inspection->delete();
        }
        return false;
    }


    public function groups(Request $request)
    {
        if ($request->ajax()) {
            $groups = InspectionGroup::with('subGroups')->get();
            return DataTables::of($groups)->make(true);
        }
        return view('admin.inspection_groups');
    }




    public function groupCreate(Request $request)
    {
        $group = InspectionGroup::create([
            'name' => $request->input('group_name'),
            'type' => $request->input('type'),
        ]);

        foreach ($request->input('subgroups') as $subgroup) {
            InspectionSubGroup::create([
                'name' => $subgroup['name'],
                'inspection_group_id' => $group->id
            ]);
        }

        return redirect()->back()->with('success', "Group added successfully");
    }


    public function editGroup($id)
    {
        $group = InspectionGroup::with('subGroups')->findOrFail($id);
        return response()->json($group);
    }

    public function deleteGroup($id)
    {

        $group = InspectionGroup::findOrFail($id);
        if ($group) {
            $group->delete();
            InspectionSubGroup::where('inspection_group_id', $id)->delete();
        }

        return redirect()->back()->with('success', 'Deleted Successfully');
    }


    public function groupUpdate(Request $request)
    {

        $group = InspectionGroup::findOrFail($request->input('group_id'));
        $group->update(['name' => $request->input('group_name'), 'type' => $request->input('type')]);

        $submittedSubgroupIds = [];

        foreach ($request->input('subgroups') as $subgroupData) {
            if (isset($subgroupData['id'])) {

                $subgroup = InspectionSubGroup::findOrFail($subgroupData['id']);
                $subgroup->update(['name' => $subgroupData['name']]);
                $submittedSubgroupIds[] = $subgroupData['id'];
            } else {

                $newSubgroup = InspectionSubGroup::create([
                    'name' => $subgroupData['name'],
                    'inspection_group_id' => $group->id,
                ]);
                $submittedSubgroupIds[] = $newSubgroup->id;
            }
        }


        $group->subGroups()->whereNotIn('id', $submittedSubgroupIds)->delete();

        return redirect()->back()->with('success', 'Group updated successfully');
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
}
