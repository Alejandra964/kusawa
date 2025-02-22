<?php

namespace App\Http\Controllers\Admin\Historical;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function checklists()
    {
        return view('admin.historical.stats.checklists');
    }   

    public function control()
    {
        return view('admin.historical.stats.control');
    }
    public function maintenance()
    {
        return view('admin.historical.stats.maintenance');
    }
    public function productivity()
    {
        return view('admin.historical.stats.productivity');
    }

    public function security()
    {
        return view('admin.historical.stats.security');
    }
    public function scoring()
    {
        return view('admin.historical.stats.scoring');
    }

    public function documents()
    {
        return view('admin.historical.stats.documents');
    }
}
