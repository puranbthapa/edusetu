<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — EduSetu Admin</title>
    <style>
        /* ===== Reset & Base ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f1f5f9; color: #1e293b; line-height: 1.5; }
        a { text-decoration: none; }
        ul { list-style: none; }

        /* ===== CSS Variables ===== */
        :root {
            --sidebar-width: 260px;
            --sidebar-bg: linear-gradient(180deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            --primary: #6366f1;
            --primary-light: #eef2ff;
            --primary-dark: #4f46e5;
            --success: #10b981;
            --success-light: #d1fae5;
            --warning: #f59e0b;
            --warning-light: #fef3c7;
            --danger: #ef4444;
            --danger-light: #fee2e2;
            --info: #3b82f6;
            --info-light: #dbeafe;
            --purple: #8b5cf6;
            --purple-light: #ede9fe;
            --teal: #14b8a6;
            --teal-light: #ccfbf1;
            --pink: #ec4899;
            --pink-light: #fce7f3;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.07), 0 2px 4px -2px rgba(0,0,0,0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -4px rgba(0,0,0,0.04);
        }

        /* ===== Layout ===== */
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: var(--sidebar-width); background: var(--sidebar-bg);
            display: flex; flex-direction: column; position: fixed;
            top: 0; left: 0; bottom: 0; z-index: 50; overflow-y: auto;
        }
        .main { margin-left: var(--sidebar-width); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar {
            background: #fff; padding: 1rem 2rem; display: flex; justify-content: space-between;
            align-items: center; border-bottom: 1px solid var(--gray-200); position: sticky; top: 0; z-index: 40;
        }
        .topbar-left h1 { font-size: 1.15rem; font-weight: 700; color: var(--gray-800); }
        .topbar-left p { font-size: 0.78rem; color: var(--gray-400); margin-top: 0.1rem; }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; font-size: 0.82rem; color: var(--gray-500); }
        .btn-logout { background: none; border: 1px solid var(--gray-200); padding: 0.35rem 0.85rem; border-radius: var(--radius-sm); font-size: 0.78rem; color: var(--gray-500); cursor: pointer; transition: all 0.15s; }
        .btn-logout:hover { border-color: var(--danger); color: var(--danger); }
        .content { padding: 1.5rem 2rem; flex: 1; }

        /* ===== Sidebar ===== */
        .sidebar-brand {
            padding: 1.25rem 1.25rem; display: flex; align-items: center; gap: 0.75rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand-icon {
            width: 38px; height: 38px; background: rgba(99,102,241,0.2);
            border-radius: var(--radius-sm); display: flex; align-items: center;
            justify-content: center; font-size: 1.2rem;
        }
        .sidebar-brand-text { color: #fff; font-weight: 700; font-size: 1.1rem; letter-spacing: -0.3px; }
        .sidebar-brand-sub { color: rgba(255,255,255,0.5); font-size: 0.72rem; }

        .sidebar-nav { padding: 0.75rem 0; flex: 1; }
        .sidebar-section { margin-bottom: 0.5rem; }
        .sidebar-section-title {
            padding: 0.5rem 1.25rem 0.25rem; font-size: 0.65rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.08em; color: rgba(255,255,255,0.35);
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.6rem; padding: 0.55rem 1.25rem;
            font-size: 0.82rem; color: rgba(255,255,255,0.6); transition: all 0.15s;
            border-left: 3px solid transparent;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.06); color: #fff; }
        .sidebar-link.active {
            background: rgba(99,102,241,0.15); color: #fff;
            border-left-color: var(--primary);
        }
        .sidebar-link .icon { font-size: 1.05rem; width: 22px; text-align: center; }

        .badge-count {
            margin-left: auto; background: var(--danger); color: #fff;
            font-size: 0.65rem; font-weight: 700; padding: 0.1rem 0.45rem;
            border-radius: 10px; min-width: 20px; text-align: center;
        }
        .badge-count-muted {
            margin-left: auto; background: rgba(255,255,255,0.12); color: rgba(255,255,255,0.5);
            font-size: 0.65rem; font-weight: 600; padding: 0.1rem 0.45rem;
            border-radius: 10px; min-width: 20px; text-align: center;
        }

        .sidebar-footer {
            padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-user-info { display: flex; align-items: center; gap: 0.65rem; }
        .sidebar-user-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: rgba(99,102,241,0.3); color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.75rem;
        }
        .sidebar-user-name { color: #fff; font-size: 0.82rem; font-weight: 600; }
        .sidebar-user-role { font-size: 0.7rem; color: rgba(255,255,255,0.45); }

        /* ===== Cards ===== */
        .card {
            background: #fff; border-radius: var(--radius-lg); box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200); margin-bottom: 1.5rem; overflow: hidden;
        }
        .card-header {
            padding: 1rem 1.25rem; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 0.88rem; font-weight: 700; color: var(--gray-800); }
        .card-body { padding: 1.25rem; }

        /* ===== Stat Cards ===== */
        .stats-row {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; margin-bottom: 1.5rem;
        }
        .stat-card {
            background: #fff; border-radius: var(--radius-lg); padding: 1.15rem;
            border: 1px solid var(--gray-200); display: flex; align-items: center;
            gap: 0.85rem; box-shadow: var(--shadow-sm); transition: box-shadow 0.15s;
        }
        .stat-card:hover { box-shadow: var(--shadow-md); }
        .stat-icon {
            width: 44px; height: 44px; border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; flex-shrink: 0;
        }
        .stat-value { font-size: 1.4rem; font-weight: 800; color: var(--gray-800); line-height: 1.2; }
        .stat-label { font-size: 0.72rem; color: var(--gray-400); font-weight: 500; }

        /* ===== Badges ===== */
        .badge {
            display: inline-flex; align-items: center; padding: 0.2rem 0.55rem;
            border-radius: 12px; font-size: 0.7rem; font-weight: 600; gap: 0.3rem;
        }
        .badge-success { background: var(--success-light); color: #065f46; }
        .badge-warning { background: var(--warning-light); color: #92400e; }
        .badge-danger { background: var(--danger-light); color: #991b1b; }
        .badge-info { background: var(--info-light); color: #1e40af; }
        .badge-primary { background: var(--primary-light); color: var(--primary-dark); }
        .badge-secondary { background: var(--gray-100); color: var(--gray-600); }
        .badge-purple { background: var(--purple-light); color: #5b21b6; }
        .badge-teal { background: var(--teal-light); color: #0f766e; }
        .badge-pink { background: var(--pink-light); color: #9d174d; }

        .badge-dot::before {
            content: ''; width: 6px; height: 6px; border-radius: 50%;
            background: currentColor; display: inline-block;
        }

        /* ===== Buttons ===== */
        .btn {
            display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.5rem 1rem;
            border-radius: var(--radius-sm); font-size: 0.82rem; font-weight: 600;
            border: none; cursor: pointer; transition: all 0.15s; text-decoration: none;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #059669; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #dc2626; }
        .btn-warning { background: var(--warning); color: #fff; }
        .btn-info { background: var(--info); color: #fff; }
        .btn-outline { background: #fff; color: var(--gray-600); border: 1px solid var(--gray-200); }
        .btn-outline:hover { border-color: var(--gray-400); color: var(--gray-800); }
        .btn-outline-primary { background: #fff; color: var(--primary); border: 1px solid var(--primary); }
        .btn-outline-primary:hover { background: var(--primary-light); }
        .btn-outline-danger { background: #fff; color: var(--danger); border: 1px solid var(--danger); }
        .btn-outline-danger:hover { background: var(--danger-light); }
        .btn-ghost { background: none; border: none; color: var(--gray-500); padding: 0.35rem 0.55rem; }
        .btn-ghost:hover { color: var(--primary); background: var(--primary-light); }
        .btn-sm { padding: 0.3rem 0.65rem; font-size: 0.75rem; }
        .btn-xs { padding: 0.2rem 0.45rem; font-size: 0.68rem; }

        /* ===== Tables ===== */
        .table { width: 100%; border-collapse: collapse; }
        .table th {
            text-align: left; padding: 0.65rem 1rem; font-size: 0.7rem;
            font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em;
            color: var(--gray-400); background: var(--gray-50); border-bottom: 1px solid var(--gray-200);
        }
        .table td {
            padding: 0.75rem 1rem; font-size: 0.82rem; color: var(--gray-700);
            border-bottom: 1px solid var(--gray-100);
        }
        .table tr:hover td { background: var(--gray-50); }
        .table tr:last-child td { border-bottom: none; }

        /* ===== Forms ===== */
        .form-label { display: block; font-size: 0.78rem; font-weight: 600; color: var(--gray-600); margin-bottom: 0.3rem; }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 0.55rem 0.85rem; border: 1px solid var(--gray-200);
            border-radius: var(--radius-sm); font-size: 0.82rem; color: var(--gray-800);
            background: #fff; transition: border-color 0.15s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        }
        .form-textarea { resize: vertical; min-height: 80px; }
        .form-group { margin-bottom: 1rem; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .form-grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; }

        /* ===== Alerts ===== */
        .alert { padding: 0.75rem 1rem; border-radius: var(--radius-sm); font-size: 0.82rem; margin-bottom: 1rem; }
        .alert-success { background: var(--success-light); color: #065f46; border: 1px solid #a7f3d0; }
        .alert-danger { background: var(--danger-light); color: #991b1b; border: 1px solid #fecaca; }
        .alert-warning { background: var(--warning-light); color: #92400e; border: 1px solid #fde68a; }
        .alert-info { background: var(--info-light); color: #1e40af; border: 1px solid #93c5fd; }

        /* ===== Pill Tabs ===== */
        .pill-tabs { display: flex; gap: 0.35rem; padding: 0.5rem 0; flex-wrap: wrap; }
        .pill-tab {
            padding: 0.4rem 0.85rem; border-radius: 20px; font-size: 0.78rem;
            font-weight: 500; color: var(--gray-600); background: var(--gray-100);
            border: none; cursor: pointer; transition: all 0.15s; text-decoration: none;
        }
        .pill-tab:hover { background: var(--gray-200); color: var(--gray-700); }
        .pill-tab.active { background: var(--primary); color: #fff; }

        /* ===== Grids ===== */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
        .grid-1-2 { display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; }
        .grid-3-2 { display: grid; grid-template-columns: 3fr 2fr; gap: 1.5rem; }

        /* ===== Info Grid ===== */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
        .info-item {
            padding: 0.65rem 0.85rem; display: flex; flex-direction: column; gap: 0.15rem;
            border-bottom: 1px solid var(--gray-50);
        }
        .info-label { font-size: 0.68rem; font-weight: 600; color: var(--gray-400); text-transform: uppercase; letter-spacing: 0.04em; }
        .info-value { font-size: 0.85rem; color: var(--gray-800); font-weight: 500; }

        /* ===== Timeline ===== */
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
        .timeline-dot.green { background: var(--success); }
        .timeline-dot.amber { background: var(--warning); }
        .timeline-dot.red { background: var(--danger); }
        .timeline-dot.blue { background: var(--info); }
        .timeline-content { padding-left: 0.25rem; }
        .timeline-title { font-size: 0.82rem; font-weight: 600; color: var(--gray-800); }
        .timeline-meta { font-size: 0.72rem; color: var(--gray-400); margin-top: 0.1rem; }

        /* ===== Empty State ===== */
        .empty-state { text-align: center; padding: 3rem 1.5rem; }
        .empty-state-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .empty-state h4 { font-size: 0.95rem; color: var(--gray-800); margin-bottom: 0.35rem; }
        .empty-state p { font-size: 0.82rem; color: var(--gray-400); }

        /* ===== Progress Bar ===== */
        .progress-bar { height: 8px; background: var(--gray-200); border-radius: 4px; overflow: hidden; }
        .progress-bar-fill { height: 100%; border-radius: 4px; transition: width 0.5s; }

        /* ===== Entity Card (for list items) ===== */
        .entity-row {
            padding: 1rem 1.25rem; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: flex-start; gap: 1rem; transition: background 0.15s;
        }
        .entity-row:hover { background: var(--gray-50); }
        .entity-row:last-child { border-bottom: none; }
        .entity-avatar {
            width: 44px; height: 44px; border-radius: var(--radius-md);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.95rem; flex-shrink: 0; color: #fff;
        }

        /* ===== Misc ===== */
        .text-muted { color: var(--gray-400); }
        .text-sm { font-size: 0.82rem; }
        .text-xs { font-size: 0.72rem; }
        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }
        .mt-0 { margin-top: 0; }
        .mt-1 { margin-top: 0.5rem; }
        .mt-2 { margin-top: 1rem; }
        .mb-0 { margin-bottom: 0; }
        .mb-1 { margin-bottom: 0.5rem; }
        .mb-2 { margin-bottom: 1rem; }
        .hidden { display: none; }
        .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .divider { border: none; border-top: 1px solid var(--gray-100); margin: 1rem 0; }

        /* ===== Modal ===== */
        .modal-overlay {
            position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 100;
            display: none; align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: #fff; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg);
            width: 90%; max-width: 480px; padding: 1.5rem;
        }
        .modal-title { font-size: 1rem; font-weight: 700; margin-bottom: 1rem; color: var(--gray-800); }

        /* ===== Pagination ===== */
        .pagination-wrap { margin-top: 1rem; display: flex; justify-content: center; }
        .pagination-wrap nav { font-size: 0.82rem; }

        /* ===== Responsive ===== */
        @media (max-width: 1200px) {
            .stats-row { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .grid-2, .grid-2-1, .grid-1-2, .grid-3, .grid-3-2 { grid-template-columns: 1fr; }
            .form-grid-2, .form-grid-3, .form-grid-4 { grid-template-columns: 1fr; }
            .content { padding: 1.25rem 1rem; }
            .info-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .stats-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="layout">
        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">🛡️</div>
                <div>
                    <div class="sidebar-brand-text">EduSetu</div>
                    <div class="sidebar-brand-sub">Admin Panel</div>
                </div>
            </div>

            @php
                $pendingConsultancies = \App\Models\Consultancy::where('verification_status', 'pending')->count();
                $pendingColleges = \App\Models\College::where('verification_status', 'pending')->count();
                $totalPending = $pendingConsultancies + $pendingColleges;
                $totalApplications = \App\Models\Application::count();
                $totalUsers = \App\Models\User::count();
            @endphp

            <nav class="sidebar-nav">
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Overview</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="icon">📊</span> Dashboard
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Verification</div>
                    <a href="{{ route('admin.verification-queue') }}" class="sidebar-link {{ request()->routeIs('admin.verification-queue') ? 'active' : '' }}">
                        <span class="icon">✅</span> Verification Queue
                        @if($totalPending > 0)
                            <span class="badge-count">{{ $totalPending }}</span>
                        @endif
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Institution Management</div>
                    <a href="{{ route('admin.consultancies') }}" class="sidebar-link {{ request()->routeIs('admin.consultancies') || request()->routeIs('admin.consultancy.detail') ? 'active' : '' }}">
                        <span class="icon">🏢</span> Consultancies
                    </a>
                    <a href="{{ route('admin.colleges') }}" class="sidebar-link {{ request()->routeIs('admin.colleges') || request()->routeIs('admin.college.detail') ? 'active' : '' }}">
                        <span class="icon">🏛️</span> Colleges
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Platform</div>
                    <a href="{{ route('admin.applications') }}" class="sidebar-link {{ request()->routeIs('admin.applications') || request()->routeIs('admin.application.view') ? 'active' : '' }}">
                        <span class="icon">📋</span> All Applications
                        @if($totalApplications > 0)
                            <span class="badge-count-muted">{{ $totalApplications }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') ? 'active' : '' }}">
                        <span class="icon">👥</span> Users
                        <span class="badge-count-muted">{{ $totalUsers }}</span>
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Monitoring</div>
                    <a href="{{ route('admin.audit-logs') }}" class="sidebar-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}">
                        <span class="icon">📜</span> Audit Logs
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user-info">
                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <div>
                        <div class="sidebar-user-name">{{ Str::limit(Auth::user()->name, 18) }}</div>
                        <div class="sidebar-user-role">System Administrator</div>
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
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin:0;padding-left:1.2rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    @yield('scripts')
</body>
</html>
