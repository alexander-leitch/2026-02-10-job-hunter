<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Job Hunter')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    <div class="container">
        <header>
            <div class="logo">JobHunter</div>
            <nav>
                <a href="{{ route('jobs.index') }}"
                    class="{{ request()->routeIs('jobs.index') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('sources.index') }}" class="{{ request()->routeIs('sources.*') ? 'active' : '' }}">Sources</a>
            <a href="{{ route('companies.index') }}" class="{{ request()->routeIs('companies.*') ? 'active' : '' }}">Companies</a>
            <a href="{{ route('recruiters.index') }}" class="{{ request()->routeIs('recruiters.*') ? 'active' : '' }}">Agents</a>
                <a href="{{ route('skills.index') }}"
                    class="{{ request()->routeIs('skills.index') ? 'active' : '' }}">Skills</a>
                <a href="{{ route('jobs.scan') }}" class="btn btn-primary">Scan New Jobs</a>
            </nav>
        </header>

        <main>
            @if(session('success'))
                <div class="card" style="border-color: var(--success); background: rgba(74, 222, 128, 0.1);">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('scripts')
</body>

</html>