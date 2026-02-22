@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('subtitle', 'Platform overview and system health')

@section('content')

{{-- Top KPI Row --}}
<div class="stats-row" style="grid-template-columns: repeat(6, 1fr);">
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--primary-light); color: var(--primary);">👥</div>
        <div>
            <div class="stat-value">{{ $statistics['total_users'] }}</div>
            <div class="stat-label">Total Users</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--info-light); color: var(--info);">🎓</div>
        <div>
            <div class="stat-value">{{ $statistics['total_students'] }}</div>
            <div class="stat-label">Students</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--success-light); color: var(--success);">🏢</div>
        <div>
            <div class="stat-value">{{ $statistics['verified']['consultancies'] }}</div>
            <div class="stat-label">Verified Consultancies</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--teal-light); color: var(--teal);">🏛️</div>
        <div>
            <div class="stat-value">{{ $statistics['verified']['colleges'] }}</div>
            <div class="stat-label">Verified Colleges</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--purple-light); color: var(--purple);">📋</div>
        <div>
            <div class="stat-value">{{ $statistics['total_applications'] }}</div>
            <div class="stat-label">Total Applications</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--warning-light); color: var(--warning);">⏳</div>
        <div>
            <div class="stat-value">{{ ($statistics['pending_verifications']['consultancies'] ?? 0) + ($statistics['pending_verifications']['colleges'] ?? 0) }}</div>
            <div class="stat-label">Pending Verifications</div>
        </div>
    </div>
</div>

{{-- Pending Verifications Alert --}}
@php $totalPending = ($statistics['pending_verifications']['consultancies'] ?? 0) + ($statistics['pending_verifications']['colleges'] ?? 0); @endphp
@if($totalPending > 0)
<div class="alert alert-warning" style="display: flex; align-items: center; justify-content: space-between;">
    <div>
        <strong>⚠️ {{ $totalPending }} pending verification{{ $totalPending > 1 ? 's' : '' }}:</strong>
        {{ $statistics['pending_verifications']['consultancies'] ?? 0 }} consultanc{{ ($statistics['pending_verifications']['consultancies'] ?? 0) === 1 ? 'y' : 'ies' }},
        {{ $statistics['pending_verifications']['colleges'] ?? 0 }} college{{ ($statistics['pending_verifications']['colleges'] ?? 0) === 1 ? '' : 's' }}
    </div>
    <a href="{{ route('admin.verification-queue') }}" class="btn btn-warning btn-sm">Review Now →</a>
</div>
@endif

{{-- Application Pipeline --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">📊 Application Pipeline</h3>
        <a href="{{ route('admin.applications') }}" style="font-size: 0.78rem; color: var(--primary);">View All →</a>
    </div>
    <div class="card-body" style="padding: 1rem 1.25rem;">
        <div style="display: flex; gap: 0; flex-wrap: wrap;">
            @php
                $pipeline = $statistics['app_pipeline'];
                $stages = [
                    'submitted' => ['label' => 'Submitted', 'color' => '#3b82f6'],
                    'under_review' => ['label' => 'Review', 'color' => '#f59e0b'],
                    'documents_requested' => ['label' => 'Docs Req.', 'color' => '#8b5cf6'],
                    'interview_scheduled' => ['label' => 'Interview', 'color' => '#06b6d4'],
                    'offer_issued' => ['label' => 'Offer', 'color' => '#10b981'],
                    'accepted_by_student' => ['label' => 'Accepted', 'color' => '#059669'],
                    'fees_paid' => ['label' => 'Fees Paid', 'color' => '#14b8a6'],
                    'registered' => ['label' => 'Registered', 'color' => '#047857'],
                    'rejected' => ['label' => 'Rejected', 'color' => '#ef4444'],
                ];
                $maxCount = max(array_values($pipeline)) ?: 1;
            @endphp
            @foreach($stages as $key => $stage)
            <div style="flex: 1; min-width: 80px; text-align: center; padding: 0.5rem 0.25rem; {{ $pipeline[$key] > 0 ? 'background: ' . $stage['color'] . '10;' : '' }} {{ $loop->first ? 'border-radius: var(--radius-sm) 0 0 var(--radius-sm);' : '' }} {{ $loop->last ? 'border-radius: 0 var(--radius-sm) var(--radius-sm) 0;' : '' }}">
                <div style="font-size: 1.25rem; font-weight: 800; color: {{ $stage['color'] }};">{{ $pipeline[$key] }}</div>
                <div style="font-size: 0.65rem; color: var(--gray-500); font-weight: 600;">{{ $stage['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<div class="grid-3-2">
    {{-- Left: Recent Applications --}}
    <div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📋 Recent Applications</h3>
                <a href="{{ route('admin.applications') }}" style="font-size: 0.78rem; color: var(--primary);">View All →</a>
            </div>
            <div class="card-body" style="padding: 0;">
                @if($statistics['recent_applications']->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>App #</th>
                            <th>Student</th>
                            <th>College</th>
                            <th>Consultancy</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($statistics['recent_applications'] as $app)
                        <tr>
                            <td>
                                <a href="{{ route('admin.application.view', $app->id) }}" style="font-weight: 600; color: var(--primary); text-decoration: none;">
                                    {{ $app->application_number }}
                                </a>
                            </td>
                            <td>{{ $app->student->user->name ?? 'N/A' }}</td>
                            <td style="max-width: 120px;" class="truncate">{{ $app->college->name ?? 'N/A' }}</td>
                            <td style="max-width: 120px;" class="truncate">{{ $app->consultancy->company_name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $sc = ['submitted'=>'info','under_review'=>'warning','documents_requested'=>'purple','interview_scheduled'=>'info','offer_issued'=>'success','accepted_by_student'=>'success','fees_paid'=>'teal','registered'=>'success','rejected'=>'danger','waitlisted'=>'secondary'];
                                @endphp
                                <span class="badge badge-{{ $sc[$app->status] ?? 'secondary' }} badge-dot">{{ ucwords(str_replace('_',' ',$app->status)) }}</span>
                            </td>
                            <td style="font-size: 0.75rem; color: var(--gray-400);">{{ $app->created_at->format('M d') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <h4>No applications yet</h4>
                </div>
                @endif
            </div>
        </div>

        {{-- Recent Admin Actions --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🔧 Recent Admin Actions</h3>
                <a href="{{ route('admin.audit-logs') }}" style="font-size: 0.78rem; color: var(--primary);">All Logs →</a>
            </div>
            <div class="card-body" style="padding: 0;">
                @if(isset($statistics['recent_actions']) && $statistics['recent_actions']->count())
                <table class="table">
                    <thead>
                        <tr><th>Action</th><th>Admin</th><th>Target</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        @foreach($statistics['recent_actions'] as $action)
                        <tr>
                            <td><span class="badge badge-primary">{{ ucwords(str_replace('_', ' ', $action->action_type)) }}</span></td>
                            <td>{{ $action->admin->name ?? 'N/A' }}</td>
                            <td>{{ class_basename($action->target_type ?? '') }} #{{ $action->target_id }}</td>
                            <td style="font-size: 0.75rem; color: var(--gray-400);">{{ $action->created_at->format('M d, H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <div class="empty-state-icon">🔧</div>
                    <h4>No recent actions</h4>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Right: Quick Cards --}}
    <div>
        {{-- Quick Actions --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">⚡ Quick Actions</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="{{ route('admin.verification-queue') }}" class="btn btn-primary" style="justify-content: center;">
                        ✅ Verification Queue
                        @if($totalPending > 0)
                            <span class="badge-count" style="margin-left: 0.5rem;">{{ $totalPending }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.consultancies') }}" class="btn btn-outline" style="justify-content: center;">🏢 Manage Consultancies</a>
                    <a href="{{ route('admin.colleges') }}" class="btn btn-outline" style="justify-content: center;">🏛️ Manage Colleges</a>
                    <a href="{{ route('admin.applications') }}" class="btn btn-outline" style="justify-content: center;">📋 All Applications</a>
                    <a href="{{ route('admin.users') }}" class="btn btn-outline" style="justify-content: center;">👥 User Management</a>
                    <a href="{{ route('admin.audit-logs') }}" class="btn btn-outline" style="justify-content: center;">📜 Audit Logs</a>
                </div>
            </div>
        </div>

        {{-- Users by Role --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">👥 Users by Role</h3>
            </div>
            <div class="card-body">
                @php
                    $roleIcons = ['admin' => '🛡️', 'student' => '🎓', 'consultancy' => '🏢', 'college' => '🏛️'];
                    $roleColors = ['admin' => '#6366f1', 'student' => '#3b82f6', 'consultancy' => '#10b981', 'college' => '#14b8a6'];
                    $total = max($statistics['total_users'], 1);
                @endphp
                @foreach($statistics['users_by_role'] as $role => $count)
                <div style="margin-bottom: 0.75rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.25rem;">
                        <span style="font-size: 0.82rem; font-weight: 500; color: var(--gray-700);">{{ $roleIcons[$role] ?? '' }} {{ ucfirst($role) }}</span>
                        <span style="font-size: 0.82rem; font-weight: 700; color: var(--gray-800);">{{ $count }}</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-bar-fill" style="width: {{ round(($count / $total) * 100) }}%; background: {{ ['admin' => '#6366f1', 'student' => '#3b82f6', 'consultancy' => '#10b981', 'college' => '#14b8a6'][$role] ?? '#94a3b8' }};"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Verification Status --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🔐 Verification Overview</h3>
            </div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                    <div style="text-align: center; padding: 0.75rem; background: var(--success-light); border-radius: var(--radius-md);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: #065f46;">{{ $statistics['verified']['consultancies'] }}</div>
                        <div style="font-size: 0.68rem; color: #065f46; font-weight: 500;">Verified Consultancies</div>
                    </div>
                    <div style="text-align: center; padding: 0.75rem; background: var(--teal-light); border-radius: var(--radius-md);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: #0f766e;">{{ $statistics['verified']['colleges'] }}</div>
                        <div style="font-size: 0.68rem; color: #0f766e; font-weight: 500;">Verified Colleges</div>
                    </div>
                    <div style="text-align: center; padding: 0.75rem; background: var(--warning-light); border-radius: var(--radius-md);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: #92400e;">{{ ($statistics['pending_verifications']['consultancies'] ?? 0) + ($statistics['pending_verifications']['colleges'] ?? 0) }}</div>
                        <div style="font-size: 0.68rem; color: #92400e; font-weight: 500;">Pending</div>
                    </div>
                    <div style="text-align: center; padding: 0.75rem; background: var(--danger-light); border-radius: var(--radius-md);">
                        <div style="font-size: 1.5rem; font-weight: 800; color: #991b1b;">{{ ($statistics['suspended']['consultancies'] ?? 0) + ($statistics['suspended']['colleges'] ?? 0) }}</div>
                        <div style="font-size: 0.68rem; color: #991b1b; font-weight: 500;">Suspended</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
