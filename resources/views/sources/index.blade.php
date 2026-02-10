@extends('layouts.app')

@section('title', 'Job Hunter - Job Sources')

@section('content')
<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Job Sources</h1>
        <p style="color: var(--text-secondary);">Manage the websites that the application scans for new jobs.</p>
    </div>

    <div class="card">
        <form action="{{ route('sources.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1rem; margin-bottom: 2rem;">
            @csrf
            <div style="display: flex; gap: 1rem;">
                <input type="text" name="name" placeholder="Website Name (e.g. LinkedIn)" 
                    style="flex: 1; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
                <input type="url" name="url" placeholder="Search URL (e.g. https://linkedin.com/jobs/search/...)" 
                    style="flex: 2; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
            </div>
            <button type="submit" class="btn btn-primary">Add Source</button>
        </form>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse($sources as $source)
                <div class="card" style="margin-bottom: 0; padding: 1rem; display: flex; justify-content: space-between; align-items: center; background: rgba(255,255,255,0.02);">
                    <div>
                        <div style="font-weight: 600;">{{ $source->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--text-secondary); max-width: 400px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            {{ $source->url }}
                        </div>
                    </div>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <span class="badge" style="background: {{ $source->is_active ? 'rgba(74, 222, 128, 0.1)' : 'rgba(248, 113, 113, 0.1)' }}; color: {{ $source->is_active ? 'var(--success)' : 'var(--danger)' }};">
                            {{ $source->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        <form action="{{ route('sources.destroy', $source) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" style="background: rgba(248, 113, 113, 0.1); color: var(--danger); padding: 0.25rem 0.75rem;">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p style="color: var(--text-secondary); text-align: center; width: 100%;">No sources added yet. Add a URL to start scanning.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
