<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        // Ek temporary dummy array banaya hai taaki page par jobs dikh sakein
        $jobs = collect([
            (object)[
                'title' => 'Railway NTPC Recruitment 2026',
                'department' => 'Indian Railways',
                'last_date' => '31-08-2026',
                'apply_link' => 'https://www.rrb.gov.in'
            ],
            (object)[
                'title' => 'SSC CGL Online Form',
                'department' => 'Staff Selection Commission',
                'last_date' => '15-09-2026',
                'apply_link' => 'https://ssc.gov.in'
            ]
        ]);

        // 'jobs' view ko load karte waqt humne compact('jobs') ke zariye variable ko bhej diya
        return view('jobs', compact('jobs'));
    }
}
