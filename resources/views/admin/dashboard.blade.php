@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Platform overview and system health')

@section('content')

{{-- Welcome Banner --}}
<div class="bg-gradient-to-r from-indigo-600 via-indigo-500 to-purple-600 rounded-2xl p-6 mb-6 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
    <div class="absolute bottom-0 left-1/2 w-48 h-48 bg-white/5 rounded-full translate-y-1/2"></div>
    <div class="relative z-10 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h2 class="text-white text-lg font-bold">Welcome back, {{ Auth::user()->name ?? 'Admin' }} 👋</h2>
            <p class="text-indigo-100 text-sm mt-1">Here's what's happening on your platform today.</p>
        </div>
        @php $totalPending = ($statistics['pending_verifications']['consultancies'] ?? 0) + ($statistics['pending_verifications']['colleges'] ?? 0); @endphp
        @if($totalPending > 0)
        <a href="{{ route('admin.verification-queue') }}" class="inline-flex items-center gap-2 bg-white/15 hover:bg-white/25 backdrop-blur-sm text-white text-sm font-semibold px-4 py-2.5 rounded-xl transition-all border border-white/20">
            <i class="bi bi-exclamation-triangle-fill text-amber-300"></i>
            {{ $totalPending }} Pending Verification{{ $totalPending > 1 ? 's' : '' }}
            <i class="bi bi-arrow-right"></i>
        </a>
        @endif
    </div>
</div>

{{-- KPI Stats Grid --}}
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
    @php
        $kpis = [
            ['label' => 'Total Users', 'value' => $statistics['total_users'], 'icon' => 'bi-people-fill', 'color' => 'indigo', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'border' => 'border-indigo-100'],
            ['label' => 'Students', 'value' => $statistics['total_students'], 'icon' => 'bi-mortarboard-fill', 'color' => 'blue', 'bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'border' => 'border-blue-100'],
            ['label' => 'Consultancies', 'value' => $statistics['verified']['consultancies'], 'icon' => 'bi-building', 'color' => 'emerald', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'border' => 'border-emerald-100'],
            ['label' => 'Colleges', 'value' => $statistics['verified']['colleges'], 'icon' => 'bi-bank2', 'color' => 'teal', 'bg' => 'bg-teal-50', 'text' => 'text-teal-600', 'border' => 'border-teal-100'],
            ['label' => 'Applications', 'value' => $statistics['total_applications'], 'icon' => 'bi-file-earmark-text-fill', 'color' => 'violet', 'bg' => 'bg-violet-50', 'text' => 'text-violet-600', 'border' => 'border-violet-100'],
            ['label' => 'Pending', 'value' => ($statistics['pending_verifications']['consultancies'] ?? 0) + ($statistics['pending_verifications']['colleges'] ?? 0), 'icon' => 'bi-hourglass-split', 'color' => 'amber', 'bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'border' => 'border-amber-100'],
        ];
    @endphp

    @foreach($kpis as $index => $kpi)
    <div class="bg-white rounded-xl border {{ $kpi['border'] }} p-4 hover:shadow-md transition-all duration-200 group animate-fade-in" style="animation-delay: {{ $index * 60 }}ms">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg {{ $kpi['bg'] }} {{ $kpi['text'] }} flex items-center justify-center text-lg group-hover:scale-110 transition-transform">
                <i class="bi {{ $kpi['icon'] }}"></i>
            </div>
            <div>
                <div class="text-xl font-extrabold text-slate-800 leading-none">{{ number_format($kpi['value']) }}</div>
                <div class="text-[0.7rem] text-slate-400 font-medium mt-0.5">{{ $kpi['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Application Pipeline --}}
<div class="bg-white rounded-xl border border-slate-200 mb-6 overflow-hidden">
    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 rounded-lg bg-violet-50 flex items-center justify-center">
                <i class="bi bi-funnel-fill text-violet-500 text-sm"></i>
            </div>
            <h3 class="text-sm font-bold text-slate-800">Application Pipeline</h3>
        </div>
        <a href="{{ route('admin.applications') }}" class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 flex items-center gap-1 transition-colors">
            View All <i class="bi bi-arrow-right"></i>
        </a>
    </div>
    <div class="p-5">
        @php
            $pipeline = $statistics['app_pipeline'];
            $stages = [
                'submitted' => ['label' => 'Submitted', 'color' => 'blue', 'bg' => 'bg-blue-500', 'light' => 'bg-blue-50', 'text' => 'text-blue-600'],
                'under_review' => ['label' => 'In Review', 'color' => 'amber', 'bg' => 'bg-amber-500', 'light' => 'bg-amber-50', 'text' => 'text-amber-600'],
                'documents_requested' => ['label' => 'Docs Req.', 'color' => 'violet', 'bg' => 'bg-violet-500', 'light' => 'bg-violet-50', 'text' => 'text-violet-600'],
                'interview_scheduled' => ['label' => 'Interview', 'color' => 'cyan', 'bg' => 'bg-cyan-500', 'light' => 'bg-cyan-50', 'text' => 'text-cyan-600'],
                'offer_issued' => ['label' => 'Offer', 'color' => 'emerald', 'bg' => 'bg-emerald-500', 'light' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
                'accepted_by_student' => ['label' => 'Accepted', 'color' => 'green', 'bg' => 'bg-green-500', 'light' => 'bg-green-50', 'text' => 'text-green-600'],
                'fees_paid' => ['label' => 'Fees Paid', 'color' => 'teal', 'bg' => 'bg-teal-500', 'light' => 'bg-teal-50', 'text' => 'text-teal-600'],
                'registered' => ['label' => 'Registered', 'color' => 'green', 'bg' => 'bg-green-600', 'light' => 'bg-green-50', 'text' => 'text-green-700'],
                'rejected' => ['label' => 'Rejected', 'color' => 'red', 'bg' => 'bg-red-500', 'light' => 'bg-red-50', 'text' => 'text-red-600'],
            ];
            $totalPipelineApps = array_sum($pipeline) ?: 1;
        @endphp

        {{-- Pipeline visual bar --}}
        <div class="flex rounded-full overflow-hidden h-3 mb-5 bg-slate-100">
            @foreach($stages as $key => $stage)
                @if($pipeline[$key] > 0)
                <div class="{{ $stage['bg'] }} transition-all duration-500" style="width: {{ ($pipeline[$key] / $totalPipelineApps) * 100 }}%" title="{{ $stage['label'] }}: {{ $pipeline[$key] }}"></div>
                @endif
            @endforeach
        </div>

        {{-- Stage cards --}}
        <div class="grid grid-cols-3 md:grid-cols-5 xl:grid-cols-9 gap-3">
            @foreach($stages as $key => $stage)
            <div class="text-center {{ $stage['light'] }} rounded-xl py-3 px-2 border border-transparent hover:border-slate-200 transition-all">
                <div class="text-lg font-extrabold {{ $stage['text'] }}">{{ $pipeline[$key] }}</div>
                <div class="text-[0.6rem] text-slate-500 font-semibold mt-0.5 leading-tight">{{ $stage['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Main Grid: Tables + Right Column --}}
<div class="grid grid-cols-1 xl:grid-cols-5 gap-6">

    {{-- Left Column: Tables (3/5 width) --}}
    <div class="xl:col-span-3 space-y-6">

        {{-- Recent Applications --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center">
                        <i class="bi bi-file-earmark-text text-blue-500 text-sm"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Recent Applications</h3>
                </div>
                <a href="{{ route('admin.applications') }}" class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 flex items-center gap-1 transition-colors">
                    View All <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            @if($statistics['recent_applications']->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="text-left px-5 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">App #</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Student</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400 hidden md:table-cell">College</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400 hidden lg:table-cell">Consultancy</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Status</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($statistics['recent_applications'] as $app)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.application.view', $app->id) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm transition-colors">
                                    {{ $app->application_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full bg-slate-100 flex items-center justify-center text-[0.6rem] font-bold text-slate-500">
                                        {{ strtoupper(substr($app->student->user->name ?? 'N', 0, 1)) }}
                                    </div>
                                    <span class="text-sm text-slate-700 font-medium">{{ Str::limit($app->student->user->name ?? 'N/A', 16) }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell">
                                <span class="text-sm text-slate-600 truncate max-w-[140px] block">{{ $app->college->name ?? 'N/A' }}</span>
                            </td>
                            <td class="px-4 py-3 hidden lg:table-cell">
                                <span class="text-sm text-slate-500 truncate max-w-[120px] block">{{ $app->consultancy->company_name ?? 'N/A' }}</span>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $statusStyles = [
                                        'submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'under_review' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'documents_requested' => 'bg-violet-50 text-violet-700 border-violet-200',
                                        'interview_scheduled' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                                        'offer_issued' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'accepted_by_student' => 'bg-green-50 text-green-700 border-green-200',
                                        'fees_paid' => 'bg-teal-50 text-teal-700 border-teal-200',
                                        'registered' => 'bg-green-50 text-green-800 border-green-200',
                                        'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                        'waitlisted' => 'bg-slate-50 text-slate-600 border-slate-200',
                                    ];
                                @endphp
                                <span class="inline-flex items-center gap-1.5 text-[0.68rem] font-semibold px-2.5 py-1 rounded-full border {{ $statusStyles[$app->status] ?? 'bg-slate-50 text-slate-600 border-slate-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $app->created_at->format('M d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="py-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-file-earmark-text text-slate-400 text-xl"></i>
                </div>
                <p class="text-sm font-semibold text-slate-600">No applications yet</p>
                <p class="text-xs text-slate-400 mt-1">Applications will appear here once submitted.</p>
            </div>
            @endif
        </div>

        {{-- Recent Admin Actions --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-orange-50 flex items-center justify-center">
                        <i class="bi bi-clock-history text-orange-500 text-sm"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Recent Admin Actions</h3>
                </div>
                <a href="{{ route('admin.audit-logs') }}" class="text-xs font-semibold text-indigo-500 hover:text-indigo-700 flex items-center gap-1 transition-colors">
                    All Logs <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            @if(isset($statistics['recent_actions']) && $statistics['recent_actions']->count())
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100">
                            <th class="text-left px-5 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Action</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Admin</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">Target</th>
                            <th class="text-left px-4 py-2.5 text-[0.68rem] font-bold uppercase tracking-wider text-slate-400">When</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($statistics['recent_actions'] as $action)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-5 py-3">
                                <span class="inline-flex items-center text-[0.68rem] font-semibold px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    {{ ucwords(str_replace('_', ' ', $action->action_type)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600 font-medium">{{ $action->admin->name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm text-slate-500">{{ class_basename($action->target_type ?? '') }} #{{ $action->target_id }}</td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $action->created_at->format('M d, H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="py-12 text-center">
                <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-clock-history text-slate-400 text-xl"></i>
                </div>
                <p class="text-sm font-semibold text-slate-600">No recent actions</p>
                <p class="text-xs text-slate-400 mt-1">Admin activity will be logged here.</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Right Column: Cards (2/5 width) --}}
    <div class="xl:col-span-2 space-y-6">

        {{-- Quick Actions --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-amber-50 flex items-center justify-center">
                    <i class="bi bi-lightning-fill text-amber-500 text-sm"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Quick Actions</h3>
            </div>
            <div class="p-4 space-y-2">
                <a href="{{ route('admin.verification-queue') }}" class="group flex items-center gap-3 px-4 py-3 rounded-xl bg-indigo-50 hover:bg-indigo-100 border border-indigo-100 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-indigo-500 flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                        <i class="bi bi-patch-check-fill text-white"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-indigo-800">Verification Queue</div>
                        <div class="text-[0.68rem] text-indigo-500">Review pending verifications</div>
                    </div>
                    @if($totalPending > 0)
                        <span class="bg-red-500 text-white text-[0.65rem] font-bold px-2 py-0.5 rounded-full">{{ $totalPending }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.consultancies') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-emerald-50 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="bi bi-building text-emerald-500"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-slate-700 group-hover:text-slate-900">Manage Consultancies</div>
                        <div class="text-[0.68rem] text-slate-400">View & manage all</div>
                    </div>
                    <i class="bi bi-chevron-right text-slate-300 group-hover:text-slate-500 text-sm transition-colors"></i>
                </a>
                <a href="{{ route('admin.colleges') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-teal-50 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="bi bi-mortarboard-fill text-teal-500"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-slate-700 group-hover:text-slate-900">Manage Colleges</div>
                        <div class="text-[0.68rem] text-slate-400">College management</div>
                    </div>
                    <i class="bi bi-chevron-right text-slate-300 group-hover:text-slate-500 text-sm transition-colors"></i>
                </a>
                <a href="{{ route('admin.applications') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="bi bi-file-earmark-text text-blue-500"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-slate-700 group-hover:text-slate-900">All Applications</div>
                        <div class="text-[0.68rem] text-slate-400">Application tracking</div>
                    </div>
                    <i class="bi bi-chevron-right text-slate-300 group-hover:text-slate-500 text-sm transition-colors"></i>
                </a>
                <a href="{{ route('admin.users') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-violet-50 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="bi bi-people-fill text-violet-500"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-slate-700 group-hover:text-slate-900">User Management</div>
                        <div class="text-[0.68rem] text-slate-400">Manage all users</div>
                    </div>
                    <i class="bi bi-chevron-right text-slate-300 group-hover:text-slate-500 text-sm transition-colors"></i>
                </a>
                <a href="{{ route('admin.audit-logs') }}" class="group flex items-center gap-3 px-4 py-2.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition-all">
                    <div class="w-9 h-9 rounded-lg bg-slate-100 flex items-center justify-center group-hover:scale-105 transition-transform">
                        <i class="bi bi-journal-text text-slate-500"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-slate-700 group-hover:text-slate-900">Audit Logs</div>
                        <div class="text-[0.68rem] text-slate-400">Activity history</div>
                    </div>
                    <i class="bi bi-chevron-right text-slate-300 group-hover:text-slate-500 text-sm transition-colors"></i>
                </a>
            </div>
        </div>

        {{-- Users by Role --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-indigo-50 flex items-center justify-center">
                    <i class="bi bi-pie-chart-fill text-indigo-500 text-sm"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Users by Role</h3>
            </div>
            <div class="p-5 space-y-4">
                @php
                    $roleConfig = [
                        'admin' => ['icon' => 'bi-shield-fill', 'iconClass' => 'text-indigo-500', 'barClass' => 'bg-indigo-500'],
                        'student' => ['icon' => 'bi-mortarboard-fill', 'iconClass' => 'text-blue-500', 'barClass' => 'bg-blue-500'],
                        'consultancy' => ['icon' => 'bi-building', 'iconClass' => 'text-emerald-500', 'barClass' => 'bg-emerald-500'],
                        'college' => ['icon' => 'bi-bank2', 'iconClass' => 'text-teal-500', 'barClass' => 'bg-teal-500'],
                    ];
                    $total = max($statistics['total_users'], 1);
                @endphp
                @foreach($statistics['users_by_role'] as $role => $count)
                @php $config = $roleConfig[$role] ?? ['icon' => 'bi-person', 'iconClass' => 'text-slate-500', 'barClass' => 'bg-slate-500']; @endphp
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <div class="flex items-center gap-2">
                            <i class="bi {{ $config['icon'] }} {{ $config['iconClass'] }} text-sm"></i>
                            <span class="text-sm font-medium text-slate-700">{{ ucfirst($role) }}</span>
                        </div>
                        <span class="text-sm font-bold text-slate-800">{{ number_format($count) }}</span>
                    </div>
                    <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="{{ $config['barClass'] }} h-full rounded-full transition-all duration-700" style="width: {{ round(($count / $total) * 100) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Verification Overview --}}
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-emerald-50 flex items-center justify-center">
                    <i class="bi bi-shield-check text-emerald-500 text-sm"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800">Verification Overview</h3>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="text-center p-4 bg-emerald-50 rounded-xl border border-emerald-100">
                        <div class="text-2xl font-extrabold text-emerald-700">{{ $statistics['verified']['consultancies'] }}</div>
                        <div class="text-[0.68rem] text-emerald-600 font-medium mt-1">Verified Consultancies</div>
                    </div>
                    <div class="text-center p-4 bg-teal-50 rounded-xl border border-teal-100">
                        <div class="text-2xl font-extrabold text-teal-700">{{ $statistics['verified']['colleges'] }}</div>
                        <div class="text-[0.68rem] text-teal-600 font-medium mt-1">Verified Colleges</div>
                    </div>
                    <div class="text-center p-4 bg-amber-50 rounded-xl border border-amber-100">
                        <div class="text-2xl font-extrabold text-amber-700">{{ ($statistics['pending_verifications']['consultancies'] ?? 0) + ($statistics['pending_verifications']['colleges'] ?? 0) }}</div>
                        <div class="text-[0.68rem] text-amber-600 font-medium mt-1">Pending Review</div>
                    </div>
                    <div class="text-center p-4 bg-red-50 rounded-xl border border-red-100">
                        <div class="text-2xl font-extrabold text-red-700">{{ ($statistics['suspended']['consultancies'] ?? 0) + ($statistics['suspended']['colleges'] ?? 0) }}</div>
                        <div class="text-[0.68rem] text-red-600 font-medium mt-1">Suspended</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection