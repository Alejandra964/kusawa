<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App;
class DashboardController extends Controller
{

    public function index(){
        //dd('ddd');
        if (Auth::check()) {
            if(!(session()->get('locale'))){
                App::setLocale('sp');
                session()->put('locale', 'sp');
            }
                return view('user.dashboard');
        }
    }

    public function lang_change(Request $request)
    {
        
        App::setLocale($request->lang);
        session()->put('locale', $request->lang);  
        return redirect()->back();
    }

   
}
