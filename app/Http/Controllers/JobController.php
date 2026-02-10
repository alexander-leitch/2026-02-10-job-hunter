<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\Skill;
use App\Models\Company;
use App\Models\Recruiter;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobApplication::with(['companyRelation', 'recruiter'])->latest()->get();
        return view('jobs.index', compact('jobs'));
    }

    public function scan(\App\Services\JobScraperService $scraper)
    {
        $scraper->scrape();
        return redirect()->back()->with('success', 'Scan completed! Jobs matching your skills have been updated.');
    }

    public function edit(JobApplication $job)
    {
        $companies = Company::orderBy('name')->get();
        $recruiters = Recruiter::orderBy('name')->get();
        return view('jobs.edit', compact('job', 'companies', 'recruiters'));
    }

    public function update(Request $request, JobApplication $job)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company_id' => 'nullable|exists:companies,id',
            'recruiter_id' => 'nullable|exists:recruiters,id',
            'work_type' => 'nullable|string|in:Remote,Hybrid,Office',
            'status' => 'required|string',
            'applied_at' => 'nullable|date',
            'url' => 'required|url',
        ]);

        $job->update($validated);

        return redirect()->route('jobs.index')->with('success', 'Job application updated successfully.');
    }

    public function destroy(JobApplication $job)
    {
        $job->delete();
        return redirect()->route('jobs.index')->with('success', 'Job application removed.');
    }
}
