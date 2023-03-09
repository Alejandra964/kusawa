<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Company;
use Yajra\DataTables\DataTables;
use URL;
class CompaniesController extends Controller
{

    public function index(Request $request){
        if($request->ajax()){
            $users = Company::get();
            return DataTables::of($users)->editColumn('logo',function ($img){
                $path = URL::asset('assets/media/company-profile-images/'.$img->logo) ;
                return "<img src='".$path."' height='120' width='120'>";
            })->escapeColumns([])->make(true);
        }
        return view('admin/companies');
    }

    // public function fileStore($fileName){
    //     $fileStoreName = "";
    //     if (request()->hasFile($fileName)) {
    //         $fileExt = request()->file($fileName)->getClientOriginalExtension();
    //         $fileStoreName = time() . '.' . $fileExt;
    //         request()->file($fileName)->storeAs('assets/media/company-profile-images', $fileStoreName);
    //         $fileStoreName = 'assets/media/company-profile-images/' . $fileStoreName;
    //     }
    //     return $fileStoreName;
    // }

    public function register(Request $request)
    {
        // dd($request->all());
        $user = Company::where('email', $request->email)->first();
        if (isset($user->id)) {
            return redirect('/admin/companies')->with('error', 'Email already exists.');
        }
        $user = new Company();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->contact_no = $request->phone;
        $user->address = $request->address;
        $image = time().''.rand(10,10000).'.'.$request->file('profile_avatar')->getClientOriginalExtension();
        $request->profile_avatar->move(public_path('assets/media/company-profile-images'), $image);
        $user->logo = $image;

        if ($user->save()) {
            return redirect('admin/companies')->with('success', 'Compnay registered successfully.');
        }
        return redirect('/admin/companies')->with('error', 'Something went wrong.');
    }

    public function get($id){
        return Company::find($id);
    }
    public function changeStatus($id){
        // dd($id);
        $company=Company::find($id);
        if($company->blocked==1){
            $company->blocked=0;
            $message= trans('Unblocked Successfully');
        }else{
            $company->blocked=1;
            $message= trans('Blocked Successfully');
        }
        $company->save();
        return response()->json($message);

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
        if ($request->file('profile_avatar')) {
            $image = time().''.rand(10,10000).'.'.$request->file('profile_avatar')->getClientOriginalExtension();
            $request->profile_avatar->move(public_path('assets/media/company-profile-images'), $image);
            $user->logo = $image;
        }

        if($user->save()){
            return redirect('/admin/companies')->with('success','User updated successfully.');
        }
        return redirect('/admin/companies')->with('error','Something went wrong.');
    }
    

}
