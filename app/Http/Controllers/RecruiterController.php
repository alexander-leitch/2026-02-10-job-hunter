<?php

namespace App\Http\Controllers;

use App\Models\Recruiter;
use Illuminate\Http\Request;

class RecruiterController extends Controller
{
    public function index()
    {
        $recruiters = Recruiter::withCount('jobApplications')->orderBy('name')->get();
        return view('recruiters.index', compact('recruiters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'agency_name' => 'nullable|string|max:255',
        ]);

        Recruiter::create($request->only('name', 'agency_name'));

        return redirect()->route('recruiters.index')->with('success', 'Recruiter added successfully.');
    }

    public function destroy(Recruiter $recruiter)
    {
        $recruiter->delete();
        return redirect()->route('recruiters.index')->with('success', 'Recruiter removed successfully.');
    }
}
