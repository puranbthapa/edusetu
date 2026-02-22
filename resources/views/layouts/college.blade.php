<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ Auth::user()->college->name ?? 'College' }} | EduSetu</title>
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
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --sidebar-width: 260px;
            --topbar-height: 64px;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
            --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
            --radius: 8px;
            --radius-lg: 12px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, 'Helvetica Neue', sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            line-height: 1.5;
            overflow-x: hidden;
        }

        /* ─── Sidebar ─── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--gray-900);
            color: white;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .sidebar-brand-icon {
            width: 36px; height: 36px;
            background: var(--primary);
            border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
        }
        .sidebar-brand h1 {
            font-size: 1.15rem; font-weight: 700;
            letter-spacing: -0.02em;
        }
        .sidebar-brand span {
            font-size: 0.7rem; color: var(--gray-400);
            display: block; margin-top: 1px;
        }
        .sidebar-nav { flex: 1; padding: 1rem 0; overflow-y: auto; }
        .sidebar-section {
            padding: 0 1rem;
            margin-bottom: 0.5rem;
        }
        .sidebar-section-title {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--gray-500);
            padding: 0.75rem 0.75rem 0.4rem;
            font-weight: 600;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.6rem 0.75rem;
            border-radius: var(--radius);
            color: var(--gray-400);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.15s;
            margin-bottom: 2px;
        }
        .sidebar-link:hover {
            background: rgba(255,255,255,0.06);
            color: white;
        }
        .sidebar-link.active {
            background: var(--primary);
            color: white;
        }
        .sidebar-link .icon {
            width: 20px; height: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }
        .sidebar-link .badge-count {
            margin-left: auto;
            background: var(--danger);
            color: white;
            font-size: 0.7rem;
            padding: 0.1rem 0.45rem;
            border-radius: 10px;
            font-weight: 600;
        }
        .sidebar-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar-college-info {
            display: flex; align-items: center; gap: 0.75rem;
        }
        .sidebar-college-avatar {
            width: 36px; height: 36px;
            background: var(--primary-light);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: 0.85rem;
        }
        .sidebar-college-name {
            font-size: 0.8rem; font-weight: 600; color: white;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
            max-width: 150px;
        }
        .sidebar-college-status {
            font-size: 0.65rem;
            color: var(--gray-400);
        }

        /* ─── Topbar ─── */
        .topbar {
            position: fixed;
            top: 0; left: var(--sidebar-width); right: 0;
            height: var(--topbar-height);
            background: white;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            z-index: 90;
        }
        .topbar-left {
            display: flex; align-items: center; gap: 1rem;
        }
        .topbar-title {
            font-size: 1.15rem; font-weight: 700; color: var(--gray-900);
        }
        .topbar-subtitle {
            font-size: 0.8rem; color: var(--gray-500);
        }
        .topbar-right {
            display: flex; align-items: center; gap: 1rem;
        }
        .topbar-user {
            display: flex; align-items: center; gap: 0.6rem;
            padding: 0.4rem 0.75rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            color: var(--gray-700);
        }
        .btn-logout {
            background: none;
            border: 1px solid var(--gray-300);
            color: var(--gray-600);
            padding: 0.4rem 0.85rem;
            border-radius: var(--radius);
            font-size: 0.8rem;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.15s;
        }
        .btn-logout:hover {
            background: var(--danger-light);
            border-color: var(--danger);
            color: var(--danger);
        }

        /* ─── Main Content ─── */
        .main {
            margin-left: var(--sidebar-width);
            margin-top: var(--topbar-height);
            padding: 1.75rem 2rem 3rem;
            min-height: calc(100vh - var(--topbar-height));
        }

        /* ─── Cards ─── */
        .card {
            background: white;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }
        .card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h3 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
        }
        .card-body { padding: 1.5rem; }
        .card-body-flush { padding: 0; }

        /* ─── Stat Cards ─── */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .stat-card {
            background: white;
            border-radius: var(--radius-lg);
            padding: 1.25rem 1.5rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .stat-card:hover {
            box-shadow: var(--shadow-md);
            transform: translateY(-1px);
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: var(--radius-lg);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        .stat-icon.blue { background: var(--info-light); color: var(--info); }
        .stat-icon.green { background: var(--success-light); color: var(--success); }
        .stat-icon.amber { background: var(--warning-light); color: var(--warning); }
        .stat-icon.red { background: var(--danger-light); color: var(--danger); }
        .stat-icon.purple { background: var(--primary-50); color: var(--primary); }
        .stat-info { flex: 1; }
        .stat-value {
            font-size: 1.75rem; font-weight: 700; color: var(--gray-900);
            line-height: 1.2;
        }
        .stat-label {
            font-size: 0.8rem; color: var(--gray-500);
            margin-top: 0.15rem;
        }
        .stat-change {
            font-size: 0.7rem; font-weight: 600; margin-top: 0.3rem;
            display: inline-flex; align-items: center; gap: 0.2rem;
            padding: 0.1rem 0.4rem; border-radius: 4px;
        }
        .stat-change.up { background: var(--success-light); color: var(--success); }
        .stat-change.neutral { background: var(--gray-100); color: var(--gray-500); }

        /* ─── Grid Layouts ─── */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .grid-3-1 { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; }
        .grid-1-1 { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .mb-6 { margin-bottom: 1.5rem; }

        /* ─── Tables ─── */
        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        table th {
            text-align: left;
            padding: 0.75rem 1rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--gray-500);
            font-weight: 600;
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
        }
        table td {
            padding: 0.85rem 1rem;
            font-size: 0.875rem;
            border-bottom: 1px solid var(--gray-100);
            color: var(--gray-700);
        }
        table tbody tr:hover { background: var(--gray-50); }
        table tbody tr:last-child td { border-bottom: none; }

        /* ─── Badges ─── */
        .badge {
            display: inline-flex; align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            gap: 0.3rem;
        }
        .badge-success { background: var(--success-light); color: var(--success); }
        .badge-warning { background: var(--warning-light); color: var(--warning); }
        .badge-danger { background: var(--danger-light); color: var(--danger); }
        .badge-info { background: var(--info-light); color: var(--info); }
        .badge-secondary { background: var(--gray-100); color: var(--gray-600); }
        .badge-primary { background: var(--primary-50); color: var(--primary); }
        .badge-dot::before {
            content: '';
            width: 6px; height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* ─── Buttons ─── */
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            gap: 0.4rem;
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s;
            line-height: 1.4;
        }
        .btn-primary { background: var(--primary); color: white; border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #047857; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-outline {
            background: white; color: var(--gray-700);
            border-color: var(--gray-300);
        }
        .btn-outline:hover { background: var(--gray-50); border-color: var(--gray-400); }
        .btn-sm { padding: 0.35rem 0.75rem; font-size: 0.78rem; }
        .btn-xs { padding: 0.2rem 0.5rem; font-size: 0.7rem; border-radius: 4px; }
        .btn-ghost {
            background: transparent; color: var(--primary);
            border: none; padding: 0.3rem 0.5rem;
        }
        .btn-ghost:hover { background: var(--primary-50); }

        /* ─── Alerts ─── */
        .alert {
            padding: 0.85rem 1.25rem;
            border-radius: var(--radius);
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: 0.6rem;
            border: 1px solid;
        }
        .alert-success { background: var(--success-light); border-color: #6ee7b7; color: #065f46; }
        .alert-danger { background: var(--danger-light); border-color: #fca5a5; color: #991b1b; }
        .alert-warning { background: var(--warning-light); border-color: #fcd34d; color: #92400e; }

        /* ─── Forms ─── */
        .form-group { margin-bottom: 1rem; }
        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.35rem;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 0.55rem 0.85rem;
            border: 1px solid var(--gray-300);
            border-radius: var(--radius);
            font-size: 0.875rem;
            color: var(--gray-800);
            background: white;
            transition: border-color 0.15s, box-shadow 0.15s;
            font-family: inherit;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }
        .form-grid { display: grid; gap: 1rem; }
        .form-grid-3 { grid-template-columns: repeat(3, 1fr); }
        .form-grid-2 { grid-template-columns: repeat(2, 1fr); }

        /* ─── Empty States ─── */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
        }
        .empty-state-icon {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
        }
        .empty-state h4 {
            font-size: 1rem; color: var(--gray-700);
            margin-bottom: 0.3rem;
        }
        .empty-state p {
            font-size: 0.85rem; color: var(--gray-500);
            max-width: 360px; margin: 0 auto;
        }

        /* ─── Progress Bar ─── */
        .progress-bar {
            height: 8px;
            background: var(--gray-200);
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            border-radius: 4px;
            transition: width 0.5s ease;
        }

        /* ─── Status Dot Timeline ─── */
        .timeline-item {
            display: flex; gap: 0.75rem;
            padding: 0.75rem 0;
            position: relative;
        }
        .timeline-dot {
            width: 10px; height: 10px;
            border-radius: 50%;
            margin-top: 0.35rem;
            flex-shrink: 0;
        }
        .timeline-content h5 { font-size: 0.85rem; font-weight: 600; color: var(--gray-800); }
        .timeline-content p { font-size: 0.75rem; color: var(--gray-500); }

        /* ─── Pill Tabs ─── */
        .pill-tabs {
            display: flex; gap: 0.4rem;
            padding: 0.25rem;
            background: var(--gray-100);
            border-radius: var(--radius);
            width: fit-content;
        }
        .pill-tab {
            padding: 0.4rem 0.85rem;
            border-radius: 6px;
            font-size: 0.78rem;
            font-weight: 500;
            text-decoration: none;
            color: var(--gray-600);
            transition: all 0.15s;
        }
        .pill-tab:hover { color: var(--gray-800); }
        .pill-tab.active {
            background: white;
            color: var(--gray-900);
            box-shadow: var(--shadow-sm);
        }

        /* ─── Pagination ─── */
        .pagination { display: flex; gap: 0.3rem; justify-content: center; padding: 1rem; }
        .pagination a, .pagination span {
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            font-size: 0.8rem;
            text-decoration: none;
            color: var(--gray-600);
            border: 1px solid var(--gray-200);
        }
        .pagination .active span { background: var(--primary); color: white; border-color: var(--primary); }

        /* ─── Responsive ─── */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .topbar { left: 0; }
            .main { margin-left: 0; }
            .grid-2, .grid-3-1, .grid-1-1 { grid-template-columns: 1fr; }
            .form-grid-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">🎓</div>
            <div>
                <h1>EduSetu</h1>
                <span>College Portal</span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="sidebar-section">
                <div class="sidebar-section-title">Overview</div>
                <a href="{{ route('college.dashboard') }}" class="sidebar-link {{ request()->routeIs('college.dashboard') ? 'active' : '' }}">
                    <span class="icon">📊</span> Dashboard
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Academic</div>
                <a href="{{ route('college.courses') }}" class="sidebar-link {{ request()->routeIs('college.courses*') ? 'active' : '' }}">
                    <span class="icon">📚</span> Courses
                    @php $courseCount = Auth::user()->college->courses()->count(); @endphp
                    @if($courseCount > 0)
                        <span class="badge-count" style="background:var(--primary);">{{ $courseCount }}</span>
                    @endif
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-section-title">Admissions</div>
                <a href="{{ route('college.applications') }}" class="sidebar-link {{ request()->routeIs('college.applications') && !request('status') ? 'active' : '' }}">
                    <span class="icon">📋</span> All Applications
                </a>
                <a href="{{ route('college.applications', ['status' => 'submitted']) }}" class="sidebar-link {{ request('status') === 'submitted' ? 'active' : '' }}">
                    <span class="icon">🆕</span> New Submissions
                    @php $newCount = \App\Models\Application::where('college_id', Auth::user()->college->id)->where('status', 'submitted')->count(); @endphp
                    @if($newCount > 0)
                        <span class="badge-count">{{ $newCount }}</span>
                    @endif
                </a>
                <a href="{{ route('college.applications', ['status' => 'under_review']) }}" class="sidebar-link {{ request('status') === 'under_review' ? 'active' : '' }}">
                    <span class="icon">🔍</span> Under Review
                </a>
                <a href="{{ route('college.applications', ['status' => 'offer_issued']) }}" class="sidebar-link {{ request('status') === 'offer_issued' ? 'active' : '' }}">
                    <span class="icon">✅</span> Offers Issued
                </a>
            </div>
        </nav>

        <div class="sidebar-footer">
            <div class="sidebar-college-info">
                <div class="sidebar-college-avatar">
                    {{ strtoupper(substr(Auth::user()->college->name ?? 'C', 0, 2)) }}
                </div>
                <div>
                    <div class="sidebar-college-name">{{ Auth::user()->college->name ?? 'College' }}</div>
                    <div class="sidebar-college-status">
                        @if(Auth::user()->college->isVerified())
                            ✓ Verified
                        @else
                            ● {{ ucfirst(Auth::user()->college->verification_status ?? 'pending') }}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Topbar -->
    <header class="topbar">
        <div class="topbar-left">
            <button onclick="document.getElementById('sidebar').classList.toggle('open')" style="display:none;background:none;border:none;font-size:1.3rem;cursor:pointer;padding:0.25rem;" class="mobile-toggle">☰</button>
            <div>
                <div class="topbar-title">@yield('title', 'Dashboard')</div>
                <div class="topbar-subtitle">@yield('subtitle', '')</div>
            </div>
        </div>
        <div class="topbar-right">
            <div class="topbar-user">
                <span>{{ Auth::user()->name }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        @if (session('success'))
            <div class="alert alert-success">
                <span>✓</span> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                <span>✕</span> {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <span>✕</span>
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
        // Mobile sidebar toggle
        if (window.innerWidth <= 1024) {
            document.querySelector('.mobile-toggle').style.display = 'block';
        }
    </script>
    @yield('scripts')
</body>
</html>
