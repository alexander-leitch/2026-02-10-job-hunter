@extends('layouts.app')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <h1 style="font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #fff 0%, #a5b4fc 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            Edit Job Source
        </h1>
        <a href="{{ route('sources.index') }}" style="color: #a5b4fc; text-decoration: none; font-weight: 500;">&larr; Back to Sources</a>
    </div>

    <div style="background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 1.5rem; padding: 2rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);">
        <form action="{{ route('sources.update', $source) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: #94a3b8; margin-bottom: 0.5rem; font-size: 0.875rem;">Source Name</label>
                <input type="text" name="name" value="{{ old('name', $source->name) }}" required
                    style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.75rem; padding: 0.75rem 1rem; color: white; outline: none; transition: border-color 0.2s;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: #94a3b8; margin-bottom: 0.5rem; font-size: 0.875rem;">Website URL</label>
                <input type="url" name="url" value="{{ old('url', $source->url) }}" required
                    style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.75rem; padding: 0.75rem 1rem; color: white; outline: none; transition: border-color 0.2s;">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; color: #94a3b8; margin-bottom: 0.5rem; font-size: 0.875rem;">Status</label>
                <select name="is_active" style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.75rem; padding: 0.75rem 1rem; color: white; outline: none;">
                    <option value="1" {{ old('is_active', $source->is_active) ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ old('is_active', $source->is_active) ? '' : 'selected' }}>Inactive</option>
                </select>
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; color: #94a3b8; margin-bottom: 0.5rem; font-size: 0.875rem;">CSS Selectors (JSON)</label>
                <textarea name="selectors" 
                    style="width: 100%; height: 200px; background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.1); border-radius: 0.75rem; padding: 1rem; color: white; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size: 0.875rem; line-height: 1.5; outline: none;">{{ old('selectors', json_encode($source->selectors, JSON_PRETTY_PRINT)) }}</textarea>
                <p style="margin-top: 0.5rem; color: #64748b; font-size: 0.75rem;">
                    Required keys: container, title, company, link, description. <br>
                    Optional: salary, location, agent_name, agent_company, work_type
                </p>
            </div>

            <button type="submit" 
                style="width: 100%; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: white; border: none; padding: 1rem; border-radius: 0.75rem; font-weight: 600; cursor: pointer; transition: transform 0.2s, box-shadow 0.2s;">
                Update Source Configuration
            </button>
        </form>
    </div>
</div>
@endsection
