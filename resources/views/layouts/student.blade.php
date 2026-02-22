<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - EduSetu Student</title>
    <style>
        /* ============================================
           EduSetu Student — Professional Design System
           ============================================ */
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #eef2ff;
            --success: #10b981;
            --success-light: #ecfdf5;
            --warning: #f59e0b;
            --warning-light: #fffbeb;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --info: #3b82f6;
            --info-light: #eff6ff;
            --purple: #8b5cf6;
            --purple-light: #f5f3ff;

            --gray-50: #f9fafb; --gray-100: #f3f4f6; --gray-200: #e5e7eb;
            --gray-300: #d1d5db; --gray-400: #9ca3af; --gray-500: #6b7280;
            --gray-600: #4b5563; --gray-700: #374151; --gray-800: #1f2937;
            --gray-900: #111827;

            --sidebar-width: 260px;
            --sidebar-bg: linear-gradient(180deg, #312e81 0%, #4338ca 50%, #6366f1 100%);
            --topbar-height: 64px;
            --radius: 10px;
            --radius-sm: 6px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: var(--gray-50);
            color: var(--gray-700);
            font-size: 0.9rem;
            line-height: 1.5;
        }
        a { color: var(--primary); text-decoration: none; }
        a:hover { color: var(--primary-dark); }

        /* Layout */
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: var(--sidebar-width); background: var(--sidebar-bg);
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 100;
            display: flex; flex-direction: column; overflow-y: auto;
        }
        .main { margin-left: var(--sidebar-width); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            height: var(--topbar-height); background: #fff; border-bottom: 1px solid var(--gray-200);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; position: sticky; top: 0; z-index: 50; box-shadow: var(--shadow-sm);
        }
        .content { padding: 1.75rem 2rem; flex: 1; max-width: 1280px; width: 100%; }

        /* Sidebar */
        .sidebar-brand {
            padding: 1.5rem 1.25rem; display: flex; align-items: center; gap: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand-icon {
            width: 38px; height: 38px; background: rgba(255,255,255,0.2);
            border-radius: var(--radius-sm); display: flex; align-items: center;
            justify-content: center; font-size: 1.2rem;
        }
        .sidebar-brand-text { color: #fff; font-weight: 700; font-size: 1.1rem; letter-spacing: -0.3px; }
        .sidebar-brand-sub { color: rgba(255,255,255,0.6); font-size: 0.72rem; }

        .sidebar-nav { padding: 0.75rem 0; flex: 1; }
        .sidebar-section { margin-bottom: 0.5rem; }
        .sidebar-section-title {
            padding: 0.5rem 1.25rem 0.35rem; font-size: 0.65rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.4);
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.65rem; padding: 0.6rem 1.25rem;
            color: rgba(255,255,255,0.75); font-size: 0.84rem; font-weight: 500;
            transition: all 0.15s; text-decoration: none; border-left: 3px solid transparent;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sidebar-link.active {
            background: rgba(255,255,255,0.12); color: #fff; border-left-color: #fff; font-weight: 600;
        }
        .sidebar-link .icon { font-size: 1.05rem; width: 22px; text-align: center; }
        .badge-count {
            margin-left: auto; background: rgba(239,68,68,0.9); color: #fff;
            font-size: 0.65rem; font-weight: 700; padding: 0.15rem 0.45rem;
            border-radius: 10px; min-width: 20px; text-align: center;
        }
        .badge-count-primary {
            margin-left: auto; background: rgba(255,255,255,0.2); color: #fff;
            font-size: 0.65rem; font-weight: 700; padding: 0.15rem 0.45rem;
            border-radius: 10px; min-width: 20px; text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-user-info { display: flex; align-items: center; gap: 0.65rem; }
        .sidebar-user-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: rgba(255,255,255,0.2); display: flex; align-items: center;
            justify-content: center; font-weight: 700; font-size: 0.8rem; color: #fff;
        }
        .sidebar-user-name { color: #fff; font-weight: 600; font-size: 0.82rem; }
        .sidebar-user-status { font-size: 0.7rem; }

        /* Topbar */
        .topbar-left h1 { font-size: 1.15rem; font-weight: 700; color: var(--gray-900); }
        .topbar-left p { font-size: 0.78rem; color: var(--gray-400); margin-top: 0.1rem; }
        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar-right span { font-size: 0.82rem; color: var(--gray-600); }
        .btn-logout {
            padding: 0.4rem 1rem; background: var(--danger); color: #fff;
            border: none; border-radius: var(--radius-sm); font-size: 0.8rem;
            cursor: pointer; font-weight: 500; transition: background 0.2s;
        }
        .btn-logout:hover { background: #dc2626; }

        /* Cards */
        .card {
            background: #fff; border-radius: var(--radius); box-shadow: var(--shadow);
            margin-bottom: 1.25rem; overflow: hidden;
        }
        .card-header {
            padding: 1rem 1.25rem; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-header h3 { font-size: 0.92rem; font-weight: 700; color: var(--gray-800); margin: 0; }
        .card-body { padding: 1.25rem; }
        .card-body-flush { padding: 0; }

        /* Stats Row */
        .stats-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card {
            background: #fff; border-radius: var(--radius); padding: 1.25rem;
            box-shadow: var(--shadow); display: flex; align-items: center; gap: 1rem;
        }
        .stat-icon {
            width: 48px; height: 48px; border-radius: var(--radius); display: flex;
            align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0;
        }
        .stat-icon.blue { background: var(--info-light); }
        .stat-icon.green { background: var(--success-light); }
        .stat-icon.amber { background: var(--warning-light); }
        .stat-icon.purple { background: var(--purple-light); }
        .stat-icon.red { background: var(--danger-light); }
        .stat-info { flex: 1; }
        .stat-value { font-size: 1.5rem; font-weight: 800; color: var(--gray-900); line-height: 1.2; }
        .stat-label { font-size: 0.78rem; color: var(--gray-500); margin-top: 0.15rem; }
        .stat-change { font-size: 0.7rem; margin-top: 0.2rem; }
        .stat-change.up { color: var(--success); }
        .stat-change.down { color: var(--danger); }
        .stat-change.neutral { color: var(--gray-400); }

        /* Tables */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 0.7rem 1rem; background: var(--gray-50); font-size: 0.7rem;
            font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;
            color: var(--gray-500); text-align: left; border-bottom: 1px solid var(--gray-200);
        }
        tbody td { padding: 0.75rem 1rem; border-bottom: 1px solid var(--gray-100); font-size: 0.85rem; vertical-align: middle; }
        tbody tr:hover { background: var(--gray-50); }
        tbody tr:last-child td { border-bottom: none; }

        /* Badges */
        .badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.72rem;
            font-weight: 600; white-space: nowrap;
        }
        .badge-success { background: var(--success-light); color: var(--success); }
        .badge-warning { background: var(--warning-light); color: #b45309; }
        .badge-danger { background: var(--danger-light); color: var(--danger); }
        .badge-info { background: var(--info-light); color: var(--info); }
        .badge-primary { background: var(--primary-light); color: var(--primary); }
        .badge-secondary { background: var(--gray-100); color: var(--gray-600); }
        .badge-purple { background: var(--purple-light); color: var(--purple); }
        .badge-dot::before {
            content: ''; width: 6px; height: 6px; border-radius: 50%;
            background: currentColor; flex-shrink: 0;
        }

        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem;
            padding: 0.55rem 1.15rem; font-size: 0.82rem; font-weight: 600;
            border-radius: var(--radius-sm); border: none; cursor: pointer;
            transition: all 0.15s; text-decoration: none; white-space: nowrap;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); color: #fff; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #059669; color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #dc2626; color: #fff; }
        .btn-outline {
            background: #fff; color: var(--gray-700); border: 1px solid var(--gray-300);
        }
        .btn-outline:hover { background: var(--gray-50); color: var(--gray-700); }
        .btn-ghost { background: transparent; color: var(--primary); font-weight: 500; padding: 0.4rem 0.5rem; }
        .btn-ghost:hover { background: var(--primary-light); }
        .btn-sm { padding: 0.35rem 0.75rem; font-size: 0.78rem; }
        .btn-xs { padding: 0.25rem 0.55rem; font-size: 0.72rem; }

        /* Forms */
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; font-size: 0.8rem; font-weight: 600; color: var(--gray-700); margin-bottom: 0.35rem; }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--gray-300);
            border-radius: var(--radius-sm); font-size: 0.85rem; color: var(--gray-800);
            background: #fff; transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }

        /* Alerts */
        .alert { padding: 0.75rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.84rem; }
        .alert-success { background: var(--success-light); color: #065f46; border-left: 3px solid var(--success); }
        .alert-danger { background: var(--danger-light); color: #991b1b; border-left: 3px solid var(--danger); }
        .alert-warning { background: var(--warning-light); color: #92400e; border-left: 3px solid var(--warning); }
        .alert-info { background: var(--info-light); color: #1e40af; border-left: 3px solid var(--info); }

        /* Empty State */
        .empty-state { text-align: center; padding: 3rem 1.5rem; }
        .empty-state-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .empty-state h4 { font-size: 0.95rem; color: var(--gray-800); margin-bottom: 0.35rem; }
        .empty-state p { font-size: 0.82rem; color: var(--gray-400); }

        /* Progress Bar */
        .progress-bar { height: 8px; background: var(--gray-200); border-radius: 4px; overflow: hidden; }
        .progress-bar-fill { height: 100%; border-radius: 4px; transition: width 0.5s; }

        /* Timeline */
        .timeline { position: relative; padding-left: 1.5rem; }
        .timeline::before {
            content: ''; position: absolute; left: 5px; top: 8px; bottom: 8px;
            width: 2px; background: var(--gray-200);
        }
        .timeline-item { position: relative; padding-bottom: 1.25rem; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-dot {
            position: absolute; left: -1.5rem; top: 6px; width: 12px; height: 12px;
            border-radius: 50%; background: var(--primary); border: 2px solid #fff;
            box-shadow: var(--shadow-sm);
        }
        .timeline-content { padding-left: 0.25rem; }
        .timeline-title { font-size: 0.82rem; font-weight: 600; color: var(--gray-800); }
        .timeline-meta { font-size: 0.72rem; color: var(--gray-400); margin-top: 0.1rem; }

        /* Pill Tabs */
        .pill-tabs { display: flex; gap: 0.35rem; padding: 0.5rem 0; flex-wrap: wrap; }
        .pill-tab {
            padding: 0.4rem 0.85rem; border-radius: 20px; font-size: 0.78rem;
            font-weight: 500; color: var(--gray-600); background: var(--gray-100);
            border: none; cursor: pointer; transition: all 0.15s; text-decoration: none;
        }
        .pill-tab:hover { background: var(--gray-200); color: var(--gray-700); }
        .pill-tab.active { background: var(--primary); color: #fff; }

        /* Grid helpers */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }

        /* Step Indicator */
        .steps { display: flex; align-items: center; gap: 0; margin-bottom: 1.5rem; }
        .step {
            flex: 1; text-align: center; position: relative; padding-top: 2rem;
        }
        .step::before {
            content: ''; position: absolute; top: 10px; left: 0; right: 0;
            height: 3px; background: var(--gray-200);
        }
        .step:first-child::before { left: 50%; }
        .step:last-child::before { right: 50%; }
        .step-dot {
            position: absolute; top: 2px; left: 50%; transform: translateX(-50%);
            width: 20px; height: 20px; border-radius: 50%; background: var(--gray-300);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.65rem; color: #fff; font-weight: 700; z-index: 1;
        }
        .step.completed .step-dot { background: var(--success); }
        .step.completed::before { background: var(--success); }
        .step.active .step-dot { background: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,0.3); }
        .step.active::before { background: linear-gradient(to right, var(--success), var(--primary)); }
        .step-label { font-size: 0.7rem; color: var(--gray-500); margin-top: 0.25rem; }
        .step.completed .step-label { color: var(--success); }
        .step.active .step-label { color: var(--primary); font-weight: 600; }

        .hidden { display: none; }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .grid-2, .grid-2-1, .grid-3 { grid-template-columns: 1fr; }
            .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
            .content { padding: 1.25rem 1rem; }
        }
    </style>
</head>
<body>
    <div class="layout">
        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">🎓</div>
                <div>
                    <div class="sidebar-brand-text">EduSetu</div>
                    <div class="sidebar-brand-sub">Student Portal</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Overview</div>
                    <a href="{{ route('student.dashboard') }}" class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <span class="icon">📊</span> Dashboard
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">My Account</div>
                    <a href="{{ route('student.profile') }}" class="sidebar-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                        <span class="icon">👤</span> Profile
                    </a>
                    <a href="{{ route('student.documents') }}" class="sidebar-link {{ request()->routeIs('student.documents') ? 'active' : '' }}">
                        <span class="icon">📄</span> Documents
                        @php $docCount = Auth::user()->student ? Auth::user()->student->documents()->count() : 0; @endphp
                        @if($docCount > 0)
                            <span class="badge-count-primary">{{ $docCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Admissions</div>
                    <a href="{{ route('student.applications') }}" class="sidebar-link {{ request()->routeIs('student.applications') || request()->routeIs('student.application.view') ? 'active' : '' }}">
                        <span class="icon">📋</span> My Applications
                        @php $appCount = Auth::user()->student ? Auth::user()->student->applications()->count() : 0; @endphp
                        @if($appCount > 0)
                            <span class="badge-count-primary">{{ $appCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('student.consultancies') }}" class="sidebar-link {{ request()->routeIs('student.consultancies') ? 'active' : '' }}">
                        <span class="icon">🏢</span> Consultancies
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user-info">
                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 2)) }}
                    </div>
                    <div>
                        <div class="sidebar-user-name">{{ Auth::user()->name }}</div>
                        <div class="sidebar-user-status" style="color:{{ Auth::user()->student && Auth::user()->student->isProfileComplete() ? 'rgba(16,185,129,0.9)' : 'rgba(245,158,11,0.9)' }};">
                            {{ Auth::user()->student && Auth::user()->student->isProfileComplete() ? '✓ Profile Complete' : '● Profile Incomplete' }}
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main --}}
        <div class="main">
            <header class="topbar">
                <div class="topbar-left">
                    <h1>@yield('title', 'Dashboard')</h1>
                    <p>@yield('subtitle', '')</p>
                </div>
                <div class="topbar-right">
                    <span>{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                </div>
            </header>

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
