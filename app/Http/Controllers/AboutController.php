<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        // Agar file sections folder ke andar hai:
        return view('sections.about');
    }
}
