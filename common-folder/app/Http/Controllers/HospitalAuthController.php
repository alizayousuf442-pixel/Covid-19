<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HospitalAuthController extends Controller
{
 public function index()
    {
        return view('hospital.vaccine.dashboard');
    }
}
