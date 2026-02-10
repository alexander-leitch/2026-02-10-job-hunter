<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Skill;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobApplication::latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    public function scan(\App\Services\JobScraperService $scraper)
    {
        $scraper->scrape();
        return redirect()->back()->with('success', 'Scan completed! Jobs matching your skills have been updated.');
    }
}
