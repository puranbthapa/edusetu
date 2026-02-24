<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - EduSetu Consultancy</title>
    <style>
        /* ===================================================
           EduSetu Consultancy — Professional Design System
           Emerald / Green Theme for Business Operations
           =================================================== */
        :root {
            --primary: #059669;
            --primary-dark: #047857;
            --primary-light: #ecfdf5;
            --accent: #10b981;
            --accent-light: #d1fae5;
            --success: #22c55e;
            --success-light: #f0fdf4;
            --warning: #f59e0b;
            --warning-light: #fffbeb;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --info: #3b82f6;
            --info-light: #eff6ff;
            --purple: #8b5cf6;
            --purple-light: #f5f3ff;
            --teal: #14b8a6;
            --teal-light: #f0fdfa;
            --amber: #d97706;

            --gray-50: #f9fafb; --gray-100: #f3f4f6; --gray-200: #e5e7eb;
            --gray-300: #d1d5db; --gray-400: #9ca3af; --gray-500: #6b7280;
            --gray-600: #4b5563; --gray-700: #374151; --gray-800: #1f2937;
            --gray-900: #111827;

            --sidebar-width: 260px;
            --sidebar-bg: linear-gradient(180deg, #064e3b 0%, #047857 50%, #059669 100%);
            --topbar-height: 64px;
            --radius: 10px;
            --radius-sm: 6px;
            --radius-lg: 14px;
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

        /* ===== Layout ===== */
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
        .content { padding: 1.75rem 2rem; flex: 1; max-width: 1360px; width: 100%; }

        /* ===== Sidebar ===== */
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
        .badge-count-muted {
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
        .sidebar-user-role { font-size: 0.7rem; color: rgba(255,255,255,0.55); }

        /* ===== Topbar ===== */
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

        /* ===== Cards ===== */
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

        /* ===== KPI / Stats ===== */
        .stats-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 1rem; margin-bottom: 1.5rem; }
        .stat-card {
            background: #fff; border-radius: var(--radius); padding: 1.15rem 1rem;
            box-shadow: var(--shadow); display: flex; align-items: flex-start; gap: 0.85rem;
            position: relative; overflow: hidden; border-left: 3px solid transparent;
        }
        .stat-card.emerald { border-left-color: var(--primary); }
        .stat-card.amber { border-left-color: var(--warning); }
        .stat-card.blue { border-left-color: var(--info); }
        .stat-card.purple { border-left-color: var(--purple); }
        .stat-card.teal { border-left-color: var(--teal); }
        .stat-card.red { border-left-color: var(--danger); }
        .stat-icon {
            width: 44px; height: 44px; border-radius: var(--radius-sm); display: flex;
            align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;
        }
        .stat-icon.emerald { background: var(--primary-light); }
        .stat-icon.amber { background: var(--warning-light); }
        .stat-icon.blue { background: var(--info-light); }
        .stat-icon.purple { background: var(--purple-light); }
        .stat-icon.teal { background: var(--teal-light); }
        .stat-icon.red { background: var(--danger-light); }
        .stat-info { flex: 1; min-width: 0; }
        .stat-value { font-size: 1.45rem; font-weight: 800; color: var(--gray-900); line-height: 1.2; }
        .stat-label { font-size: 0.75rem; color: var(--gray-500); margin-top: 0.15rem; }
        .stat-sub { font-size: 0.68rem; color: var(--gray-400); margin-top: 0.2rem; }

        /* ===== Tables ===== */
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

        /* ===== Badges ===== */
        .badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.72rem;
            font-weight: 600; white-space: nowrap;
        }
        .badge-success { background: var(--success-light); color: #15803d; }
        .badge-warning { background: var(--warning-light); color: #b45309; }
        .badge-danger { background: var(--danger-light); color: var(--danger); }
        .badge-info { background: var(--info-light); color: var(--info); }
        .badge-primary { background: var(--primary-light); color: var(--primary); }
        .badge-secondary { background: var(--gray-100); color: var(--gray-600); }
        .badge-purple { background: var(--purple-light); color: var(--purple); }
        .badge-teal { background: var(--teal-light); color: var(--teal); }
        .badge-dot::before {
            content: ''; width: 6px; height: 6px; border-radius: 50%;
            background: currentColor; flex-shrink: 0;
        }

        /* ===== Buttons ===== */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.35rem;
            padding: 0.55rem 1.15rem; font-size: 0.82rem; font-weight: 600;
            border-radius: var(--radius-sm); border: none; cursor: pointer;
            transition: all 0.15s; text-decoration: none; white-space: nowrap;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-dark); color: #fff; }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #16a34a; color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #dc2626; color: #fff; }
        .btn-warning { background: var(--warning); color: #fff; }
        .btn-warning:hover { background: var(--amber); color: #fff; }
        .btn-info { background: var(--info); color: #fff; }
        .btn-info:hover { background: #2563eb; color: #fff; }
        .btn-outline {
            background: #fff; color: var(--gray-700); border: 1px solid var(--gray-300);
        }
        .btn-outline:hover { background: var(--gray-50); color: var(--gray-700); }
        .btn-outline-primary {
            background: #fff; color: var(--primary); border: 1px solid var(--primary);
        }
        .btn-outline-primary:hover { background: var(--primary-light); }
        .btn-ghost { background: transparent; color: var(--primary); font-weight: 500; padding: 0.4rem 0.5rem; }
        .btn-ghost:hover { background: var(--primary-light); }
        .btn-sm { padding: 0.35rem 0.75rem; font-size: 0.78rem; }
        .btn-xs { padding: 0.25rem 0.55rem; font-size: 0.72rem; }
        .btn-lg { padding: 0.65rem 1.5rem; font-size: 0.9rem; }

        /* ===== Forms ===== */
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block; font-size: 0.8rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: 0.35rem;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 0.55rem 0.75rem; border: 1px solid var(--gray-300);
            border-radius: var(--radius-sm); font-size: 0.85rem; color: var(--gray-800);
            background: #fff; transition: border-color 0.15s, box-shadow 0.15s;
            font-family: inherit;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(5,150,105,0.12);
        }
        .form-textarea { resize: vertical; min-height: 80px; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        .form-hint { font-size: 0.72rem; color: var(--gray-400); margin-top: 0.2rem; }
        .form-error { font-size: 0.72rem; color: var(--danger); margin-top: 0.2rem; }

        /* ===== Alerts ===== */
        .alert { padding: 0.75rem 1rem; border-radius: var(--radius-sm); margin-bottom: 1rem; font-size: 0.84rem; }
        .alert-success { background: var(--success-light); color: #065f46; border-left: 3px solid var(--success); }
        .alert-danger { background: var(--danger-light); color: #991b1b; border-left: 3px solid var(--danger); }
        .alert-warning { background: var(--warning-light); color: #92400e; border-left: 3px solid var(--warning); }
        .alert-info { background: var(--info-light); color: #1e40af; border-left: 3px solid var(--info); }

        /* ===== Empty State ===== */
        .empty-state { text-align: center; padding: 3rem 1.5rem; }
        .empty-state-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .empty-state h4 { font-size: 0.95rem; color: var(--gray-800); margin-bottom: 0.35rem; }
        .empty-state p { font-size: 0.82rem; color: var(--gray-400); }

        /* ===== Progress Bar ===== */
        .progress-bar { height: 8px; background: var(--gray-200); border-radius: 4px; overflow: hidden; }
        .progress-bar-fill { height: 100%; border-radius: 4px; transition: width 0.5s; }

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
        .timeline-body { font-size: 0.78rem; color: var(--gray-500); margin-top: 0.2rem; }

        /* ===== Pill Tabs ===== */
        .pill-tabs { display: flex; gap: 0.35rem; padding: 0.5rem 0; flex-wrap: wrap; }
        .pill-tab {
            padding: 0.4rem 0.85rem; border-radius: 20px; font-size: 0.78rem;
            font-weight: 500; color: var(--gray-600); background: var(--gray-100);
            border: none; cursor: pointer; transition: all 0.15s; text-decoration: none;
        }
        .pill-tab:hover { background: var(--gray-200); color: var(--gray-700); }
        .pill-tab.active { background: var(--primary); color: #fff; }

        /* ===== Grid ===== */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
        .grid-1-2 { display: grid; grid-template-columns: 1fr 2fr; gap: 1.5rem; }
        .grid-3-2 { display: grid; grid-template-columns: 3fr 2fr; gap: 1.5rem; }

        /* ===== Info Grid (key-value pairs) ===== */
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; }
        .info-item { padding: 0.65rem 0.85rem; background: var(--gray-50); border-radius: var(--radius-sm); border: 1px solid var(--gray-100); }
        .info-label { font-size: 0.7rem; color: var(--gray-400); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { font-size: 0.88rem; font-weight: 600; color: var(--gray-900); margin-top: 0.15rem; }
        .info-value.muted { color: var(--gray-300); font-style: italic; font-weight: 400; }

        /* ===== Checklist ===== */
        .checklist-item {
            display: flex; align-items: center; gap: 0.5rem; padding: 0.4rem 0;
            border-bottom: 1px solid var(--gray-50);
        }
        .checklist-item:last-child { border-bottom: none; }
        .check-pass { color: var(--success); font-size: 0.95rem; }
        .check-fail { color: var(--danger); font-size: 0.95rem; }
        .check-label { font-size: 0.82rem; }
        .check-label.pass { color: var(--gray-800); font-weight: 500; }
        .check-label.fail { color: var(--gray-400); }

        /* ===== Status Pipeline ===== */
        .pipeline { display: flex; gap: 0; margin-bottom: 1.5rem; }
        .pipeline-stage {
            flex: 1; text-align: center; padding: 0.75rem 0.5rem;
            background: var(--gray-100); position: relative;
            font-size: 0.72rem; font-weight: 600; color: var(--gray-500);
        }
        .pipeline-stage:first-child { border-radius: var(--radius-sm) 0 0 var(--radius-sm); }
        .pipeline-stage:last-child { border-radius: 0 var(--radius-sm) var(--radius-sm) 0; }
        .pipeline-stage.filled { background: var(--primary-light); color: var(--primary); }
        .pipeline-stage.active { background: var(--primary); color: #fff; }
        .pipeline-count { font-size: 1.1rem; font-weight: 800; display: block; }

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

        /* ===== Responsive ===== */
        @media (max-width: 1200px) {
            .stats-row { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .grid-2, .grid-2-1, .grid-1-2, .grid-3, .grid-3-2 { grid-template-columns: 1fr; }
            .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
            .content { padding: 1.25rem 1rem; }
            .pipeline { flex-wrap: wrap; }
            .pipeline-stage { min-width: 80px; }
        }
        @media (max-width: 640px) {
            .stats-row { grid-template-columns: 1fr; }
            .info-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="layout">
        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">🏢</div>
                <div>
                    <div class="sidebar-brand-text">EduSetu</div>
                    <div class="sidebar-brand-sub">Consultancy Portal</div>
                </div>
            </div>

            @php
                $consultancy = Auth::user()->consultancy;
                $pendingCount = $consultancy ? $consultancy->studentLinks()->where('status', 'pending')->count() : 0;
                $studentCount = $consultancy ? $consultancy->studentLinks()->where('status', 'accepted')->count() : 0;
                $appCount = $consultancy ? $consultancy->applications()->count() : 0;
            @endphp

            <nav class="sidebar-nav">
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Overview</div>
                    <a href="{{ route('consultancy.dashboard') }}" class="sidebar-link {{ request()->routeIs('consultancy.dashboard') ? 'active' : '' }}">
                        <span class="icon">📊</span> Dashboard
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Student Management</div>
                    <a href="{{ route('consultancy.student-requests') }}" class="sidebar-link {{ request()->routeIs('consultancy.student-requests') ? 'active' : '' }}">
                        <span class="icon">📨</span> Student Requests
                        @if($pendingCount > 0)
                            <span class="badge-count">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('consultancy.students') }}" class="sidebar-link {{ request()->routeIs('consultancy.students') || request()->routeIs('consultancy.student.profile') ? 'active' : '' }}">
                        <span class="icon">👥</span> My Students
                        @if($studentCount > 0)
                            <span class="badge-count-muted">{{ $studentCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Applications</div>
                    <a href="{{ route('consultancy.applications') }}" class="sidebar-link {{ request()->routeIs('consultancy.applications') || request()->routeIs('consultancy.application.view') ? 'active' : '' }}">
                        <span class="icon">📋</span> All Applications
                        @if($appCount > 0)
                            <span class="badge-count-muted">{{ $appCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">College Directory</div>
                    <a href="{{ route('consultancy.colleges') }}" class="sidebar-link {{ request()->routeIs('consultancy.colleges') || request()->routeIs('consultancy.college.view') ? 'active' : '' }}">
                        <span class="icon">🏛️</span> Browse Colleges
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Earnings</div>
                    <a href="{{ route('consultancy.commissions') }}" class="sidebar-link {{ request()->routeIs('consultancy.commissions') ? 'active' : '' }}">
                        <span class="icon">💰</span> Commissions
                        @php $pendingEarnings = \App\Models\CommissionPayment::where('consultancy_id', $consultancy->id ?? 0)->whereIn('status', ['pending','approved'])->count(); @endphp
                        @if($pendingEarnings > 0)
                            <span class="badge-count" style="background:var(--success);">{{ $pendingEarnings }}</span>
                        @endif
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Settings</div>
                    <a href="{{ route('consultancy.profile') }}" class="sidebar-link {{ request()->routeIs('consultancy.profile') ? 'active' : '' }}">
                        <span class="icon">⚙️</span> Profile Settings
                    </a>
                </div>
            </nav>

            <div class="sidebar-footer">
                <div class="sidebar-user-info">
                    <div class="sidebar-user-avatar">
                        {{ strtoupper(substr($consultancy->company_name ?? 'C', 0, 2)) }}
                    </div>
                    <div>
                        <div class="sidebar-user-name">{{ Str::limit($consultancy->company_name ?? 'Consultancy', 18) }}</div>
                        <div class="sidebar-user-role">
                            @if($consultancy && $consultancy->isVerified())
                                <span style="color:rgba(16,185,129,0.9);">✓ Verified</span>
                            @else
                                <span style="color:rgba(245,158,11,0.9);">● Pending Verification</span>
                            @endif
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
