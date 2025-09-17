<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\ForkliftInspection;
use App\Models\CustomInspectionQuestions;
use App\Models\Forklift;
use App\Models\InspectionGroup;
use App\Models\InspectionQuestion;
use App\Models\InspectionSubGroup;
use App\Models\Warehouse;
use Carbon\Carbon;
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
    public function groupQuestions($type, $group, $subgroup)
    {
        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)->where('type', $type)->where('group_id', $group)->where('sub_group_id', $subgroup)->get();
        return response()->json(['questions' => $questions]);
    }
    public function fuel(Request $request)
    {
        if ($request->ajax()) {
            $nowInBolivia = Carbon::now()->addHours(4);
            $startOfDay = $nowInBolivia->copy()->startOfDay();
            $endOfDay = $nowInBolivia->copy()->endOfDay();
            // dd($nowInBolivia,$startOfDay,$endOfDay);
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)
                ->when($request->company_id && $request->company_id != 0, function ($query) use ($request) {
                    return $query->where('company_id', $request->company_id);
                })
                ->pluck('id');

            $inspections = ForkliftInspection::whereIn('forklift_id', $forklift_ids)
                ->where([
                    ['custom', 1],
                    ['forklift_type', 'fuel'],
                    ['rotuine', 1]
                ])
                ->whereBetween('created_at', [$startOfDay, $endOfDay])
                ->with(['forklift.warehouse', 'operator', 'bad', 'group', 'subgroup'])
                ->orderByDesc('created_at')
                ->get();

            return DataTables::of($inspections)->make(true);
        }

        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        return view('user.real_time.dashboard.geoliftcheck.fuel_inspections', compact('warehouses'));
    }
    public function electric(Request $request)
    {
        if ($request->ajax()) {
            $nowInBolivia = Carbon::now()->addHours(4);
            $startOfDay = $nowInBolivia->copy()->startOfDay();
            $endOfDay = $nowInBolivia->copy()->endOfDay();
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)
                ->when($request->company_id && $request->company_id != 0, function ($query) use ($request) {
                    return $query->where('company_id', $request->company_id);
                })
                ->pluck('id');

            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)->where('custom', 1)->where('forklift_type', 'electric')->where('rotuine', 1)->whereBetween('created_at', [$startOfDay, $endOfDay])->with('forklift.warehouse', 'operator', 'bad', 'group', 'subgroup')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }

        $warehouses = Warehouse::where('company_id', Auth::user()->company_id)->get();

        return view('user.real_time.dashboard.geoliftcheck.electric_inspections', compact('warehouses'));
    }

    public function details($id)
    {
        $detail = ForkliftInspection::where('id', $id)->with('forklift', 'operator')->first();
        $questions = CustomInspectionQuestions::where('inspection_id', $id)->with('group', 'subgroup')->get();
        // dd($questions);
        return view('user.real_time.dashboard.geoliftcheck.inspection_detail', compact('detail', 'questions'));
    }

    public function customInspections(Request $request)
    {
        if ($request->ajax()) {
            $forklift_ids = Forklift::where('company_id', Auth::user()->company_id)->pluck('id');
            $users = ForkliftInspection::whereIn('forklift_id', $forklift_ids)->where('custom', 1)->where('rotuine', 0)->with('forklift', 'operator', 'bad')->orderBy('created_at', 'desc')->get();
            return DataTables::of($users)->make(true);
        }
        $operators = User::where('type', 'Forklift Operator')
            ->where('company_id', Auth::user()->company_id)
            ->get();
        //dd($operators);

        return view('user/custom_inspections', compact('operators'));
    }

    public function storeCustomQuestions(Request $request)
    {
        // dd($request->all());
        $operators_not_found = '';
        $operators_found = '';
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

            $user = User::find($operator);
            if ($forklift == null) {
                $operators_not_found .= $user->name . ', ';
                continue;
            } else {
                $operators_found .= $user->name . ', ';

            }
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

        return redirect()->back()->with($message);
    }

    public function customInspectionDetails($id)
    {
        $detail = ForkliftInspection::where('id', $id)->with('forklift')->first();
        $questions = CustomInspectionQuestions::where('inspection_id', $id)->get();
        return view('user/custom_inspection_details', compact('questions', 'detail'));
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
            $groups = InspectionGroup::where('company_id', Auth::user()->company_id)->with('subGroups')->get();
            return DataTables::of($groups)->make(true);
        }
        $groups = InspectionGroup::where('company_id', Auth::user()->company_id)
            ->with('subGroups')
            ->get();

        $questions = InspectionQuestion::where('company_id', Auth::user()->company_id)
            ->where('type', 'fuel')
            ->get();
        return view('user.inspection_groups', compact('groups', 'questions'));
    }




    public function groupCreate(Request $request)
    {
        $group = InspectionGroup::create([
            'name' => $request->input('group_name'),
            'type' => $request->input('type'),
            'company_id' => Auth::user()->company_id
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
        // Find the group with its subgroups
        $group = InspectionGroup::with('subGroups')->findOrFail($id);

        // Return the group data as JSON for frontend use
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

    public function inspectionQuestions(Request $request)
    {
        // dd($request->all());
        if (!isset($request->questions)) {
            InspectionQuestion::where('company_id', Auth::user()->company_id)
                ->where('type', $request->ins_type)
                ->where('group_id', $request->group)->where('sub_group_id', $request->subgroup)
                ->delete();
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
                $question->group_id = $request->group;
                $question->sub_group_id = $request->subgroup;
                $question->type = $request->ins_type;
                $question->question = $value['question'];
                $question->company_id = Auth::user()->company_id;
                $question->save();
                array_push($ids, $question->id);
            }
        InspectionQuestion::where('company_id', Auth::user()->company_id)->whereNotIn('id', $ids)->where('type', $request->ins_type)
            ->where('group_id', $request->group)->where('sub_group_id', $request->subgroup)
            ->delete();
        return redirect()->back()->with('success', 'Questions udpated successfully');
    }
}
