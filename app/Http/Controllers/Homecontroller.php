<?php

namespace App\Http\Controllers;
use App\Exports\AgencyExports;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Homecontroller extends Controller
{
    public function home()
    {
        return view('home');
    }
}