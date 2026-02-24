<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — EduSetu Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sidebar: { DEFAULT: '#0f172a', light: '#1e293b', lighter: '#334155' },
                        brand: { DEFAULT: '#6366f1', light: '#818cf8', dark: '#4f46e5', bg: '#eef2ff' }
                    }
                }
            }
        }
    </script>
    <style>
        /* Scrollbar */
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }

        /* Sidebar transition */
        .sidebar-nav-link { transition: all 0.15s ease; }
        .sidebar-nav-link:hover { background: rgba(255,255,255,0.06); }
        .sidebar-nav-link.active { background: rgba(99,102,241,0.15); border-left-color: #6366f1; }

        /* Animations */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeInUp 0.3s ease-out forwards; }

        /* ===================================================================
           BACKWARD COMPATIBLE CSS CLASSES
           These classes are used by other admin views (verification-queue,
           applications, users, colleges, consultancies, audit-logs, etc.)
           DO NOT REMOVE — they ensure all admin pages continue to work.
        =================================================================== */

        /* ===== CSS Variables ===== */
        :root {
            --sidebar-width: 260px;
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

        /* ===== Entity Row ===== */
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
        .text-muted { color: var(--gray-400) !important; }
        .fw-600 { font-weight: 600; }
        .fw-700 { font-weight: 700; }
        .mt-0 { margin-top: 0 !important; }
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
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .grid-2, .grid-2-1, .grid-1-2, .grid-3, .grid-3-2 { grid-template-columns: 1fr; }
            .form-grid-2, .form-grid-3, .form-grid-4 { grid-template-columns: 1fr; }
            .info-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .stats-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased">
    <div class="flex min-h-screen">

        {{-- Mobile Overlay --}}
        <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-40 lg:hidden hidden" onclick="toggleSidebar()"></div>

        {{-- ===== SIDEBAR ===== --}}
        <aside id="sidebar" class="fixed top-0 left-0 bottom-0 w-64 bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900 z-50 flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out sidebar-scroll overflow-y-auto">

            {{-- Brand --}}
            <div class="px-5 py-4 border-b border-white/10 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-indigo-500/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                </div>
                <div>
                    <div class="text-white font-bold text-sm tracking-tight">EduSetu</div>
                    <div class="text-white/40 text-[0.65rem] font-medium">Admin Panel</div>
                </div>
            </div>

            @php
                $pendingConsultancies = \App\Models\Consultancy::where('verification_status', 'pending')->count();
                $pendingColleges = \App\Models\College::where('verification_status', 'pending')->count();
                $totalPending = $pendingConsultancies + $pendingColleges;
                $totalApplications = \App\Models\Application::count();
                $totalUsers = \App\Models\User::count();
            @endphp

            {{-- Navigation --}}
            <nav class="flex-1 py-4 px-3 space-y-6">
                {{-- Overview --}}
                <div>
                    <div class="px-3 mb-2 text-[0.6rem] font-bold uppercase tracking-widest text-white/30">Overview</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.dashboard') ? 'active bg-indigo-500/15 text-white border-l-0' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-grid-1x2-fill text-base w-5 text-center"></i>
                        <span>Dashboard</span>
                    </a>
                </div>

                {{-- Verification --}}
                <div>
                    <div class="px-3 mb-2 text-[0.6rem] font-bold uppercase tracking-widest text-white/30">Verification</div>
                    <a href="{{ route('admin.verification-queue') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.verification-queue') ? 'active bg-indigo-500/15 text-white' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-patch-check-fill text-base w-5 text-center"></i>
                        <span>Verification Queue</span>
                        @if($totalPending > 0)
                            <span class="ml-auto bg-red-500 text-white text-[0.6rem] font-bold px-1.5 py-0.5 rounded-full min-w-[20px] text-center">{{ $totalPending }}</span>
                        @endif
                    </a>
                </div>

                {{-- Institution Management --}}
                <div>
                    <div class="px-3 mb-2 text-[0.6rem] font-bold uppercase tracking-widest text-white/30">Institutions</div>
                    <a href="{{ route('admin.consultancies') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.consultancies') || request()->routeIs('admin.consultancy.detail') ? 'active bg-indigo-500/15 text-white' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-building text-base w-5 text-center"></i>
                        <span>Consultancies</span>
                    </a>
                    <a href="{{ route('admin.colleges') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.colleges') || request()->routeIs('admin.college.detail') ? 'active bg-indigo-500/15 text-white' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-mortarboard-fill text-base w-5 text-center"></i>
                        <span>Colleges</span>
                    </a>
                </div>

                {{-- Platform --}}
                <div>
                    <div class="px-3 mb-2 text-[0.6rem] font-bold uppercase tracking-widest text-white/30">Platform</div>
                    <a href="{{ route('admin.applications') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.applications') || request()->routeIs('admin.application.view') ? 'active bg-indigo-500/15 text-white' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-file-earmark-text text-base w-5 text-center"></i>
                        <span>Applications</span>
                        @if($totalApplications > 0)
                            <span class="ml-auto bg-white/10 text-white/50 text-[0.6rem] font-semibold px-1.5 py-0.5 rounded-full min-w-[20px] text-center">{{ $totalApplications }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.users') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.users') ? 'active bg-indigo-500/15 text-white' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-people-fill text-base w-5 text-center"></i>
                        <span>Users</span>
                        <span class="ml-auto bg-white/10 text-white/50 text-[0.6rem] font-semibold px-1.5 py-0.5 rounded-full min-w-[20px] text-center">{{ $totalUsers }}</span>
                    </a>
                </div>

                {{-- Monitoring --}}
                <div>
                    <div class="px-3 mb-2 text-[0.6rem] font-bold uppercase tracking-widest text-white/30">Monitoring</div>
                    <a href="{{ route('admin.audit-logs') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.audit-logs') ? 'active bg-indigo-500/15 text-white' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-journal-text text-base w-5 text-center"></i>
                        <span>Audit Logs</span>
                    </a>
                </div>

                {{-- Settings --}}
                <div>
                    <div class="px-3 mb-2 text-[0.6rem] font-bold uppercase tracking-widest text-white/30">Settings</div>
                    <a href="{{ route('admin.settings.commission.edit') }}" class="sidebar-nav-link flex items-center gap-3 px-3 py-2.5 rounded-lg text-[0.82rem] {{ request()->routeIs('admin.settings.commission.edit') ? 'active bg-indigo-500/15 text-white' : 'text-white/60 hover:text-white' }}">
                        <i class="bi bi-gear-fill text-base w-5 text-center"></i>
                        <span>Commission Settings</span>
                    </a>
                </div>
            </nav>

            {{-- User Footer --}}
            <div class="px-4 py-3.5 border-t border-white/10">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-indigo-500/30 flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="text-white text-[0.78rem] font-semibold truncate">{{ Str::limit(Auth::user()->name, 18) }}</div>
                        <div class="text-white/40 text-[0.65rem]">Administrator</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="text-white/30 hover:text-red-400 transition-colors" title="Logout">
                            <i class="bi bi-box-arrow-right text-base"></i>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ===== MAIN CONTENT ===== --}}
        <div class="flex-1 lg:ml-64 flex flex-col min-h-screen">

            {{-- Top Bar --}}
            <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
                <div class="flex items-center justify-between px-4 lg:px-8 py-3">
                    {{-- Left: Hamburger + Title --}}
                    <div class="flex items-center gap-4">
                        <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                            <i class="bi bi-list text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-base font-bold text-slate-800 leading-tight">@yield('title', 'Dashboard')</h1>
                            @hasSection('subtitle')
                                <p class="text-xs text-slate-400 mt-0.5">@yield('subtitle')</p>
                            @endif
                        </div>
                    </div>

                    {{-- Right: Search + User --}}
                    <div class="flex items-center gap-3">
                        {{-- Search --}}
                        <div class="hidden md:flex items-center bg-slate-50 border border-slate-200 rounded-lg px-3 py-1.5 gap-2 focus-within:border-indigo-300 focus-within:ring-2 focus-within:ring-indigo-100 transition-all">
                            <i class="bi bi-search text-slate-400 text-sm"></i>
                            <input type="text" placeholder="Search..." class="bg-transparent border-none outline-none text-sm text-slate-600 w-40 placeholder-slate-400">
                        </div>

                        {{-- Notification Bell --}}
                        <a href="{{ route('admin.verification-queue') }}" class="relative p-2 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors">
                            <i class="bi bi-bell text-lg"></i>
                            @if($totalPending > 0)
                                <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                            @endif
                        </a>

                        {{-- Separator --}}
                        <div class="hidden md:block w-px h-6 bg-slate-200"></div>

                        {{-- User Chip --}}
                        <div class="hidden md:flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold shadow-sm">
                                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-semibold text-slate-700 leading-tight">{{ Str::limit(Auth::user()->name, 16) }}</div>
                                <div class="text-[0.65rem] text-slate-400">Admin</div>
                            </div>
                        </div>

                        {{-- Logout --}}
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 transition-colors" title="Logout">
                                <i class="bi bi-box-arrow-right text-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Content Area --}}
            <main class="flex-1 p-4 lg:p-8">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="mb-4 flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium animate-fade-in">
                        <i class="bi bi-check-circle-fill text-emerald-500"></i>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium animate-fade-in">
                        <i class="bi bi-exclamation-circle-fill text-red-500"></i>
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm animate-fade-in">
                        <ul class="list-disc ml-4 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="border-t border-slate-200 bg-white px-8 py-3">
                <div class="flex items-center justify-between text-xs text-slate-400">
                    <span>&copy; {{ date('Y') }} EduSetu. All rights reserved.</span>
                    <span>Admin Panel v2.0</span>
                </div>
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }

        // Close sidebar on escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (!sidebar.classList.contains('-translate-x-full') && window.innerWidth < 1024) {
                    toggleSidebar();
                }
            }
        });
    </script>

    @yield('scripts')
</body>
</html>