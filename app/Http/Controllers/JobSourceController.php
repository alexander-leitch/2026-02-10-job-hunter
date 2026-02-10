<?php

namespace App\Http\Controllers;

use App\Models\JobSource;
use Illuminate\Http\Request;

class JobSourceController extends Controller
{
    public function index()
    {
        $sources = JobSource::all();
        return view('sources.index', compact('sources'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:255',
        ]);

        JobSource::create($request->all());

        return redirect()->back()->with('success', 'Job source added successfully!');
    }

    public function destroy(JobSource $source)
    {
        $source->delete();
        return redirect()->back()->with('success', 'Job source removed successfully!');
    }
}
