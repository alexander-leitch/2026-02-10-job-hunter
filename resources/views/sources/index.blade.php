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
            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 1rem;">
                    <input type="text" name="name" placeholder="Website Name (e.g. LinkedIn)" required>
                    <input type="url" name="url" placeholder="Search URL" required>
                </div>
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem;">CSS Selectors (JSON)</label>
                    <textarea name="selectors" placeholder='{"container": ".job-item", "title": "h2", "company": ".company-name", "link": "a.job-link", "description": ".summary"}' style="height: 100px; font-family: monospace;"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Add Source</button>
        </form>

        <div style="background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 1.5rem; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; background: rgba(255, 255, 255, 0.02); border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                        <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                        <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Source</th>
                        <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Selectors</th>
                        <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody style="color: #e2e8f0;">
                    @forelse($sources as $source)
                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.02); transition: background 0.2s; cursor: default;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.25rem 1.5rem;">
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <span style="display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: {{ $source->is_active ? '#10b981' : '#f43f5e' }}; box-shadow: 0 0 12px {{ $source->is_active ? '#10b98166' : '#f43f5e66' }};"></span>
                                <span style="font-size: 0.875rem; color: {{ $source->is_active ? '#10b981' : '#f43f5e' }}; font-weight: 500;">{{ $source->is_active ? 'Active' : 'Inactive' }}</span>
                            </div>
                        </td>
                        <td style="padding: 1.25rem 1.5rem;">
                            <div style="font-weight: 600; color: #f8fafc; margin-bottom: 0.25rem;">{{ $source->name }}</div>
                            <div style="font-size: 0.75rem; color: #64748b; font-family: ui-monospace, monospace;">{{ Str::limit($source->url, 40) }}</div>
                        </td>
                        <td style="padding: 1.25rem 1.5rem;">
                            @if($source->selectors)
                                <span style="font-size: 0.75rem; background: rgba(99, 102, 241, 0.1); color: #a5b4fc; padding: 0.25rem 0.5rem; border-radius: 0.375rem; border: 1px solid rgba(99, 102, 241, 0.2);">
                                    {{ count($source->selectors) }} selectors defined
                                </span>
                            @else
                                <span style="font-size: 0.75rem; color: #64748b;">No selectors</span>
                            @endif
                        </td>
                        <td style="padding: 1.25rem 1.5rem; text-align: right;">
                            <div style="display: flex; gap: 1rem; justify-content: flex-end; align-items: center;">
                                <a href="{{ route('sources.edit', $source) }}" 
                                    style="color: #6366f1; text-decoration: none; font-size: 0.8125rem; font-weight: 600; transition: color 0.2s;"
                                    onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#6366f1'">
                                    Edit
                                </a>
                                <form action="{{ route('sources.destroy', $source) }}" method="POST" onsubmit="return confirm('Archive this job source?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                        style="background: none; border: none; color: #f43f5e; cursor: pointer; font-size: 0.8125rem; font-weight: 600; padding: 0; transition: color 0.2s;"
                                        onmouseover="this.style.color='#fb7185'" onmouseout="this.style.color='#f43f5e'">
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 3rem; text-align: center; color: #64748b; font-size: 0.875rem;">
                            <div style="margin-bottom: 1rem; opacity: 0.5;">
                                <svg style="width: 48px; height: 48px; margin: 0 auto;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                            No sources added yet. Add a URL to start scanning.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
