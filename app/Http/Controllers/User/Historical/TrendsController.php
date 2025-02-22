<?php

namespace App\Http\Controllers\User\Historical;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TrendsController extends Controller
{
    public function checklists()
    {
        return view('user.historical.trends.checklists');
    }

    public function maintenance()
    {
        return view('user.historical.trends.maintenance');
    }
    public function productivity()
    {
        return view('user.historical.trends.productivity');
    }
    public function control()
    {
        return view('user.historical.trends.control');
    }
}
