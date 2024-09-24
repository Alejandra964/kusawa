<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Forklift;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\Device;
use Yajra\DataTables\DataTables;
use URL;
use Illuminate\Support\Facades\DB;

class CompaniesController extends Controller
{

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = Company::get();
            return DataTables::of($users)->editColumn('logo', function ($img) {
                $path = URL::asset('assets/media/company-profile-images/' . $img->logo);
                return "<img src='" . $path . "' height='120' width='120'>";
            })->escapeColumns([])->make(true);
        }
        $totalCompanies = Company::count();
        return view('admin/companies', compact('totalCompanies'));
    }

    public function register(Request $request)
    {
        // dd($request->all());
        $user = Company::where('email', $request->email)->first();
        if (isset($user->id)) {
            return redirect()->back()->with('error', 'Email already exists.');
        }
        $user = Company::where('name', $request->name)->first();
        if($user != null){
            return redirect()->back()->with('error', 'Company name already exists.');

        }
        $user = new Company();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->contact_no = $request->phone;
        $user->address = $request->address;
        if (request()->hasFile('profile_avatar')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
            $request->profile_avatar->move(public_path('assets/media/company-profile-images'), $image);
            $user->logo = $image;
        }else{
            $user->logo = 'default.png';
        }
        
        if ($user->save()) {
            return redirect()->back()->with('success', 'Compnay registered successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function get($id)
    {
        return Company::find($id);
    }
    public function changeStatus($id)
    {
        $company = Company::find($id);
        if ($company->blocked == 1) {
            $company->blocked = 0;
            $message = trans('Unblocked Successfully');
            User::where('company_id', $id)->update(["blocked" => 0]);
        } else {
            $company->blocked = 1;
            $message = trans('Blocked Successfully');
            User::where('company_id', $id)->update(["blocked" => 1]);
        }
        $company->save();
        return response()->json($message);
    }

    public function update(Request $request)
    {
        $user = Company::where('email', $request->email)->where('id', '!=', $request->user_id)->first();
        if (isset($user->id)) {
            return redirect()->back()->with('error', 'Email already exists.');
        }
        $user = Company::find($request->user_id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->contact_no = $request->phone;
        $user->address = $request->address;
        if ($request->file('profile_avatar')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
            $request->profile_avatar->move(public_path('assets/media/company-profile-images'), $image);
            $user->logo = $image;
        }

        if ($user->save()) {
            return redirect()->back()->with('success', 'User updated successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    function overView($id)
    {
        $company = Company::find($id);
        $wareHouses = Warehouse::where('company_id', $id)->get();
        $forklifts = Forklift::where('company_id', $id)->get();

        $totalWarehouses = Warehouse::where('company_id', $id)->count();
        $totalForklifts = Forklift::where('company_id', $id)->count();

        $totalAdmins = User::where('type', 'Admin')->where('company_id', $id)->count();
        $totalOperators = User::where('type', 'Forklift Operator')->where('company_id', $id)->count();
        $totalManagers = User::where('type', 'Manager')->where('company_id', $id)->count();
        $totalUsers = $totalAdmins + $totalOperators + $totalManagers;
        $types = User::userTypes();

        $forkliftDevices = Device::whereDoesntHave('forklift')->get();
        $forkliftDrivers = User::where('type', 'Forklift Operator')->where('company_id', $id)
            // ->whereDoesntHave('forklift', function ($query) {
            //     $query->whereNotNull('operator_id');
            // })
            ->get();
        return view('admin/company_overview', compact('forkliftDevices', 'forkliftDrivers', 'company', 'wareHouses', 'forklifts', 'totalAdmins', 'totalOperators', 'totalManagers', 'totalUsers', 'totalWarehouses', 'totalForklifts', 'types'));
    }



    public function companyUsers($id)
    {
        $users = User::where('type', '!=', 'SuperAdmin')->where('company_id', $id)->where('type', '!=', 'Forklift Operator')->with('company')->get();
        return DataTables::of($users)->editColumn('image', function ($img) {
            $path = URL::asset('assets/media/user-profile-images/' . $img->image);
            return "<img src='" . $path . "' height='120' width='120'>";
        })->escapeColumns([])->make(true);
    }



    public function companyWarehouses($id)
    {
        $data = Warehouse::where('company_id', $id)->with('Company')->get();
        return DataTables::of($data)->addIndexColumn()->make(true);
    }



    public function companyForklifts($id)
    {

        $forklifts = Forklift::with('company', 'device', 'warehouse')->where('company_id', $id)->get();
        foreach ($forklifts as $key => $value) {
            if ($value->operator_id != null) {
                $operatorIds = explode(',', $value->operator_id);
                $operatorNames = DB::table('users')
                    ->whereIn('id',  $operatorIds)
                    ->pluck('name')
                    ->toArray();
                $forklifts[$key]->operator_names = $operatorNames;
            }
        }
        return DataTables::of($forklifts)->editColumn('logo', function ($img) {
            $path = URL::asset('assets/media/company-profile-images/' . $img->logo);
            return "<img src='" . $path . "' height='120' width='120'>";
        })->escapeColumns([])->make(true);  
    }

    public function companyOperators($company_id)
    {
        $operatorIds = Forklift::pluck('operator_id');
        $operatorIdsArray = explode(',', $operatorIds); // Split the comma-separated string into an array of IDs
        $operatorIdsArray = array_map(function ($operatorId) {
            $operatorId = trim($operatorId, "[]\"");
            return ($operatorId !== "null") ? $operatorId : null;
        }, $operatorIdsArray);
        $operatorIdsArray = array_unique(array_filter($operatorIdsArray));

        $operators = User::whereNotIn('id', $operatorIdsArray)
        ->where('company_id', $company_id)
        // ->whereDoesntHave('forklift', function ($query) {
        //     $query->where(function ($subquery) {
        //         $subquery->whereRaw("FIND_IN_SET(users.operator_id, operator_id) = 0")
        //                 ->orWhereNull('operator_id');
        //     });
        // })
        ->get();
        return $operators;
    }
}
