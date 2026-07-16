<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CareerController extends Controller
{
    // Dhyan rakhein yahan class ka naam CareerController hi hona chahiye
    public function index()
    {
        // Yeh career blade file ko load karega
        return view('career');
    }
}
