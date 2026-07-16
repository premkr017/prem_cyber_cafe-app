<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GalleryController extends Controller
{
    // Controller ke andar hamesha aisa function hona chahiye:
    public function index()
    {
        // Agar aapke paas gallery.blade.php hai toh:
        return view('gallery');

        // Agar file nahi banayi hai, toh check karne ke liye:
        // return "Gallery Page Coming Soon!";
    }
}
