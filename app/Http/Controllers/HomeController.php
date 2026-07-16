<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // 1. Aapka purana index function (jo home page load karta hai)
    public function index()
    {
        return view('home');
    }

    // 2. Yeh aapka form submit karne wala function (Ab yeh class ke andar hai)
    public function formSubmit(Request $request)
    {
        // Abhi ke liye user ko success message ke sath wapas bhejne ke liye:
        return redirect()->back()->with('success', 'Aapka form successfully submit ho gaya hai!');
    }
} // Pura Class yahan aakar band hona chahiye
