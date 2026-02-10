@extends('layouts.app')

@section('title', 'Job Hunter - Dashboard')

@section('content')
<div class="animate-fade-in">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Job Applications</h1>
        <p style="color: var(--text-secondary);">Tracking {{ $jobs->count() }} opportunities.</p>
    </div>

    <div class="job-grid">
        @forelse($jobs as $job)
            <div class="card">
                <div class="job-header">
                    <div>
                        <div class="job-title">{{ $job->title }}</div>
                        <div class="job-company">{{ $job->company }}</div>
                    </div>
                    <span class="badge badge-{{ $job->status }}">
                        {{ $job->status }}
                    </span>
                </div>

                <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 1rem;">
                    @if($job->location)
                        <span style="margin-right: 1rem; display: inline-flex; align-items: center;">
                            📍 {{ $job->location }}
                        </span>
                    @endif
                    @if($job->salary)
                        <span style="display: inline-flex; align-items: center;">
                            💰 {{ $job->salary }}
                        </span>
                    @endif
                </div>

                <div class="job-skills">
                    @foreach($job->skills_matched ?? [] as $skill)
                        <span class="skill-tag matched">{{ $skill }}</span>
                    @endforeach
                </div>

                <div style="margin-top: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                    <a href="{{ $job->url }}" target="_blank" style="color: var(--accent-primary); font-size: 0.85rem; text-decoration: none;">View Original Listing →</a>
                    <a href="#" class="btn" style="background: rgba(255,255,255,0.05); font-size: 0.8rem; padding: 0.4rem 0.8rem;">Edit</a>
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 4rem 2rem;">
                <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
                <h3>No jobs found matching your criteria.</h3>
                <p style="color: var(--text-secondary); margin-top: 0.5rem;">Try updating your skills or running a new scan.</p>
                <a href="{{ route('jobs.scan') }}" class="btn btn-primary" style="margin-top: 2rem;">Run Initial Scan</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
