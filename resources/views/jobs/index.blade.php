@extends('layouts.app')

@section('title', 'Job Hunter - Dashboard')

@section('content')
<div class="animate-fade-in">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Job Applications</h1>
        <p style="color: var(--text-secondary);">Tracking {{ $jobs->count() }} opportunities.</p>
    </div>

    <div class="spreadsheet-container">
        <table>
            <thead>
                <tr>
                    <th>Source</th>
                    <th>Title</th>
                    <th>Company</th>
                    <th>Type</th>
                    <th>Agent</th>
                    <th>Agent Company</th>
                    <th>Status</th>
                    <th>Applied At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                    <tr>
                        <td text-align="center">
                            <a href="{{ $job->url }}" target="_blank" class="link-icon" title="View Listing">🔗</a>
                        </td>
                        <td style="font-weight: 500;">{{ $job->title }}</td>
                        <td>{{ $job->companyRelation ? $job->companyRelation->name : $job->company }}</td>
                        <td>
                            <span class="type-pill type-{{ strtolower($job->work_type ?? 'remote') }}">
                                {{ $job->work_type ?? 'Remote' }}
                            </span>
                        </td>
                        <td>{{ $job->recruiter ? $job->recruiter->name : 'Direct' }}</td>
                        <td>{{ $job->recruiter ? $job->recruiter->agency_name : '-' }}</td>
                        <td>
                            <span class="badge badge-{{ $job->status }}">
                                {{ $job->status }}
                            </span>
                        </td>
                        <td style="color: var(--text-secondary); font-size: 0.8rem;">
                            {{ $job->applied_at ? $job->applied_at->format('Y-m-d') : '-' }}
                        </td>
                        <td>
                            <a href="{{ route('jobs.edit', $job) }}" class="btn" style="background: rgba(255,255,255,0.05); font-size: 0.8rem; padding: 0.3rem 0.6rem;">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 4rem;">
                            <div style="font-size: 2rem; margin-bottom: 1rem;">🔍</div>
                            <h3>No job applications found.</h3>
                            <a href="{{ route('jobs.scan') }}" class="btn btn-primary" style="margin-top: 1rem;">Run Initial Scan</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
