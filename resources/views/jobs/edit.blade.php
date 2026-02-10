@extends('layouts.app')

@section('title', 'Job Hunter - Edit Application')

@section('content')
<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Edit Application</h1>
            <p style="color: var(--text-dim);">Finalize details for the <span style="color: var(--secondary)">{{ $job->title }}</span> position.</p>
        </div>
        <a href="{{ route('jobs.index') }}" class="btn" style="background: rgba(255,255,255,0.05); color: var(--text-dim);">
            Cancel
        </a>
    </div>

    <div class="card">
        <form action="{{ route('jobs.update', $job) }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Job Title</label>
                    <input type="text" name="title" value="{{ old('title', $job->title) }}" required>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Listing URL</label>
                    <input type="url" name="url" value="{{ old('url', $job->url) }}" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Company</label>
                    <select name="company_id">
                        <option value="">Select Company</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ (old('company_id', $job->company_id) == $company->id) ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Recruiter / Agent</label>
                    <select name="recruiter_id">
                        <option value="">Direct / No Recruiter</option>
                        @foreach($recruiters as $recruiter)
                            <option value="{{ $recruiter->id }}" {{ (old('recruiter_id', $job->recruiter_id) == $recruiter->id) ? 'selected' : '' }}>
                                {{ $recruiter->name }} {{ $recruiter->agency_name ? "({$recruiter->agency_name})" : "" }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Work Mode</label>
                    <select name="work_type">
                        <option value="Remote" {{ old('work_type', $job->work_type) == 'Remote' ? 'selected' : '' }}>Remote</option>
                        <option value="Hybrid" {{ old('work_type', $job->work_type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                        <option value="Office" {{ old('work_type', $job->work_type) == 'Office' ? 'selected' : '' }}>Office</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Current Status</label>
                    <select name="status">
                        <option value="pending" {{ old('status', $job->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="applied" {{ old('status', $job->status) == 'applied' ? 'selected' : '' }}>Applied</option>
                        <option value="interview" {{ old('status', $job->status) == 'interview' ? 'selected' : '' }}>Interviewing</option>
                        <option value="rejected" {{ old('status', $job->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="offered" {{ old('status', $job->status) == 'offered' ? 'selected' : '' }}>Offer Received</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Applied Date</label>
                    <input type="date" name="applied_at" value="{{ old('applied_at', $job->applied_at ? $job->applied_at->format('Y-m-d') : '') }}">
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 2; padding: 1rem;">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection
