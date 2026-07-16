<?php
namespace App\Http\Controllers;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog'); // <-- ye sabse jaruri
    }
}
