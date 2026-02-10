@extends('layouts.app')

@section('title', 'Job Hunter - Target Skills')

@section('content')
<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Target Skills</h1>
        <p style="color: var(--text-dim);">Define the keywords and technologies you are looking for in job descriptions.</p>
    </div>

    <div class="card" style="margin-bottom: 2rem;">
        <form action="{{ route('skills.store') }}" method="POST" style="display: flex; gap: 1rem; align-items: flex-end;">
            @csrf
            <div style="flex: 1;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--text-dim); font-size: 0.875rem; font-weight: 500;">Add New Skill</label>
                <input type="text" name="name" placeholder="e.g. Laravel, React, TypeScript..." required>
            </div>
            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 2rem;">Add Skill</button>
        </form>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1rem;">
        @forelse($skills as $skill)
            <div class="card" style="padding: 1.25rem; display: flex; justify-content: space-between; align-items: center; background: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.05); transition: all 0.3s ease;" 
                 onmouseover="this.style.transform='translateY(-2px)'; this.style.borderColor='var(--primary)'" 
                 onmouseout="this.style.transform='translateY(0)'; this.style.borderColor='rgba(255, 255, 255, 0.05)'">
                <span style="font-weight: 600; color: #f8fafc;">{{ $skill->name }}</span>
                <form action="{{ route('skills.destroy', $skill) }}" method="POST" style="display: inline;" onsubmit="return confirm('Remove this skill?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: #64748b; cursor: pointer; font-size: 1.25rem; transition: color 0.2s;" onmouseover="this.style.color='var(--danger)'" onmouseout="this.style.color='#64748b'">
                        <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </form>
            </div>
        @empty
            <div style="grid-column: 1 / -1; padding: 4rem; text-align: center; color: #64748b; background: rgba(30, 41, 59, 0.4); border-radius: 1.5rem; border: 1px dashed var(--border);">
                <div style="font-size: 2.5rem; margin-bottom: 1rem; opacity: 0.2;">🎯</div>
                <h3 style="color: #f8fafc; font-weight: 600; margin-bottom: 0.5rem;">No skills defined</h3>
                <p style="font-size: 0.875rem;">Add some skills to help the scraper find relevant jobs.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
