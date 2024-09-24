<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Weight;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class WeightController extends Controller
{
    public function index(Request $request)
    {
        $weight = Weight::whereNull('company_id')->get();
        if ($request->ajax()) {
            return DataTables::of($weight)->make(true);
        }
        $data['impacts'] = 0;
        $data['daily_checklist'] = 0;
        $data['speeding'] = 0;
        $data['idling'] = 0;
        $data['hardBraking'] = 0;
        $data['hardCornering'] = 0;
        $data['excessiveAcceleration'] = 0;
        $data['documentation'] = 0;
        foreach ($weight as $val) {
            $data[$val->name] = $val->value;
        }
        return view('admin.weights', compact('data'));
    }

    public function update(Request $request)
    {
        $data =  $request->all();
        unset($data['_token']);

        foreach ($data as $key => $val) {
            // dd($key);   
            $type = Weight::whereNull('company_id')->where('name', $key)->first();
            if ($type == null) {
                $type = new  Weight();
                $type->company_id = null;
                $type->name = $key;
            }
            $type->value = $val;
            $type->save();
        }
        return redirect('weights')->with('success', 'Weights Updated!');
    }
}
