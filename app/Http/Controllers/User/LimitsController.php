<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class LimitsController extends Controller
{
    public function index(Request $request)
    {
        $limits = Limit::where('company_id', Auth::user()->company_id)->get();
        if ($request->ajax()) {
            return DataTables::of($limits)->make(true);
        }

        $data['impacts'] = 0;
        $data['speeding'] = 0;
        $data['idling'] = 0;
        $data['hardBraking'] = 0;
        $data['hardCornering'] = 0;
        $data['excessiveAcceleration'] = 0;
        foreach ($limits as $val) {
            $data[$val->name] = $val->value;
        }
        return view('user.limits', compact('data'));
    }

    public function update(Request $request)
    {
        $data =  $request->all();
        unset($data['_token']);
        // dd($data);
        // $weight = Weight::where('company_id',Auth::user()->company_id)->get();
        // dd($data);

        foreach ($data as $key => $val) {
            // dd($key);   
            $type = Limit::where('company_id', Auth::user()->company_id)->where('name', $key)->first();
            if ($type == null) {
                $type = new  Limit();
                $type->company_id = Auth::user()->company_id;
                $type->name = $key;
            }
            $type->value = $val;
            $type->save();
        }

         

        return redirect('limits')->with('success', 'Limits Updated!');
    }
}
