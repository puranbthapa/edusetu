<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - EduSetu Student</title>
    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                    colors: {
                        brand: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81' }
                    }
                }
            }
        }
    </script>
    <style>
        /* ============================================
           EduSetu Student — Professional Design System
           Tailwind + Bootstrap Icons + Inter Font
           All 47+ backward-compatible classes preserved
           ============================================ */
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #eef2ff;
            --accent: #818cf8;
            --accent-light: #c7d2fe;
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

            --sidebar-width: 270px;
            --topbar-height: 64px;
            --radius: 12px;
            --radius-sm: 8px;
            --radius-xs: 6px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.08), 0 2px 4px -1px rgba(0,0,0,0.04);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.08), 0 4px 6px -2px rgba(0,0,0,0.04);
            --transition: all 0.2s cubic-bezier(.4,0,.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: #f0f2f5;
            color: var(--gray-700);
            font-size: 0.875rem;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        a { color: var(--primary); text-decoration: none; transition: var(--transition); }
        a:hover { color: var(--primary-dark); }

        /* =========================
           LAYOUT
           ========================= */
        .layout { display: flex; min-height: 100vh; }

        /* --- Sidebar --- */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(175deg, #1e1b4b 0%, #312e81 30%, #4338ca 70%, #4f46e5 100%);
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 200;
            display: flex; flex-direction: column;
            overflow-y: auto; overflow-x: hidden;
            transition: transform 0.3s cubic-bezier(.4,0,.2,1);
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }

        .sidebar-brand {
            padding: 1.5rem 1.35rem;
            display: flex; align-items: center; gap: 0.85rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-brand-icon {
            width: 42px; height: 42px;
            background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
            border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; color: #fff;
        }
        .sidebar-brand-text { color: #fff; font-weight: 800; font-size: 1.15rem; letter-spacing: -0.5px; }
        .sidebar-brand-sub { color: rgba(255,255,255,0.5); font-size: 0.7rem; font-weight: 500; letter-spacing: 0.02em; }

        .sidebar-nav { padding: 0.85rem 0; flex: 1; }
        .sidebar-section { margin-bottom: 0.35rem; }
        .sidebar-section-title {
            padding: 0.65rem 1.35rem 0.35rem;
            font-size: 0.62rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.2px;
            color: rgba(255,255,255,0.35);
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.65rem 1.35rem; margin: 0.1rem 0.65rem;
            color: rgba(255,255,255,0.7); font-size: 0.835rem; font-weight: 500;
            transition: var(--transition); text-decoration: none;
            border-radius: var(--radius-sm); border-left: none;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.1); color: #fff;
        }
        .sidebar-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff; font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.1);
        }
        .sidebar-link .icon { font-size: 1.1rem; width: 24px; text-align: center; flex-shrink: 0; }
        .sidebar-link i.bi { font-size: 1.05rem; width: 24px; text-align: center; flex-shrink: 0; }

        .badge-count {
            margin-left: auto; background: rgba(239,68,68,0.9); color: #fff;
            font-size: 0.6rem; font-weight: 700; padding: 0.15rem 0.5rem;
            border-radius: 10px; min-width: 22px; text-align: center;
        }
        .badge-count-primary {
            margin-left: auto; background: rgba(255,255,255,0.2); color: #fff;
            font-size: 0.6rem; font-weight: 700; padding: 0.15rem 0.5rem;
            border-radius: 10px; min-width: 22px; text-align: center;
        }

        .sidebar-footer {
            padding: 1.15rem 1.35rem;
            border-top: 1px solid rgba(255,255,255,0.08);
            background: rgba(0,0,0,0.1);
        }
        .sidebar-user-info { display: flex; align-items: center; gap: 0.75rem; }
        .sidebar-user-avatar {
            width: 38px; height: 38px; border-radius: var(--radius-sm);
            background: linear-gradient(135deg, rgba(255,255,255,0.25), rgba(255,255,255,0.1));
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.8rem; color: #fff;
            backdrop-filter: blur(4px);
        }
        .sidebar-user-name { color: #fff; font-weight: 600; font-size: 0.82rem; }
        .sidebar-user-status { font-size: 0.7rem; }

        /* --- Mobile sidebar overlay --- */
        .sidebar-overlay {
            display: none; position: fixed; inset: 0; z-index: 190;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(4px);
        }
        .sidebar-overlay.active { display: block; }

        /* --- Main content area --- */
        .main {
            margin-left: var(--sidebar-width); flex: 1;
            display: flex; flex-direction: column; min-height: 100vh;
        }

        /* --- Topbar --- */
        .topbar {
            height: var(--topbar-height);
            background: rgba(255,255,255,0.85); backdrop-filter: blur(12px) saturate(180%);
            border-bottom: 1px solid rgba(0,0,0,0.06);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; position: sticky; top: 0; z-index: 100;
        }
        .topbar-left h1 { font-size: 1.1rem; font-weight: 800; color: var(--gray-900); letter-spacing: -0.3px; }
        .topbar-left p { font-size: 0.76rem; color: var(--gray-400); margin-top: 0.1rem; font-weight: 500; }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }
        .topbar-right span { font-size: 0.82rem; color: var(--gray-600); font-weight: 500; }

        .topbar-user-pill {
            display: flex; align-items: center; gap: 0.6rem;
            padding: 0.4rem 0.85rem 0.4rem 0.5rem;
            background: var(--gray-50); border: 1px solid var(--gray-200);
            border-radius: 999px; font-size: 0.8rem; color: var(--gray-700); font-weight: 600;
        }
        .topbar-user-pill .avatar {
            width: 28px; height: 28px; border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            color: #fff; display: flex; align-items: center; justify-content: center;
            font-size: 0.65rem; font-weight: 700;
        }

        .btn-logout {
            padding: 0.4rem 1rem; background: var(--gray-100); color: var(--gray-600);
            border: 1px solid var(--gray-200); border-radius: var(--radius-sm);
            font-size: 0.78rem; font-weight: 600; cursor: pointer;
            transition: var(--transition); font-family: inherit;
        }
        .btn-logout:hover { background: var(--danger-light); color: var(--danger); border-color: #fecaca; }

        .mobile-menu-btn {
            display: none; background: none; border: none; cursor: pointer;
            width: 40px; height: 40px; border-radius: var(--radius-sm);
            align-items: center; justify-content: center;
            color: var(--gray-600); font-size: 1.3rem;
            transition: var(--transition);
        }
        .mobile-menu-btn:hover { background: var(--gray-100); }

        .content {
            padding: 1.75rem 2rem; flex: 1;
            max-width: 1320px; width: 100%;
        }

        /* =========================
           CARDS
           ========================= */
        .card {
            background: #fff; border-radius: var(--radius);
            box-shadow: var(--shadow); margin-bottom: 1.25rem;
            overflow: hidden; border: 1px solid rgba(0,0,0,0.04);
            transition: box-shadow 0.2s;
        }
        .card:hover { box-shadow: var(--shadow-md); }
        .card-header {
            padding: 1rem 1.35rem; border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-header h3 {
            font-size: 0.92rem; font-weight: 700; color: var(--gray-800); margin: 0;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .card-body { padding: 1.35rem; }
        .card-body-flush { padding: 0; }

        /* =========================
           STATS ROW
           ========================= */
        .stats-row {
            display: grid; grid-template-columns: repeat(4, 1fr);
            gap: 1rem; margin-bottom: 1.5rem;
        }
        .stat-card {
            background: #fff; border-radius: var(--radius); padding: 1.25rem 1.35rem;
            box-shadow: var(--shadow); display: flex; align-items: center; gap: 1rem;
            border: 1px solid rgba(0,0,0,0.04);
            transition: var(--transition);
        }
        .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }
        .stat-icon {
            width: 50px; height: 50px; border-radius: var(--radius-sm);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem; flex-shrink: 0;
        }
        .stat-icon.blue { background: var(--info-light); color: var(--info); }
        .stat-icon.green { background: var(--success-light); color: var(--success); }
        .stat-icon.amber { background: var(--warning-light); color: var(--warning); }
        .stat-icon.purple { background: var(--purple-light); color: var(--purple); }
        .stat-icon.red { background: var(--danger-light); color: var(--danger); }
        .stat-info { flex: 1; min-width: 0; }
        .stat-value { font-size: 1.6rem; font-weight: 800; color: var(--gray-900); line-height: 1.2; letter-spacing: -0.5px; }
        .stat-label { font-size: 0.76rem; color: var(--gray-500); margin-top: 0.15rem; font-weight: 500; }
        .stat-change { font-size: 0.68rem; margin-top: 0.2rem; font-weight: 500; }
        .stat-change.up { color: var(--success); }
        .stat-change.down { color: var(--danger); }
        .stat-change.neutral { color: var(--gray-400); }

        /* =========================
           TABLES
           ========================= */
        .table-wrapper { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 0.75rem 1.15rem; background: var(--gray-50);
            font-size: 0.68rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 0.6px;
            color: var(--gray-400); text-align: left;
            border-bottom: 1px solid var(--gray-200);
        }
        tbody td {
            padding: 0.85rem 1.15rem; border-bottom: 1px solid var(--gray-100);
            font-size: 0.84rem; vertical-align: middle;
        }
        tbody tr { transition: background 0.15s; }
        tbody tr:hover { background: var(--gray-50); }
        tbody tr:last-child td { border-bottom: none; }

        /* =========================
           BADGES
           ========================= */
        .badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.22rem 0.65rem; border-radius: 999px;
            font-size: 0.7rem; font-weight: 600; white-space: nowrap;
        }
        .badge-success { background: var(--success-light); color: #059669; }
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

        /* =========================
           BUTTONS
           ========================= */
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;
            padding: 0.55rem 1.15rem; font-size: 0.82rem; font-weight: 600;
            border-radius: var(--radius-xs); border: none; cursor: pointer;
            transition: var(--transition); text-decoration: none;
            white-space: nowrap; font-family: inherit;
        }
        .btn-primary { background: var(--primary); color: #fff; box-shadow: 0 1px 2px rgba(99,102,241,0.3); }
        .btn-primary:hover { background: var(--primary-dark); color: #fff; box-shadow: 0 4px 12px rgba(99,102,241,0.35); transform: translateY(-1px); }
        .btn-success { background: var(--success); color: #fff; }
        .btn-success:hover { background: #059669; color: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }
        .btn-danger:hover { background: #dc2626; color: #fff; }
        .btn-outline {
            background: #fff; color: var(--gray-700); border: 1px solid var(--gray-200);
        }
        .btn-outline:hover { background: var(--gray-50); border-color: var(--gray-300); color: var(--gray-800); }
        .btn-ghost { background: transparent; color: var(--primary); font-weight: 600; padding: 0.4rem 0.6rem; }
        .btn-ghost:hover { background: var(--primary-light); }
        .btn-sm { padding: 0.35rem 0.75rem; font-size: 0.76rem; }
        .btn-xs { padding: 0.25rem 0.55rem; font-size: 0.7rem; border-radius: var(--radius-xs); }

        /* =========================
           FORMS
           ========================= */
        .form-group { margin-bottom: 1rem; }
        .form-group label, .form-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: 0.4rem;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 0.6rem 0.85rem;
            border: 1px solid var(--gray-200); border-radius: var(--radius-xs);
            font-size: 0.84rem; color: var(--gray-800); background: #fff;
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
        }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }

        /* =========================
           ALERTS
           ========================= */
        .alert {
            padding: 0.85rem 1.15rem; border-radius: var(--radius-sm);
            margin-bottom: 1rem; font-size: 0.84rem; font-weight: 500;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .alert-success { background: var(--success-light); color: #065f46; border-left: 4px solid var(--success); }
        .alert-danger { background: var(--danger-light); color: #991b1b; border-left: 4px solid var(--danger); }
        .alert-warning { background: var(--warning-light); color: #92400e; border-left: 4px solid var(--warning); }
        .alert-info { background: var(--info-light); color: #1e40af; border-left: 4px solid var(--info); }

        /* =========================
           EMPTY STATE
           ========================= */
        .empty-state { text-align: center; padding: 3rem 1.5rem; }
        .empty-state-icon { font-size: 2.5rem; margin-bottom: 0.75rem; opacity: 0.7; }
        .empty-state h4 { font-size: 0.95rem; font-weight: 700; color: var(--gray-700); margin-bottom: 0.35rem; }
        .empty-state p { font-size: 0.82rem; color: var(--gray-400); }

        /* =========================
           PROGRESS BAR
           ========================= */
        .progress-bar {
            height: 8px; background: var(--gray-200);
            border-radius: 999px; overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%; border-radius: 999px;
            transition: width 0.6s cubic-bezier(.4,0,.2,1);
        }

        /* =========================
           TIMELINE
           ========================= */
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

        /* =========================
           PILL TABS
           ========================= */
        .pill-tabs { display: flex; gap: 0.35rem; padding: 0.5rem 0; flex-wrap: wrap; }
        .pill-tab {
            padding: 0.4rem 0.9rem; border-radius: 999px;
            font-size: 0.76rem; font-weight: 600;
            color: var(--gray-500); background: var(--gray-100);
            border: none; cursor: pointer; transition: var(--transition);
            text-decoration: none; font-family: inherit;
        }
        .pill-tab:hover { background: var(--gray-200); color: var(--gray-700); }
        .pill-tab.active { background: var(--primary); color: #fff; box-shadow: 0 2px 8px rgba(99,102,241,0.3); }

        /* =========================
           GRID HELPERS
           ========================= */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .grid-2-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }

        /* =========================
           STEP INDICATOR
           ========================= */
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

        /* =========================
           RESPONSIVE
           ========================= */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .content { padding: 1.25rem 1rem; }
            .mobile-menu-btn { display: flex; }
            .topbar { padding: 0 1rem; }
        }
        @media (max-width: 768px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); gap: 0.75rem; }
            .grid-2, .grid-2-1, .grid-3 { grid-template-columns: 1fr; }
            .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; }
            .topbar-user-pill span.user-name-text { display: none; }
        }
        @media (max-width: 480px) {
            .stats-row { grid-template-columns: 1fr; }
            .content { padding: 1rem 0.75rem; }
        }
    </style>
</head>
<body>
    <div class="layout">
        {{-- Mobile overlay --}}
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

        {{-- Sidebar --}}
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <div class="sidebar-brand-text">EduSetu</div>
                    <div class="sidebar-brand-sub">Student Portal</div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-section">
                    <div class="sidebar-section-title">Overview</div>
                    <a href="{{ route('student.dashboard') }}" class="sidebar-link {{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">My Account</div>
                    <a href="{{ route('student.profile') }}" class="sidebar-link {{ request()->routeIs('student.profile') ? 'active' : '' }}">
                        <i class="bi bi-person-fill"></i> Profile
                    </a>
                    <a href="{{ route('student.documents') }}" class="sidebar-link {{ request()->routeIs('student.documents') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text-fill"></i> Documents
                        @php $docCount = Auth::user()->student ? Auth::user()->student->documents()->count() : 0; @endphp
                        @if($docCount > 0)
                            <span class="badge-count-primary">{{ $docCount }}</span>
                        @endif
                    </a>
                </div>

                <div class="sidebar-section">
                    <div class="sidebar-section-title">Admissions</div>
                    <a href="{{ route('student.applications') }}" class="sidebar-link {{ request()->routeIs('student.applications') || request()->routeIs('student.application.view') ? 'active' : '' }}">
                        <i class="bi bi-journal-bookmark-fill"></i> My Applications
                        @php $appCount = Auth::user()->student ? Auth::user()->student->applications()->count() : 0; @endphp
                        @if($appCount > 0)
                            <span class="badge-count-primary">{{ $appCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('student.consultancies') }}" class="sidebar-link {{ request()->routeIs('student.consultancies') ? 'active' : '' }}">
                        <i class="bi bi-building"></i> Consultancies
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
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <button class="mobile-menu-btn" onclick="toggleSidebar()" aria-label="Menu">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="topbar-left">
                        <h1>@yield('title', 'Dashboard')</h1>
                        <p>@yield('subtitle', '')</p>
                    </div>
                </div>
                <div class="topbar-right">
                    <div class="topbar-user-pill">
                        <div class="avatar">{{ strtoupper(substr(Auth::user()->name ?? 'S', 0, 2)) }}</div>
                        <span class="user-name-text">{{ Auth::user()->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-logout">
                            <i class="bi bi-box-arrow-right" style="margin-right:0.25rem;"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebarOverlay').classList.toggle('active');
        }
        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('open');
            document.getElementById('sidebarOverlay').classList.remove('active');
        }
    </script>
    @yield('scripts')
</body>
</html>
