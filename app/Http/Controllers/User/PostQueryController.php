<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PostQuery;
use Auth;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class PostQueryController extends Controller
{
    public function postQuery(Request $request)
    {
        if ($request->ajax()) {
            $postQuery = PostQuery::where('company_id', Auth::user()->company_id)->with('user')->get();
            return DataTables::of($postQuery)->make(true);
        }
        $postQuery = PostQuery::where('company_id', Auth::user()->company_id)->count();
        return view('user.postquery', compact('postQuery'));
    }
    public function checkPostQuery(Request $request)
    {
        $postQuery = PostQuery::where('id', $request->postquery_id)->first();
        $postQuery->check = 1;
        $postQuery->save();
        return redirect('post/query')->with('success', 'Successfully check');
    }
}
