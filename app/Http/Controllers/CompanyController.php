<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Company::withCount('jobApplications')->orderBy('name')->get();
        return view('companies.index', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:companies,name|max:255',
        ]);

        Company::create($request->only('name'));

        return redirect()->route('companies.index')->with('success', 'Company added successfully.');
    }

    public function destroy(Company $company)
    {
        $company->delete();
        return redirect()->route('companies.index')->with('success', 'Company removed successfully.');
    }
}
