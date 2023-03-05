<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Yajra\DataTables\DataTables;
class CompaniesController extends Controller
{

    public function index(Request $request){
        if($request->ajax()){
            $users = Company::get();
            return DataTables::of($users)->make(true);
        }
        return view('admin/companies');
    }


    public function register(Request $request)
    {
        $user = Company::where('email', $request->email)->first();
        if (isset($user->id)) {
            return redirect('/admin/companies')->with('error', 'Email already exists.');
        }
        $user = new Company();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->contact_no = $request->phone;
        $user->address = $request->address;
        // $user->logo = "storage/user-profile-images/default.png";
        if ($user->save()) {
            return redirect('admin/companies')->with('success', 'Compnay registered successfully.');
        }
        return redirect('/admin/companies')->with('error', 'Something went wrong.');
    }

    public function get($id){
        return Company::find($id);
    }

    public function update(Request $request){
        $user = Company::where('email',$request->email)->where('id','!=',$request->user_id)->first();
        if(isset($user->id)){
            return redirect('/admin/companies')->with('error','Email already exists.');
        }
        $user = Company::find($request->user_id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->contact_no = $request->phone;
        $user->address = $request->address;
        if($user->save()){
            return redirect('/admin/companies')->with('success','User updated successfully.');
        }
        return redirect('/admin/companies')->with('error','Something went wrong.');
    }

}
