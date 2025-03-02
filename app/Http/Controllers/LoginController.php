<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Helpers\Curl;
use Config;

class LoginController extends Controller
{
    use curl;

    public function index()
    {
        // if(!Auth::check())
        return view('login');
        // return redirect('admin/dashboard');
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->username)->first();
        if ($user == null) {
            return response()->json(['result' => "exist"]);
        } else if ($user->blocked == 1) {
            return response()->json(['result' => "blocked"]);
        } else if (!(Hash::check($request->password, $user->password))) {
            return response()->json(['result' => "invalid"]);
        } else if (Auth::attempt(['email' => $request->username, 'password' => $request->password])) {
            $this->adminLogin();
            //  dd($user->type);
            if (strtolower($user->type) == 'superadmin') {
                return response()->json(['result' => "superadmin"]);
            } else if (strtolower($user->type) == 'admin') {
                return response()->json(['result' => "admin"]);
            } else if (strtolower($user->type) == 'manager') {
                return response()->json(['result' => "manager"]);
            }
        } else {
            response()->json(['result' => "invalid"]);
        }
    }

    public function adminLogin()
    {
        $adminEmail = Config::get('constants.Constants.adminEmail');
        $adminPassword = Config::get('constants.Constants.adminPassword');
        $data = 'email=' . $adminEmail . '&password=' . $adminPassword;
        $response = static::curl('/api/session', 'POST', '', $data, array(Config::get('constants.Constants.urlEncoded')));
        $res = json_decode($response->response);
        // dd($res);
        if (!isset($res->id))
            return redirect()->back()->with('error', 'Internet Connection error login.');
        session(['tc_id' => $res->id]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
