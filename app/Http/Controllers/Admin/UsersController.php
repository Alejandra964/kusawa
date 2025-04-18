<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Services\TcUserService;
use URL;
use Carbon\Carbon;

class UsersController extends Controller
{

    protected $TcUserService;
    public function __construct(TcUserService $TcUserService)
    {
        $this->TcUserService = $TcUserService;
    }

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
            $users = User::whereNotIn('type', ['Forklift Operator', 'superadmin','Technician'])->with('company')->get();
            return DataTables::of($users)->editColumn('image', function ($img) {
                $path = URL::asset('assets/media/user-profile-images/' . $img->image);
                return "<img src='" . $path . "' height='120' width='120'>";
            })->escapeColumns([])->make(true);
        }
        $companies = Company::get();
        $types = User::userTypes();
        $totalUsers = User::whereNotIn('type', ['Forklift Operator', 'superadmin'])->count();
        $totalAdmins = User::where('type', 'Admin')->count();
        $totalManagers = User::where('type', 'Manager')->count();
        return view('admin/users', compact('companies', 'types', 'totalUsers', 'totalAdmins', 'totalManagers'));
    }

    public function operators(Request $request)
    {
        if ($request->ajax()) {
            $users = User::where('type', 'Forklift Operator')->with('company', 'warehouse')->get();
            return DataTables::of($users)->editColumn('image', function ($img) {
                $path = URL::asset('assets/media/user-profile-images/' . $img->image);
                return "<img src='" . $path . "' height='120' width='120'>";
            })->escapeColumns([])->make(true);
        }
        $companies = Company::get();
        $totalOperators = User::where('type', 'Forklift Operator')->count();
        return view('admin/operators', compact('companies', 'totalOperators'));
    }

    public function profile(Request $request)
    {
        if (count($request->all())) {
            $user = User::find(Auth::id());
            if (request()->hasFile('profile_avatar')) {
                $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
                $request->profile_avatar->move(public_path('assets/media/user-profile-images/'), $image);
                $user->image = $image;
            }
            $user->name = $request->name;
            $user->phone = $request->phone;
            $user->address = $request->address;
            if ($user->save()) {
                return redirect()->back()->with('success', 'Profile updated successfully.');
            }
            return redirect()->back()->with('error', 'Something went wrong.');
        }
        return view('admin/personal_info');
    }

    public function get($id)
    {
        return User::find($id);
    }

    public function create(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (isset($user->id)) {
            return redirect()->back()->with('error', 'Email already exists.');
        }
        if ($request->type == "Admin") {
            $user = User::where('company_id', $request->company_id)->where('type', 'Admin')->first();
            if ($user != null) {
                return redirect()->back()->with('error', 'Admin for this company already exists');
            }
        }
        $tc_user_id = $this->TcUserService->createTcUser($request);
        if ($tc_user_id) {
            $user = new User();
            $user->name = $request->name;
            $user->tc_user_id = $tc_user_id;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->type = $request->type;
            if ($request->file('profile_avatar')) {
                $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
                $request->profile_avatar->move(public_path('assets/media/user-profile-images'), $image);
                $user->image = $image;
            } else {
                $user->image = 'default.jpg';
            }
            $user->company_id = $request->company_id;
            if ($user->save()) {
                return redirect()->back()->with('success', 'User created successfully.');
            }
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }



    public function createOperator(Request $request)
    {
        // dd($request->all());
        $user = User::where('email', $request->email)->first();
        if (isset($user->id)) {
            return redirect()->back()->withInput()->with('error', 'Email already exists.');
        }
        $tc_user_id = $this->TcUserService->createTcUser($request);
        if ($tc_user_id) {
            $user = new User();
            $user->name = $request->name;
            $user->tc_user_id = $tc_user_id;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->operator_id = $request->operator_id;
            $user->ibutton_key = $request->ibutton_key;
            $user->license = $request->license;
            $user->training_certificate = $request->training_certificate;
            $user->date_of_joining = $request->date_of_joining;
            $user->type = "Forklift Operator";
            $user->company_id = $request->company_id;
            $user->warehouse_id = $request->warehouse_id;


            if ($request->id_expiry != null)
                $user->id_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->id_expiry)));
            if ($request->id_issue != null)
                $user->id_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->id_issue)));


            if ($request->license_expiry != null)
                $user->license_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->license_expiry)));
            if ($request->license_issue != null)
                $user->license_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->license_issue)));


            if ($request->training_expiry != null)
                $user->training_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->training_expiry)));
            if ($request->training_issue != null)
                $user->training_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->training_issue)));


            if ($request->file('profile_avatar')) {
                $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
                $request->profile_avatar->move(public_path('assets/media/user-profile-images'), $image);
                $user->image = $image;
            } else {
                $user->image = 'default.jpg';
            }
            if ($request->file('license_image')) {
                $image = time() . '' . rand(10, 10000) . '.' . $request->file('license_image')->getClientOriginalExtension();
                $request->license_image->move(public_path('assets/media/user-profile-images'), $image);
                $user->license_uploaded_at = Carbon::now();
                // if($request->license_expiry != null)
                // $user->license_expiry = date('Y-m-d H:i:s',strtotime(str_replace('/', '-', $request->license_expiry)));
                // $user->license_renew = Carbon::now();
                $user->license_image = $image;
            }
            if ($request->file('id_card')) {
                $image = time() . '' . rand(10, 10000) . '.' . $request->file('id_card')->getClientOriginalExtension();
                $request->id_card->move(public_path('assets/media/user-profile-images'), $image);
                $user->id_uploaded_at = Carbon::now();
                $user->id_card = $image;
                // $user->id_renew = Carbon::now();
                // if($request->id_expiry != null)
                // $user->id_expiry = date('Y-m-d H:i:s',strtotime(str_replace('/', '-', $request->id_expiry)));
            }
            if ($request->file('training_image')) {
                $image = time() . '' . rand(10, 10000) . '.' . $request->file('training_image')->getClientOriginalExtension();
                $request->training_image->move(public_path('assets/media/user-profile-images'), $image);
                $user->training_uploaded_at = Carbon::now();
                $user->training_image = $image;
                // $user->training_renew = Carbon::now();
                // if($request->training_expiry != null)
                // $user->training_expiry = date('Y-m-d H:i:s',strtotime(str_replace('/', '-', $request->training_expiry)));
            }

            if ($user->save()) {
                return redirect()->back()->with('success', 'User created successfully.');
            }
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function updateOperator(Request $request)
    {
        // dd($request->all());
        $user = User::where('email', $request->email)->where('id', '!=', $request->user_id)->first();
        if (isset($user->id)) {
            return redirect()->back()->with('error', 'Email already exists.');
        }
        $user = User::find($request->user_id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->operator_id = $request->operator_id;
        $user->ibutton_key = $request->ibutton_key;
        $user->license = $request->license;
        $user->training_certificate = $request->training_certificate;
        $user->date_of_joining = $request->date_of_joining;
        $user->type = "Forklift Operator";
        $user->company_id = $request->company_id;
        $user->warehouse_id = $request->warehouse_id;


        if ($request->id_expiry != null)
            $user->id_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->id_expiry)));
        if ($request->id_issue != null)
            $user->id_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->id_issue)));


        if ($request->license_expiry != null)
            $user->license_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->license_expiry)));
        if ($request->license_issue != null)
            $user->license_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->license_issue)));


        if ($request->training_expiry != null)
            $user->training_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->training_expiry)));
        if ($request->training_issue != null)
            $user->training_renew = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->training_issue)));



        if ($request->file('profile_avatar')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
            $request->profile_avatar->move(public_path('assets/media/user-profile-images'), $image);
            $user->image = $image;
        }
        if ($request->file('license_image')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('license_image')->getClientOriginalExtension();
            $request->license_image->move(public_path('assets/media/user-profile-images'), $image);
            $user->license_image = $image;
            // if ($request->license_expiry != null)
            //     $user->license_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->license_expiry)));

            if ($user->license_uploaded_at == null) {
                $user->license_uploaded_at = Carbon::now();
            }
        }
        if ($request->file('id_card')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('id_card')->getClientOriginalExtension();
            $request->id_card->move(public_path('assets/media/user-profile-images'), $image);
            $user->id_card = $image;
            // if ($request->id_expiry != null)
            //     $user->id_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->id_expiry)));

            if ($user->id_uploaded_at == null) {
                $user->id_uploaded_at = Carbon::now();
            }
        }
        if ($request->file('training_image')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('training_image')->getClientOriginalExtension();
            $request->training_image->move(public_path('assets/media/user-profile-images'), $image);
            $user->training_image = $image;
            // if ($request->training_expiry != null)
            // $user->training_expiry = date('Y-m-d H:i:s', strtotime(str_replace('/', '-', $request->training_expiry)));

            if ($user->training_uploaded_at == null) {
                $user->training_uploaded_at = Carbon::now();
            }
        }
        if ($user->save()) {
            $this->TcUserService->updateTcUser($user);
            return redirect()->back()->with('success', 'User updated successfully.');
        }

        return redirect()->back()->with('error', 'Something went wrong.');
    }


    public function update(Request $request)
    {
        $user = User::where('email', $request->email)->where('id', '!=', $request->user_id)->first();
        if (isset($user->id)) {
            return redirect()->back()->with('error', 'Email already exists.');
        }
        if ($request->type == "Admin") {
            $user = User::where('company_id', $request->company_id)
                ->where('id', '!=', $request->user_id)
                ->where('type', 'Admin')
                ->first();
            if ($user != null) {
                return redirect()->back()->with('error', 'Admin for this company already exists');
            }
        }
        $user = User::find($request->user_id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->type = $request->type;
        $user->company_id = $request->company_id;
        if ($request->file('profile_avatar')) {
            $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
            $request->profile_avatar->move(public_path('assets/media/user-profile-images'), $image);
            $user->image = $image;
        }

        if ($user->save()) {
            $this->TcUserService->updateTcUser($user);
            return redirect()->back()->with('success', 'User updated successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
    public function changeStatus($id)
    {
        // dd($id);
        $user = User::find($id);
        if ($user->blocked == 1) {
            $user->blocked = 0;
            $message = trans('Unblocked Successfully');
        } else {
            $user->blocked = 1;
            $message = trans('Blocked Successfully');
        }
        $user->save();
        return response()->json($message);
    }
    public function change_password(Request $request)
    {
        $user = User::find($request->user_id);
        if ($user == null) {
            return redirect()->back()->with('error', 'Record not found.');
        }
        if ($request->oldPassword)
            if (!Hash::check($request->oldPassword, $user->password)) {
                return redirect()->back()->with('error', 'Old Password is not correct.');
            }
        $user->password = Hash::make($request->password);
        if ($user->save()) {
            $this->TcUserService->tcPassChange($user, $request->password);
            // if ($user->type == 2) {
            //     $user->tokens->each(function ($token, $key) {
            //         $token->delete();
            //     });
            // }
            //    Notification::send($user, new PasswordChanged($request->password));
            return redirect()->back()->with('success', $user->name . "'s password changed successfully.");
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
    public function change_super_password(Request $request)
    {
        $user = User::find($request->user_id);
        if ($user == null) {
            return redirect()->back()->with('error', 'Record not found.');
        }
        if ($request->oldPassword)
            if (!Hash::check($request->oldPassword, $user->password)) {
                return redirect()->back()->with('error', 'Old Password is not correct.');
            }
        $user->password = Hash::make($request->password);
        if ($user->save()) {
            // $this->TcUserService->tcPassChange($user, $request->password);
            if ($user->type == 2) {
                $user->tokens->each(function ($token, $key) {
                    $token->delete();
                });
            }
            //    Notification::send($user, new PasswordChanged($request->password));
            return redirect()->back()->with('success', $user->name . "'s password changed successfully.");
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function delete($id)
    {
        $user = User::find($id);
        if ($user == null) {
            return redirect()->back()->with('error', 'User not found.');
        }
        $user->email = $user->email . "-" . $id . "removed";
        $user->save();
        if ($user->delete()) {
            $this->TcUserService->deteleTcUser($user);
            return redirect()->back()->with('success', 'User deleted successfully.');
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }

    public function changeShift(Request $request)
    {
        // dd($request->all());    
        $user = User::find($request->user_id);
        $user->shift_id = $request->shift_id;
        $user->save();
        return redirect('admin/operators')->with('success', $user->name . '\'s shift updated successfully successfully.');

    }

    public function maintenanceTechnician(Request $request)
    {
        if ($request->ajax()) {
            $users = User::where('type', 'Technician')->with('company')->get();
            return DataTables::of($users)->editColumn('image', function ($img) {
                $path = URL::asset('assets/media/user-profile-images/' . $img->image);
                return "<img src='" . $path . "' height='120' width='120'>";
            })->escapeColumns([])->make(true);
        }
        $companies = Company::get();
        $types = User::userTypes();
        $totalTechnician = User::where('type', 'Technician')->count();
        return view('admin/maintenance_technician', compact('companies', 'types', 'totalTechnician'));
    }

    public function createTechnician(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (isset($user->id)) {
            return redirect()->back()->with('error', 'Email already exists.');
        }
        // if ($request->type == "Admin") {
        //     $user = User::where('company_id', $request->company_id)->where('type', 'Admin')->first();
        //     if ($user != null) {
        //         return redirect()->back()->with('error', 'Admin for this company already exists');
        //     }
        // }
        $tc_user_id = $this->TcUserService->createTcUser($request);
        if ($tc_user_id) {
            $user = new User();
            $user->name = $request->name;
            $user->tc_user_id = $tc_user_id;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->phone = $request->phone;
            $user->address = $request->address;
            $user->type = $request->type;
            if ($request->file('profile_avatar')) {
                $image = time() . '' . rand(10, 10000) . '.' . $request->file('profile_avatar')->getClientOriginalExtension();
                $request->profile_avatar->move(public_path('assets/media/user-profile-images'), $image);
                $user->image = $image;
            } else {
                $user->image = 'default.jpg';
            }
            $user->company_id = $request->company_id;
            if ($user->save()) {
                return redirect()->back()->with('success', 'User created successfully.');
            }
        }
        return redirect()->back()->with('error', 'Something went wrong.');
    }
}
