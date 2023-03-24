<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App;

class DashboardController extends Controller
{
    public function index(){
        if (Auth::check()) {
            if(!(session()->get('locale'))){
                
                App::setLocale('sp');
                session()->put('locale', 'sp');
               
            }
            
            return view('admin/dashboard');
        }
    }
    public function lang_change(Request $request)
    {
        
        App::setLocale($request->lang);
        session()->put('locale', $request->lang);  
        return redirect()->back();
    }

}

