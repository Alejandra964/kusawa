<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyEmail;
use App\Models\PostQuery;
use Auth;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class PostQueryController extends Controller
{
    public function postQuery(Request $request)
    {
        if ($request->ajax()) {
            $postQuery = PostQuery::where('company_id', null)->with('user')->get();
            return DataTables::of($postQuery)->make(true);
        }
        $postQuery = PostQuery::where('company_id', null)->count();
        $emails = CompanyEmail::where('company_id', null)->pluck('emails')->toArray();
        return view('admin.postquery', compact('postQuery', 'emails'));
    }
    public function checkPostQuery(Request $request)
    {
        $postQuery = PostQuery::where('id', $request->postquery_id)->first();
        $postQuery->check = 1;
        $postQuery->save();
        return redirect('admin/post/query')->with('success', 'Successfully check');
    }

    public function saveEmails(Request $request)
    {
        $emailsArray = array_map('trim', explode(',', $request->emails));

        if (count($emailsArray) !== count(array_unique($emailsArray))) {
            return redirect()->back()->with('error', 'Duplicate emails are not allowed.');
        }

        CompanyEmail::where('company_id', null)->delete();

        $email = new CompanyEmail();
        $email->emails = implode(',', $emailsArray);
        $email->save();
        return redirect()->back()->with('success', 'Emails saved successfully.');
    }
}
