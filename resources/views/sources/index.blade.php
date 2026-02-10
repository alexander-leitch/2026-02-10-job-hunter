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
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <div style="display: flex; gap: 1rem;">
                    <input type="text" name="name" placeholder="Website Name (e.g. LinkedIn)" 
                        style="flex: 1; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
                    <input type="url" name="url" placeholder="Search URL" 
                        style="flex: 2; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary); font-size: 0.8rem;">CSS Selectors (JSON)</label>
                    <textarea name="selectors" placeholder='{"container": ".job-item", "title": "h2", "company": ".company-name", "link": "a.job-link", "description": ".summary"}' 
                        style="width: 100%; height: 100px; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white; font-family: monospace;"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Source</button>
        </form>

        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse($sources as $source)
                <div style="background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 1.5rem; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">
                                <th style="padding: 1rem; color: #94a3b8; font-weight: 600;">Status</th>
                                <th style="padding: 1rem; color: #94a3b8; font-weight: 600;">Source</th>
                                <th style="padding: 1rem; color: #94a3b8; font-weight: 600;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sources as $source)
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); transition: background 0.2s;">
                                <td style="padding: 1rem;">
                                    <span style="display: inline-block; width: 10px; height: 10px; border-radius: 50%; background: {{ $source->is_active ? '#10b981' : '#ef4444' }}; box-shadow: 0 0 10px {{ $source->is_active ? '#10b98166' : '#ef444466' }};"></span>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="font-weight: 600; color: white;">{{ $source->name }}</div>
                                    <div style="font-size: 0.75rem; color: #64748b;">{{ $source->url }}</div>
                                </td>
                                <td style="padding: 1rem;">
                                    <div style="display: flex; gap: 0.75rem;">
                                        <a href="{{ route('sources.edit', $source) }}" style="color: #a5b4fc; text-decoration: none; font-size: 0.875rem; font-weight: 500;">Edit</a>
                                        <form action="{{ route('sources.destroy', $source) }}" method="POST" onsubmit="return confirm('Remove this source?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: none; border: none; color: #f87171; cursor: pointer; font-size: 0.875rem; font-weight: 500; padding: 0;">Remove</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @empty
                <p style="color: var(--text-secondary); text-align: center; width: 100%;">No sources added yet. Add a URL to start scanning.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
