<?php

namespace App\Http\Controllers\Admin\Historical;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrendsController extends Controller
{
    public function checklists()
    {
        return view('admin.historical.trends.checklists');
    }

    public function maintenance()
    {
        return view('admin.historical.trends.maintenance');
    }   

    public function productivity()
    {
        return view('admin.historical.trends.productivity');
    }
    public function control()
    {
        return view('admin.historical.trends.control');
    }
}
