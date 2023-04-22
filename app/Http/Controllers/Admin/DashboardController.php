<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\DashboardService;
use App;

class DashboardController extends Controller
{

    protected $DashboardService;

    public function __construct(DashboardService $DashboardService)
    {
        $this->DashboardService = $DashboardService;
    }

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

    public function status(Request $request)
    {
        return $this->DashboardService->status();
       
    }

    public function shifts(Request $request)
    {
        return $this->DashboardService->shifts();
       
    }

    
    public function idle_time(Request $request)
    {
        return $this->DashboardService->idle_time();
       
    }

    public function alarms(Request $request)
    {
        return $this->DashboardService->alarms();
       
    }


}

