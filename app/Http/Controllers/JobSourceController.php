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
            'url' => 'required|url',
            'selectors' => 'nullable|string', // We'll store it as JSON string then cast
        ]);

        $selectors = null;
        if ($request->filled('selectors')) {
            $decodedSelectors = json_decode($request->selectors, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['selectors' => 'Invalid JSON format for selectors.'])->withInput();
            }
            $selectors = $decodedSelectors;
        }

        JobSource::create([
            'name' => $request->name,
            'url' => $request->url,
            'selectors' => $selectors,
        ]);

        return redirect()->route('sources.index')->with('success', 'Source added successfully.');
    }

    public function edit(JobSource $source)
    {
        return view('sources.edit', compact('source'));
    }

    public function update(Request $request, JobSource $source)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
            'selectors' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $selectors = null;
        if ($request->filled('selectors')) {
            $decodedSelectors = json_decode($request->selectors, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                return back()->withErrors(['selectors' => 'Invalid JSON format for selectors.'])->withInput();
            }
            $selectors = $decodedSelectors;
        }

        $source->update([
            'name' => $request->name,
            'url' => $request->url,
            'selectors' => $selectors,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('sources.index')->with('success', 'Source updated successfully.');
    }

    public function destroy(JobSource $source)
    {
        $source->delete();
        return redirect()->route('sources.index')->with('success', 'Job source removed successfully!');
    }
}
