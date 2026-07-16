<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Yeh index function missing tha, isko yahan add kar diya hai
    public function index()
    {
        // Agar aapne contact ke liye view file banayi hai (views/contact.blade.php) toh:
        return view('contact');

        // Agar abhi tak blade file nahi banayi hai, toh check karne ke liye niche wali line chalu kar sakte hain:
        // return "Contact Page Coming Soon!";
    }
}
