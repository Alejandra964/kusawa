<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\Routing\Matcher\RedirectableUrlMatcher;
use Yajra\DataTables\DataTables;

class ShiftsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Shift::where('id', '>', 0)->with('company')->get();
            return DataTables::of($data)->addIndexColumn()->make(true);
        }
        $data['companies'] = Company::all();
        $data['totalShifts'] = Shift::count();

        return view('admin.shifts', compact('data'));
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
        $shift->company_id = $request->company_id;
        $shift->start = $request->start;
        $shift->end = $request->end;
        $shift->hours = $request->hours;
        $shift->save();

        return redirect('admin/shifts')->with('success', 'Shift Created successfully');
    }

    public function update(Request $request)
    {
        // dd($request->all());
        $shift = Shift::find($request->shift_id);
        $shift->company_id = $request->company_id;
        $shift->start = $request->start;
        $shift->end = $request->end;
        $shift->hours = $request->hours;
        $shift->save();

        return redirect('admin/shifts')->with('success', 'Shift Updated successfully');
    }

    public function delete($id)
    {
        $user = User::where('shift_id', $id)->first();
        if ($user != null) {
            return redirect()->back()->with('error', 'Shift assigned to operators. Cannot delete');
        }
        $shift = Shift::find($id);
        $shift->delete();
        return redirect('admin/shifts')->with('success', 'Shift Deleted successfully');        
    }

    public function companyShifts($id)
    {
        return Shift::where('company_id', $id)->get();
        
    }
}
