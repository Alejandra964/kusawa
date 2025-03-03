<?php

namespace App\Http\Controllers\User;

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
            $postQuery = PostQuery::where('company_id', Auth::user()->company_id)->with('user.company', 'forklift')->get();
            return DataTables::of($postQuery)->make(true);
        }
        $postQuery = PostQuery::where('company_id', Auth::user()->company_id)->count();
        $emails = CompanyEmail::where('company_id', Auth::user()->company_id)->pluck('emails')->toArray();
        return view('user.postquery', compact('postQuery', 'emails'));
    }
    public function checkPostQuery(Request $request)
    {
        $postQuery = PostQuery::where('id', $request->postquery_id)->first();
        $postQuery->check = 1;
        $postQuery->save();
        return redirect('post/query')->with('success', 'Successfully check');
    }

    public function saveEmails(Request $request)
    {
        $emailsArray = array_map('trim', explode(',', $request->emails));

        if (count($emailsArray) !== count(array_unique($emailsArray))) {
            return redirect()->back()->with('error', 'Duplicate emails are not allowed.');
        }

        CompanyEmail::where('company_id', Auth::user()->company_id)->delete();

        $email = new CompanyEmail();
        $email->emails = implode(',', $emailsArray);
        $email->company_id = Auth::user()->company_id;
        $email->save();
        return redirect()->back()->with('success', 'Emails saved successfully.');
    }

}
