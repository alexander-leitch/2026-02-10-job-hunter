@extends('layouts.app')

@section('title', 'Job Hunter - Edit Application')

@section('content')
<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: flex-end;">
        <div>
            <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Edit Application</h1>
            <p style="color: var(--text-secondary);">Update the details for {{ $job->title }}</p>
        </div>
        <a href="{{ route('jobs.index') }}" class="btn">Back to List</a>
    </div>

    <div class="card">
        <form action="{{ route('jobs.update', $job) }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem;">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Job Title</label>
                    <input type="text" name="title" value="{{ old('title', $job->title) }}" 
                        style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Job URL</label>
                    <input type="url" name="url" value="{{ old('url', $job->url) }}" 
                        style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Company</label>
                    <select name="company_id" style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;">
                        <option value="">Select Company</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id', $job->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Agent / Recruiter</label>
                    <select name="recruiter_id" style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;">
                        <option value="">Select Agent</option>
                        @foreach($recruiters as $recruiter)
                            <option value="{{ $recruiter->id }}" {{ old('recruiter_id', $job->recruiter_id) == $recruiter->id ? 'selected' : '' }}>
                                {{ $recruiter->name }} {{ $recruiter->agency_name ? "({$recruiter->agency_name})" : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Work Type</label>
                    <select name="work_type" style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;">
                        <option value="Remote" {{ old('work_type', $job->work_type) == 'Remote' ? 'selected' : '' }}>Remote</option>
                        <option value="Hybrid" {{ old('work_type', $job->work_type) == 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                        <option value="Office" {{ old('work_type', $job->work_type) == 'Office' ? 'selected' : '' }}>Office</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Status</label>
                    <select name="status" style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;">
                        <option value="pending" {{ old('status', $job->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="applied" {{ old('status', $job->status) == 'applied' ? 'selected' : '' }}>Applied</option>
                        <option value="interview" {{ old('status', $job->status) == 'interview' ? 'selected' : '' }}>Interview</option>
                        <option value="rejected" {{ old('status', $job->status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="offered" {{ old('status', $job->status) == 'offered' ? 'selected' : '' }}>Offered</option>
                    </select>
                </div>

                <div class="form-group">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Applied At</label>
                    <input type="date" name="applied_at" value="{{ old('applied_at', $job->applied_at ? $job->applied_at->format('Y-m-d') : '') }}" 
                        style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;">
                </div>
            </div>

            <div style="margin-top: 1rem;">
                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem;">Update Application</button>
            </div>
        </form>
    </div>
</div>
@endsection
