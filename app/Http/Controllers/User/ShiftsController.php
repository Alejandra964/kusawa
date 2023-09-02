<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shift;
use Yajra\DataTables\DataTables;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ShiftsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Shift::where('company_id',Auth::user()->company_id)->where('id', '>', 0)->with('company')->get();
            return DataTables::of($data)->addIndexColumn()->make(true);
        }
        // $data['companies'] = Company::all();
        $data['totalShifts'] = Shift::where('company_id',Auth::user()->company_id)->count();

        return view('user.shifts', compact('data'));
    }

    public function get($id)
    {
        return Shift::find($id);
    }

    public function create(Request $request)
    {
        // dd($request->all());
        $shift = new Shift();
        $shift->name = $request->name;
        $shift->company_id = Auth::user()->company_id;
        $shift->start = $request->start;
        $shift->end = $request->end;
        $shift->hours = $request->hours;
        $shift->save();

        return redirect('/shifts')->with('success', 'Shift Created successfully');
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $shift = Shift::find($request->shift_id);
        $shift->start = $request->start;
        $shift->end = $request->end;
        $shift->hours = $request->hours;
        $shift->save();

        return redirect('/shifts')->with('success', 'Shift Updated successfully');
    }

    public function delete($id)
    {
        $user = User::where('shift_id', $id)->first();
        if ($user != null) {
            return redirect()->back()->with('error', 'Shift assigned to operators. Cannot delete');
        }
        $shift = Shift::find($id);
        $shift->delete();
        return redirect('shifts')->with('success', 'Shift Deleted successfully');        
    }

    public function companyShifts()
    {
        return Shift::where('company_id', Auth::user()->company_id)->get();
        
    } 
}
