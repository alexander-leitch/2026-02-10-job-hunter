@extends('layouts.app')

@section('title', 'Job Hunter - Agents')

@section('content')
<div class="animate-fade-in" style="max-width: 800px; margin: 0 auto;">
    <div style="margin-bottom: 2rem;">
        <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">Recruiters & Agents</h1>
        <p style="color: var(--text-secondary);">Tracking the recruiters who help you find jobs.</p>
    </div>

    <div class="card">
        <form action="{{ route('recruiters.store') }}" method="POST" style="display: flex; flex-direction: column; gap: 1.5rem; margin-bottom: 2rem;">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <input type="text" name="name" placeholder="Recruiter Name (e.g. John Doe)" required>
                <input type="text" name="agency_name" placeholder="Agency Name (e.g. Hays)">
            </div>
            <button type="submit" class="btn btn-primary">Add Agent</button>
        </form>

        <div style="background: rgba(30, 41, 59, 0.4); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.05); border-radius: 1.5rem; overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; background: rgba(255, 255, 255, 0.02); border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                        <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Agent / Agency</th>
                        <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">Applications</th>
                        <th style="padding: 1.25rem 1.5rem; color: #94a3b8; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody style="color: #e2e8f0;">
                    @forelse($recruiters as $recruiter)
                    <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.02); transition: background 0.2s; cursor: default;" onmouseover="this.style.background='rgba(255,255,255,0.02)'" onmouseout="this.style.background='transparent'">
                        <td style="padding: 1.25rem 1.5rem;">
                            <div style="font-weight: 600; color: #f8fafc; margin-bottom: 0.25rem;">{{ $recruiter->name }}</div>
                            <div style="font-size: 0.75rem; color: #64748b;">{{ $recruiter->agency_name ?: 'Independent Agent' }}</div>
                        </td>
                        <td style="padding: 1.25rem 1.5rem;">
                            <span style="font-size: 0.75rem; background: rgba(99, 102, 241, 0.1); color: #a5b4fc; padding: 0.25rem 0.5rem; border-radius: 0.375rem; border: 1px solid rgba(99, 102, 241, 0.2);">
                                {{ $recruiter->job_applications_count }} Applications
                            </span>
                        </td>
                        <td style="padding: 1.25rem 1.5rem; text-align: right;">
                            <form action="{{ route('recruiters.destroy', $recruiter) }}" method="POST" onsubmit="return confirm('Archive this agent?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                    style="background: none; border: none; color: #f43f5e; cursor: pointer; font-size: 0.8125rem; font-weight: 600; padding: 0; transition: color 0.2s;"
                                    onmouseover="this.style.color='#fb7185'" onmouseout="this.style.color='#f43f5e'">
                                    Archive
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="padding: 3rem; text-align: center; color: #64748b; font-size: 0.875rem;">
                            No agents tracked yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
