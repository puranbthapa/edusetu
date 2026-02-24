<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ Auth::user()->college?->name ?? 'College' }} | EduSetu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --primary-dark: #4338ca;
            --primary-50: #eef2ff;
            --primary-100: #e0e7ff;
            --success: #059669;
            --success-light: #d1fae5;
            --warning: #d97706;
            --warning-light: #fef3c7;
            --danger: #dc2626;
            --danger-light: #fee2e2;
            --info: #2563eb;
            --info-light: #dbeafe;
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
            --sidebar-width: 264px;
            --topbar-height: 64px;
            --shadow-xs: 0 1px 2px rgba(0,0,0,0.04);
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --shadow: 0 2px 8px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08), 0 2px 4px rgba(0,0,0,0.04);
            --shadow-lg: 0 12px 24px rgba(0,0,0,0.1), 0 4px 8px rgba(0,0,0,0.04);
            --radius: 8px;
            --radius-lg: 12px;
            --radius-xl: 16px;
            --transition: 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-width); height: 100vh;
            background: linear-gradient(180deg, #0f172a 0%, #1a2332 100%);
            color: white; z-index: 100;
            display: flex; flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-right: 1px solid rgba(255,255,255,0.04);
        }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: transparent; }
        .sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.08); border-radius: 4px; }
        .sidebar-nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.15); }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex; align-items: center; gap: 0.85rem;
        }
        .sidebar-brand-icon {
            width: 38px; height: 38px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 2px 8px rgba(99,102,241,0.35);
        }
        .sidebar-brand-icon i { font-size: 1.15rem; color: white; }
        .sidebar-brand h1 {
            font-size: 1.1rem; font-weight: 700;
            letter-spacing: -0.02em; color: white;
        }
        .sidebar-brand span {
            font-size: 0.65rem; color: rgba(255,255,255,0.4);
            font-weight: 500; display: block; margin-top: 1px;
            letter-spacing: 0.02em;
        }
        .sidebar-nav { flex: 1; padding: 1rem 0; overflow-y: auto; }
        .sidebar-section { padding: 0 0.85rem; margin-bottom: 0.25rem; }
        .sidebar-section-title {
            font-size: 0.625rem; text-transform: uppercase;
            letter-spacing: 0.1em; color: rgba(255,255,255,0.3);
            padding: 0.85rem 0.75rem 0.45rem; font-weight: 600;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.55rem 0.75rem; border-radius: var(--radius);
            color: rgba(255,255,255,0.55); text-decoration: none;
            font-size: 0.835rem; font-weight: 500;
            transition: all var(--transition); margin-bottom: 1px;
            position: relative;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.06);
            color: rgba(255,255,255,0.9);
        }
        .sidebar-link.active {
            background: rgba(99,102,241,0.15); color: white;
        }
        .sidebar-link.active::before {
            content: ''; position: absolute;
            left: -0.85rem; top: 50%; transform: translateY(-50%);
            width: 3px; height: 20px;
            background: var(--primary-light);
            border-radius: 0 3px 3px 0;
        }
        .sidebar-link .icon {
            width: 20px; height: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.05rem; flex-shrink: 0; opacity: 0.85;
        }
        .sidebar-link.active .icon { opacity: 1; }
        .sidebar-link .badge-count {
            margin-left: auto; font-size: 0.65rem;
            padding: 0.1rem 0.5rem; border-radius: 10px;
            font-weight: 600; min-width: 22px; text-align: center;
        }
        .sidebar-footer {
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,0.06);
            background: rgba(0,0,0,0.15);
        }
        .sidebar-college-info {
            display: flex; align-items: center; gap: 0.75rem;
        }
        .sidebar-college-avatar {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.75rem; color: white;
            box-shadow: 0 2px 6px rgba(99,102,241,0.25);
        }
        .sidebar-college-name {
            font-size: 0.8rem; font-weight: 600; color: white;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            max-width: 150px;
        }
        .sidebar-college-status {
            font-size: 0.65rem; color: rgba(255,255,255,0.4); font-weight: 500;
        }

        /* TOPBAR */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-width); right: 0;
            height: var(--topbar-height);
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--gray-200);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 2rem; z-index: 90;
        }
        .topbar-left { display: flex; align-items: center; gap: 1rem; }
        .topbar-title {
            font-size: 1.05rem; font-weight: 700; color: var(--gray-900);
            letter-spacing: -0.01em;
        }
        .topbar-subtitle { font-size: 0.78rem; color: var(--gray-400); font-weight: 400; }
        .topbar-right { display: flex; align-items: center; gap: 0.75rem; }
        .topbar-user {
            display: flex; align-items: center; gap: 0.65rem;
            padding: 0.35rem 0.5rem 0.35rem 0.35rem;
            border-radius: var(--radius); font-size: 0.835rem;
            color: var(--gray-700); font-weight: 500;
            transition: background var(--transition);
        }
        .topbar-user:hover { background: var(--gray-100); }
        .topbar-user-avatar {
            width: 32px; height: 32px; border-radius: var(--radius);
            background: linear-gradient(135deg, var(--primary-light), #a78bfa);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 0.7rem; font-weight: 700;
        }
        .btn-logout {
            background: transparent;
            border: 1px solid var(--gray-200);
            color: var(--gray-500);
            padding: 0.4rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.78rem; cursor: pointer;
            font-weight: 500; font-family: inherit;
            transition: all var(--transition);
            display: inline-flex; align-items: center; gap: 0.35rem;
        }
        .btn-logout:hover {
            background: var(--danger-light);
            border-color: #fca5a5; color: var(--danger);
        }
        .mobile-toggle {
            display: none; background: none;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius); padding: 0.45rem;
            cursor: pointer; color: var(--gray-500);
            transition: all var(--transition);
        }
        .mobile-toggle:hover { background: var(--gray-100); color: var(--gray-700); }
        .mobile-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(4px); z-index: 99;
        }
        .mobile-overlay.open { display: block; }

        /* MAIN CONTENT */
        .main {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 2rem 2.25rem 3rem;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* CARDS */
        .card {
            background: white; border-radius: var(--radius-lg);
            box-shadow: var(--shadow-xs); border: 1px solid var(--gray-200);
            overflow: hidden; margin-bottom: 1.5rem;
            transition: box-shadow var(--transition);
        }
        .card:hover { box-shadow: var(--shadow-sm); }
        .card-header {
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid var(--gray-100);
            display: flex; align-items: center; justify-content: space-between;
            background: white;
        }
        .card-header h3 {
            font-size: 0.9rem; font-weight: 650;
            color: var(--gray-800); letter-spacing: -0.01em;
        }
        .card-body { padding: 1.5rem; }
        .card-body-flush { padding: 0; }

        /* STAT CARDS */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 1rem; margin-bottom: 1.75rem;
        }
        .stat-card {
            background: white; border-radius: var(--radius-lg);
            padding: 1.35rem 1.5rem; box-shadow: var(--shadow-xs);
            border: 1px solid var(--gray-200);
            display: flex; align-items: flex-start; gap: 1rem;
            transition: all var(--transition);
        }
        .stat-card:hover {
            box-shadow: var(--shadow); transform: translateY(-2px);
        }
        .stat-icon {
            width: 46px; height: 46px; border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; flex-shrink: 0;
        }
        .stat-icon.blue { background: #dbeafe; color: #2563eb; }
        .stat-icon.green { background: #d1fae5; color: #059669; }
        .stat-icon.amber { background: #fef3c7; color: #d97706; }
        .stat-icon.red { background: #fee2e2; color: #dc2626; }
        .stat-icon.purple { background: #ede9fe; color: #7c3aed; }
        .stat-info { flex: 1; min-width: 0; }
        .stat-value {
            font-size: 1.65rem; font-weight: 800; color: var(--gray-900);
            line-height: 1.2; letter-spacing: -0.02em;
        }
        .stat-label {
            font-size: 0.78rem; color: var(--gray-500);
            margin-top: 0.15rem; font-weight: 500;
        }
        .stat-change {
            font-size: 0.68rem; font-weight: 600; margin-top: 0.35rem;
            display: inline-flex; align-items: center; gap: 0.2rem;
            padding: 0.15rem 0.45rem; border-radius: 6px;
        }
        .stat-change.up { background: #d1fae5; color: #059669; }
        .stat-change.neutral { background: var(--gray-100); color: var(--gray-500); }

        /* GRID LAYOUTS */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .grid-3-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
        .grid-1-1 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .mb-6 { margin-bottom: 1.75rem; }

        /* TABLES */
        .table-wrapper { overflow-x: auto; }
        table, .data-table { width: 100%; border-collapse: collapse; }
        table th, .data-table th {
            text-align: left; padding: 0.7rem 1.15rem;
            font-size: 0.68rem; text-transform: uppercase;
            letter-spacing: 0.06em; color: var(--gray-400);
            font-weight: 600; background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
        }
        table td, .data-table td {
            padding: 0.85rem 1.15rem; font-size: 0.845rem;
            border-bottom: 1px solid var(--gray-100); color: var(--gray-700);
        }
        table tbody tr:hover, .data-table tbody tr:hover { background: var(--gray-50); }
        table tbody tr:last-child td, .data-table tbody tr:last-child td { border-bottom: none; }

        /* BADGES */
        .badge {
            display: inline-flex; align-items: center;
            padding: 0.2rem 0.6rem; border-radius: 20px;
            font-size: 0.68rem; font-weight: 600; gap: 0.3rem;
        }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-info { background: #dbeafe; color: #1e40af; }
        .badge-secondary { background: var(--gray-100); color: var(--gray-600); }
        .badge-primary { background: #eef2ff; color: #4338ca; }
        .badge-dot::before {
            content: ''; width: 6px; height: 6px;
            border-radius: 50%; background: currentColor;
        }

        /* BUTTONS */
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            gap: 0.4rem; padding: 0.5rem 1.1rem;
            border-radius: var(--radius); font-size: 0.835rem;
            font-weight: 600; text-decoration: none; cursor: pointer;
            border: 1px solid transparent;
            transition: all var(--transition); line-height: 1.4;
            font-family: inherit;
        }
        .btn-primary {
            background: var(--primary); color: white; border-color: var(--primary);
            box-shadow: 0 1px 3px rgba(79,70,229,0.25);
        }
        .btn-primary:hover {
            background: var(--primary-dark);
            box-shadow: 0 2px 6px rgba(79,70,229,0.35);
        }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #047857; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline {
            background: white; color: var(--gray-700); border-color: var(--gray-200);
        }
        .btn-outline:hover {
            background: var(--gray-50); border-color: var(--gray-300);
        }
        .btn-sm { padding: 0.35rem 0.8rem; font-size: 0.78rem; }
        .btn-xs { padding: 0.2rem 0.55rem; font-size: 0.7rem; border-radius: 6px; }
        .btn-ghost {
            background: transparent; color: var(--primary);
            border: none; padding: 0.3rem 0.6rem; font-weight: 600;
        }
        .btn-ghost:hover { background: var(--primary-50); border-radius: var(--radius); }

        /* ALERTS */
        .alert {
            padding: 0.85rem 1.25rem; border-radius: var(--radius-lg);
            font-size: 0.845rem; margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 0.65rem;
            border: 1px solid; font-weight: 500;
            animation: fadeIn 0.3s ease-out;
        }
        .alert-success { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .alert-danger { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .alert-warning { background: #fffbeb; border-color: #fde68a; color: #92400e; }

        /* FORMS */
        .form-group { margin-bottom: 1.1rem; }
        .form-label {
            display: block; font-size: 0.78rem; font-weight: 600;
            color: var(--gray-700); margin-bottom: 0.35rem;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%; padding: 0.55rem 0.9rem;
            border: 1px solid var(--gray-300); border-radius: var(--radius);
            font-size: 0.845rem; color: var(--gray-800);
            background: white;
            transition: border-color var(--transition), box-shadow var(--transition);
            font-family: inherit;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .form-input::placeholder { color: var(--gray-400); }
        .form-grid { display: grid; gap: 1rem; }
        .form-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .form-grid-2 { grid-template-columns: repeat(2, 1fr); }

        /* EMPTY STATES */
        .empty-state { text-align: center; padding: 3rem 2rem; }
        .empty-state-icon { font-size: 2.5rem; margin-bottom: 0.75rem; opacity: 0.8; }
        .empty-state h4 {
            font-size: 0.95rem; color: var(--gray-700);
            margin-bottom: 0.3rem; font-weight: 600;
        }
        .empty-state p {
            font-size: 0.835rem; color: var(--gray-500);
            max-width: 360px; margin: 0 auto;
        }

        /* PROGRESS BAR */
        .progress-bar {
            height: 8px; background: var(--gray-200);
            border-radius: 4px; overflow: hidden;
        }
        .progress-fill {
            height: 100%; border-radius: 4px; transition: width 0.5s ease;
        }

        /* TIMELINE */
        .timeline { position: relative; padding-left: 1.5rem; }
        .timeline::before {
            content: ''; position: absolute;
            left: 5px; top: 8px; bottom: 8px;
            width: 2px; background: var(--gray-200);
        }
        .timeline-item {
            display: flex; gap: 0.75rem;
            padding: 0.75rem 0; position: relative;
        }
        .timeline-dot {
            width: 10px; height: 10px; border-radius: 50%;
            margin-top: 0.35rem; flex-shrink: 0;
        }
        .timeline-content h5, .timeline-title {
            font-size: 0.835rem; font-weight: 600; color: var(--gray-800);
        }
        .timeline-content p, .timeline-meta {
            font-size: 0.73rem; color: var(--gray-500);
        }

        /* PILL TABS */
        .pill-tabs {
            display: flex; gap: 0.35rem; padding: 0.3rem;
            background: var(--gray-100); border-radius: var(--radius);
            width: fit-content; border: 1px solid var(--gray-200);
        }
        .pill-tab {
            padding: 0.4rem 0.9rem; border-radius: 6px;
            font-size: 0.78rem; font-weight: 500; text-decoration: none;
            color: var(--gray-500); transition: all var(--transition);
        }
        .pill-tab:hover { color: var(--gray-700); }
        .pill-tab.active {
            background: white; color: var(--gray-900);
            box-shadow: var(--shadow-xs); font-weight: 600;
        }

        /* PAGINATION */
        .pagination { display: flex; gap: 0.3rem; justify-content: center; padding: 1rem; }
        .pagination a, .pagination span {
            padding: 0.4rem 0.75rem; border-radius: 6px;
            font-size: 0.8rem; text-decoration: none;
            color: var(--gray-600); border: 1px solid var(--gray-200);
            transition: all var(--transition);
        }
        .pagination a:hover { background: var(--gray-100); }
        .pagination .active span {
            background: var(--primary); color: white; border-color: var(--primary);
        }

        /* ANIMATIONS */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .topbar { left: 0; }
            .main { margin-left: 0; padding: 1.5rem 1.25rem; }
            .mobile-toggle { display: flex; }
            .grid-2, .grid-3-1, .grid-1-1 { grid-template-columns: 1fr; }
            .form-grid-3 { grid-template-columns: 1fr; }
            .stats-row { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .stats-row { grid-template-columns: 1fr; }
            .topbar { padding: 0 1rem; }
            .main { padding: 1.25rem 1rem; }
            .topbar-user span { display: none; }
        }
    </style>
</head>
<body>
    <div class="mobile-overlay" id="mobileOverlay" onclick="toggleSidebar()"></div>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div>
                <h1>EduSetu</h1>
                <span>College Portal</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section">
                <div class="sidebar-section-title">Overview</div>
                <a href="{{ route('college.dashboard') }}" class="sidebar-link {{ request()->routeIs('college.dashboard') ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-grid-1x2-fill"></i></span> Dashboard
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Academic</div>
                <a href="{{ route('college.courses') }}" class="sidebar-link {{ request()->routeIs('college.courses*') ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-book-fill"></i></span> Courses
                    @php $courseCount = Auth::user()->college?->courses()->count() ?? 0; @endphp
                    @if($courseCount > 0)
                        <span class="badge-count" style="background:rgba(99,102,241,0.15);color:var(--primary-light);">{{ $courseCount }}</span>
                    @endif
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Admissions</div>
                <a href="{{ route('college.applications') }}" class="sidebar-link {{ request()->routeIs('college.applications') && !request('status') ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-file-earmark-text-fill"></i></span> All Applications
                </a>
                <a href="{{ route('college.applications', ['status' => 'submitted']) }}" class="sidebar-link {{ request('status') === 'submitted' ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-inbox-fill"></i></span> New Submissions
                    @php $newCount = Auth::user()->college ? \App\Models\Application::where('college_id', Auth::user()->college->id)->where('status', 'submitted')->count() : 0; @endphp
                    @if($newCount > 0)
                        <span class="badge-count" style="background:rgba(239,68,68,0.9);color:#fff;">{{ $newCount }}</span>
                    @endif
                </a>
                <a href="{{ route('college.applications', ['status' => 'under_review']) }}" class="sidebar-link {{ request('status') === 'under_review' ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-search"></i></span> Under Review
                </a>
                <a href="{{ route('college.applications', ['status' => 'offer_issued']) }}" class="sidebar-link {{ request('status') === 'offer_issued' ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-check-circle-fill"></i></span> Offers Issued
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Finance</div>
                <a href="{{ route('college.commissions') }}" class="sidebar-link {{ request()->routeIs('college.commissions') && !request()->routeIs('college.commissions.payments') ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-percent"></i></span> Commission Rates
                </a>
                <a href="{{ route('college.commissions.payments') }}" class="sidebar-link {{ request()->routeIs('college.commissions.payments') ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-wallet2"></i></span> Payments
                    @php $pendingCommissions = Auth::user()->college ? \App\Models\CommissionPayment::where('college_id', Auth::user()->college->id)->whereIn('status', ['pending','approved'])->count() : 0; @endphp
                    @if($pendingCommissions > 0)
                        <span class="badge-count" style="background:rgba(245,158,11,0.9);color:#fff;">{{ $pendingCommissions }}</span>
                    @endif
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Settings</div>
                <a href="{{ route('college.profile') }}" class="sidebar-link {{ request()->routeIs('college.profile') ? 'active' : '' }}">
                    <span class="icon"><i class="bi bi-gear-fill"></i></span> Profile Settings
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-college-info">
                <div class="sidebar-college-avatar">
                    {{ strtoupper(substr(Auth::user()->college?->name ?? 'C', 0, 2)) }}
                </div>
                <div style="flex:1;min-width:0;">
                    <div class="sidebar-college-name">{{ Auth::user()->college?->name ?? 'College' }}</div>
                    <div class="sidebar-college-status">
                        @if(Auth::user()->college?->isVerified())
                            <span style="color:#34d399;">&#x2713;</span> Verified
                        @else
                            <span style="color:#fbbf24;">&#x25cf;</span> {{ ucfirst(Auth::user()->college?->verification_status ?? 'pending') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <header class="topbar">
        <div class="topbar-left">
            <button onclick="toggleSidebar()" class="mobile-toggle" aria-label="Toggle sidebar">
                <i class="bi bi-list" style="font-size:1.2rem;"></i>
            </button>
            <div>
                <div class="topbar-title">@yield('title', 'Dashboard')</div>
                @hasSection('subtitle')
                    <div class="topbar-subtitle">@yield('subtitle')</div>
                @endif
            </div>
        </div>
        <div class="topbar-right">
            <div class="topbar-user">
                <div class="topbar-user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
                <span>{{ Str::limit(Auth::user()->name, 18) }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </header>

    <main class="main">
        @if (session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill" style="font-size:1.1rem;"></i>
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill" style="font-size:1.1rem;"></i>
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle-fill" style="font-size:1.1rem;flex-shrink:0;"></i>
                <div>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('mobileOverlay').classList.toggle('open');
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                var sb = document.getElementById('sidebar');
                if (sb.classList.contains('open')) toggleSidebar();
            }
        });
        window.addEventListener('resize', function() {
            if (window.innerWidth > 1024) {
                document.getElementById('sidebar').classList.remove('open');
                document.getElementById('mobileOverlay').classList.remove('open');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
