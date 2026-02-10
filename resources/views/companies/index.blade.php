@extends('layouts.app')

@section('title', 'Job Hunter - Companies')

@section('content')
<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Companies</h1>
        <p style="color: var(--text-secondary);">Manage the companies you've applied to.</p>
    </div>

    <div class="card">
        <form action="{{ route('companies.store') }}" method="POST" style="display: flex; gap: 1rem; margin-bottom: 2rem;">
            @csrf
            <input type="text" name="name" placeholder="Company Name (e.g. Google)" 
                style="flex: 1; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
            <button type="submit" class="btn btn-primary">Add Company</button>
        </form>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse($companies as $company)
                <div class="card" style="margin-bottom: 0; padding: 1rem; display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.02);">
                    <div>
                        <div style="font-weight: 600;">{{ $company->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary);">
                            {{ $company->job_applications_count }} Applications
                        </div>
                    </div>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <form action="{{ route('companies.destroy', $company) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(248, 113, 113, 0.1); color: var(--danger); padding: 0.25rem 0.75rem;" onclick="return confirm('Are you sure you want to delete this company? All associated job applications will have their company reference removed.')">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="color: var(--text-secondary); text-align: center; width: 100%;">No companies found.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
