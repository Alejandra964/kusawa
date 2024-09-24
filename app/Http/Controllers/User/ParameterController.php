<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Parameter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\DataTables;

class ParameterController extends Controller
{
    public function index(Request $request)
    {
        $parameters = Parameter::where('company_id', Auth::user()->company_id)->get();
        if ($request->ajax()) {
            return DataTables::of($parameters)->make(true);
        }

        $data['parameter_model_operator'] = 0;
        $data['parameter_safe_operator'] = 0;
        $data['parameter_risky_operator'] = 0;
        foreach ($parameters as $val) {
            $data[$val->name] = $val->value;
        }
        return view('user.parameters', compact('data'));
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
            $type = Parameter::where('company_id', Auth::user()->company_id)->where('name', $key)->first();
            if ($type == null) {
                $type = new  Parameter();
                $type->company_id = Auth::user()->company_id;
                $type->name = $key;
            }
            $type->value = $val;
            $type->save();
        }

        $type = Parameter::where('company_id', Auth::user()->company_id)->where('name', 'parameter_risky_operator')->first();
        if ($type == null) {
            $type = new  Parameter();
            $type->company_id = Auth::user()->company_id;
            $type->name = 'parameter_risky_operator';
        }
        $type->value = $request->parameter_safe_operator -1;
        $type->save();

        return redirect('parameters')->with('success', 'Parameters Updated!');
    }
}
