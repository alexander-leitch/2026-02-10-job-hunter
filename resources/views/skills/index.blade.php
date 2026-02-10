@extends('layouts.app')

@section('title', 'Job Hunter - Manage Skills')

@section('content')
<div class="animate-fade-in" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Target Skills</h1>
        <p style="color: var(--text-secondary);">Jobs will be filtered and scored based on these keywords.</p>
    </div>

    <div class="card">
        <form action="{{ route('skills.store') }}" method="POST" style="display: flex; gap: 1rem; margin-bottom: 2rem;">
            @csrf
            <input type="text" name="name" placeholder="Add a skill (e.g. Laravel, React, Docker)" 
                style="flex: 1; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.75rem; color: white;" required>
            <button type="submit" class="btn btn-primary">Add Skill</button>
        </form>

        <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
            @forelse($skills as $skill)
                <div style="background: rgba(255,255,255,0.05); border: 1px solid var(--border-color); border-radius: 0.5rem; padding: 0.5rem 1rem; display: flex; align-items: center; gap: 1rem;">
                    <span>{{ $skill->name }}</span>
                    <form action="{{ route('skills.destroy', $skill) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: none; border: none; color: var(--danger); cursor: pointer; font-size: 1.2rem; line-height: 1;">×</button>
                    </form>
                </div>
            @empty
                <p style="color: var(--text-secondary); text-align: center; width: 100%;">No skills added yet.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
