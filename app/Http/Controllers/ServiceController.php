<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServiceController extends Controller
{
    //  Ab ye sahi hai: Yahan sirf logic ya view return hoga
    public function index()
    {
        return view('services'); // ya jo bhi aap data return karna chahein
    }
}
