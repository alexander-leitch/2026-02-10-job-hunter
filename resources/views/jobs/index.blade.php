@extends('layouts.app')

@section('title', 'Job Hunter - Dashboard')

@section('content')
<div class="animate-fade-in">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Job Applications</h1>
            <p style="color: var(--text-dim);">Tracking {{ $jobs->count() }} opportunities.</p>
        </div>
        <div style="display: flex; gap: 1rem;">
            <a href="{{ route('jobs.scan') }}" class="btn btn-primary">
                <svg style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                </svg>
                Scan Now
            </a>
        </div>
    </div>

    @if($jobs->where('status', 'pending')->count() > 0)
    <div style="margin-bottom: 1.5rem; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.2); border-radius: 1rem; padding: 1rem; display: flex; align-items: center; justify-content: space-between;">
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <span style="font-size: 1.25rem;">✨</span>
            <span style="font-weight: 600; color: var(--secondary);">{{ $jobs->where('status', 'pending')->count() }} new jobs found!</span>
        </div>
        <div style="font-size: 0.875rem; color: var(--text-dim);">
            These are marked as <strong>Pending</strong>. Review and apply below.
        </div>
    </div>
    @endif

    <div style="background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 1.5rem; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="text-align: left; background: rgba(255, 255, 255, 0.02); border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                    <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Role Details</th>
                    <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Company / Agent</th>
                    <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Type / Applied</th>
                    <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Status</th>
                    <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody style="color: #e2e8f0;">
                @forelse($jobs as $job)
                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.02); transition: background 0.2s; cursor: default;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                    <td style="padding: 1.25rem 1.5rem;">
                        <div style="font-weight: 600; color: #f8fafc; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 0.5rem;">
                            {{ $job->title }}
                            @if($job->status === 'pending')
                                <span style="background: var(--primary); color: white; font-size: 0.625rem; padding: 0.125rem 0.375rem; border-radius: 0.25rem; text-transform: uppercase;">New</span>
                            @endif
                        </div>
                        <div style="font-size: 0.75rem; color: #64748b;">ID: {{ $job->id }}</div>
                    </td>
                    <td style="padding: 1.25rem 1.5rem;">
                        <div style="color: #cbd5e1; font-size: 0.9375rem; font-weight: 500;">
                            {{ $job->companyRelation ? $job->companyRelation->name : ($job->company ?? 'Unknown') }}
                        </div>
                        <div style="font-size: 0.75rem; color: #64748b;">
                            {{ $job->recruiter ? $job->recruiter->name . ($job->recruiter->agency_name ? " via " . $job->recruiter->agency_name : "") : 'Direct Application' }}
                        </div>
                    </td>
                    <td style="padding: 1.25rem 1.5rem;">
                        <div style="margin-bottom: 0.375rem;">
                            <span style="font-size: 0.7rem; background: rgba(255, 255, 255, 0.05); color: #94a3b8; padding: 0.125rem 0.5rem; border-radius: 0.25rem; border: 1px solid rgba(255, 255, 255, 0.1);">
                                {{ $job->work_type ?? 'Remote' }}
                            </span>
                        </div>
                        <div style="font-size: 0.75rem; color: #64748b;">
                            {{ $job->applied_at ? $job->applied_at->format('M d, Y') : 'Not applied' }}
                        </div>
                    </td>
                    <td style="padding: 1.25rem 1.5rem;">
                        <span class="badge badge-{{ $job->status }}">
                            {{ ucfirst($job->status) }}
                        </span>
                    </td>
                    <td style="padding: 1.25rem 1.5rem; text-align: right;">
                        <div style="display: flex; gap: 1rem; justify-content: flex-end; align-items: center;">
                            <a href="{{ $job->url }}" target="_blank" 
                                style="color: var(--secondary); text-decoration: none; font-size: 0.8125rem; font-weight: 600; display: flex; align-items: center; gap: 0.25rem; transition: all 0.2s;"
                                onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                                <svg style="width: 1rem; height: 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                Apply
                            </a>
                            
                            <a href="{{ route('jobs.edit', $job) }}" 
                                style="color: #6366f1; text-decoration: none; font-size: 0.8125rem; font-weight: 600; transition: color 0.2s;"
                                onmouseover="this.style.color='#818cf8'" onmouseout="this.style.color='#6366f1'">
                                Edit
                            </a>

                            <form action="{{ route('jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Delete this job record?')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 0.8125rem; font-weight: 600; padding: 0; transition: color 0.2s;"
                                    onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='#64748b'">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 4rem; text-align: center; color: #64748b;">
                        <div style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.2;">🔍</div>
                        <h3 style="color: #f8fafc; font-weight: 600; margin-bottom: 0.5rem;">No applications yet</h3>
                        <p style="font-size: 0.875rem; margin-bottom: 1.5rem;">Add some sources and run a scan to find opportunities.</p>
                        <a href="{{ route('jobs.scan') }}" class="btn btn-primary">Run First Scan</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
