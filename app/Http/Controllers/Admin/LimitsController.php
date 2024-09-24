<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class LimitsController extends Controller
{
    public function index(Request $request)
    {
        $limits = Limit::whereNull('company_id')->get();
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
        return view('admin.limits', compact('data'));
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
            $type = Limit::whereNull('company_id')->where('name', $key)->first();
            if ($type == null) {
                $type = new  Limit();
                $type->company_id = Auth::user()->company_id;
                $type->name = $key;
            }
            $type->value = $val;
            $type->save();
        }

         

        return redirect('admin/limits')->with('success', 'Limits Updated!');
    }
}
