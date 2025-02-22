<?php

namespace App\Http\Controllers\User\Historical;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function checklists()
    {
        return view('user.historical.stats.checklists');
    }

    public function control()
    {
        return view('user.historical.stats.control');
    }

    public function maintenance()
    {
        return view('user.historical.stats.maintenance');
    }

    public function productivity()
    {
        return view('user.historical.stats.productivity');
    }

    public function security()
    {
        return view('user.historical.stats.security');
    }

    public function scoring()
    {
        return view('user.historical.stats.scoring');
    }
    public function documents()
    {
        return view('user.historical.stats.documents');
    }
}
