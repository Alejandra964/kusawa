<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ForkliftInspection;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class InspectionController extends Controller
{
   
    public function fileStore($fileName)
    {
        $fileStoreName = "";
        if (request()->hasFile($fileName)) {
            $fileExt = request()->file($fileName)->getClientOriginalExtension();
            $fileStoreName = time() . '.' . $fileExt;
            request()->file($fileName)->storeAs('public/user-profile-images', $fileStoreName);
            $fileStoreName = 'storage/user-profile-images/' . $fileStoreName;
        }
        return $fileStoreName;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $users = ForkliftInspection::with('forklift','operator')->get();
            return DataTables::of($users)->make(true);
        }
        return view('user/inspections');
    }

    public function details($id)
    {
        $detail = ForkliftInspection::where('id', $id)->with('forklift','operator')->first();
        return view('user/inspection_detail', compact('detail'));
    }
}
