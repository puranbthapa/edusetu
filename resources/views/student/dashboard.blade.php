@extends('layouts.student')

@section('title', 'Dashboard')
@section('subtitle', 'Welcome back, ' . $student->user->name)

@section('content')
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle-fill" style="font-size:1rem;"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill" style="font-size:1rem;"></i> {{ session('error') }}</div>
    @endif

    {{-- KPI Stats Row --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-journal-bookmark-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['total_applications'] }}</div>
                <div class="stat-label">Applications</div>
                <div class="stat-change neutral">
                    @if($statistics['applications_by_status']['submitted'] > 0)
                        {{ $statistics['applications_by_status']['submitted'] }} pending
                    @else
                        No pending
                    @endif
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-building-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $activeConsultancies->count() }}</div>
                <div class="stat-label">Active Consultancies</div>
                <div class="stat-change {{ $pendingRequests->count() > 0 ? 'up' : 'neutral' }}">
                    {{ $pendingRequests->count() }} pending request{{ $pendingRequests->count() !== 1 ? 's' : '' }}
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber"><i class="bi bi-file-earmark-text-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['documents_uploaded'] }}</div>
                <div class="stat-label">Documents</div>
                <div class="stat-change neutral">
                    {{ $documents->where('is_verified', true)->count() }} verified
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="bi bi-person-check-fill"></i></div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['profile_completion'] }}%</div>
                <div class="stat-label">Profile Completion</div>
                <div class="progress-bar" style="margin-top:0.4rem;">
                    <div class="progress-bar-fill" style="width:{{ $statistics['profile_completion'] }}%;background:{{ $statistics['profile_completion'] >= 80 ? 'var(--success)' : ($statistics['profile_completion'] >= 50 ? 'var(--warning)' : 'var(--danger)') }};"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Application Status Breakdown --}}
    @if($statistics['total_applications'] > 0)
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-header">
            <h3><i class="bi bi-funnel-fill" style="color:var(--primary);"></i> Application Pipeline</h3>
            <a href="{{ route('student.applications') }}" class="btn btn-ghost btn-sm">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="card-body">
            <div style="display:flex;gap:0.65rem;flex-wrap:wrap;">
                @php
                    $statusConfig = [
                        'submitted' => ['label' => 'Submitted', 'class' => 'badge-info', 'icon' => 'bi-send-fill', 'bg' => 'var(--info-light)', 'color' => 'var(--info)'],
                        'under_review' => ['label' => 'Under Review', 'class' => 'badge-warning', 'icon' => 'bi-search', 'bg' => 'var(--warning-light)', 'color' => 'var(--warning)'],
                        'documents_requested' => ['label' => 'Docs Requested', 'class' => 'badge-purple', 'icon' => 'bi-paperclip', 'bg' => 'var(--purple-light)', 'color' => 'var(--purple)'],
                        'interview_scheduled' => ['label' => 'Interview', 'class' => 'badge-primary', 'icon' => 'bi-calendar-event-fill', 'bg' => 'var(--primary-light)', 'color' => 'var(--primary)'],
                        'offer_issued' => ['label' => 'Offer Issued', 'class' => 'badge-success', 'icon' => 'bi-trophy-fill', 'bg' => 'var(--success-light)', 'color' => 'var(--success)'],
                        'accepted_by_student' => ['label' => 'Accepted', 'class' => 'badge-success', 'icon' => 'bi-check-circle-fill', 'bg' => 'var(--success-light)', 'color' => 'var(--success)'],
                        'rejected' => ['label' => 'Rejected', 'class' => 'badge-danger', 'icon' => 'bi-x-circle-fill', 'bg' => 'var(--danger-light)', 'color' => 'var(--danger)'],
                        'waitlisted' => ['label' => 'Waitlisted', 'class' => 'badge-secondary', 'icon' => 'bi-hourglass-split', 'bg' => 'var(--gray-100)', 'color' => 'var(--gray-600)'],
                        'fees_paid' => ['label' => 'Fees Paid', 'class' => 'badge-success', 'icon' => 'bi-cash-stack', 'bg' => 'var(--success-light)', 'color' => 'var(--success)'],
                        'registered' => ['label' => 'Registered', 'class' => 'badge-success', 'icon' => 'bi-mortarboard-fill', 'bg' => 'var(--success-light)', 'color' => 'var(--success)'],
                    ];
                    $allStatuses = $applications->groupBy('status');
                @endphp
                @foreach($allStatuses as $statusKey => $group)
                    @php $cfg = $statusConfig[$statusKey] ?? ['label' => ucfirst(str_replace('_',' ',$statusKey)), 'class' => 'badge-secondary', 'icon' => 'bi-circle', 'bg' => 'var(--gray-100)', 'color' => 'var(--gray-600)']; @endphp
                    <a href="{{ route('student.applications', ['status' => $statusKey]) }}" style="text-decoration:none;">
                        <div style="display:flex;align-items:center;gap:0.65rem;padding:0.75rem 1.15rem;background:{{ $cfg['bg'] }};border-radius:var(--radius-sm);border:1px solid rgba(0,0,0,0.04);min-width:150px;transition:all 0.2s;">
                            <div style="width:36px;height:36px;border-radius:var(--radius-xs);background:rgba(255,255,255,0.7);display:flex;align-items:center;justify-content:center;">
                                <i class="bi {{ $cfg['icon'] }}" style="font-size:1rem;color:{{ $cfg['color'] }};"></i>
                            </div>
                            <div>
                                <div style="font-size:1.15rem;font-weight:800;color:var(--gray-900);line-height:1.2;">{{ $group->count() }}</div>
                                <div style="font-size:0.7rem;color:var(--gray-500);font-weight:500;">{{ $cfg['label'] }}</div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <div class="grid-2-1">
        {{-- Left Column --}}
        <div>
            {{-- Recent Applications --}}
            <div class="card">
                <div class="card-header">
                    <h3><i class="bi bi-clock-history" style="color:var(--primary);"></i> Recent Applications</h3>
                    <a href="{{ route('student.applications') }}" class="btn btn-ghost btn-sm">View All <i class="bi bi-arrow-right"></i></a>
                </div>
                @if($recentApplications->count() > 0)
                <div class="card-body-flush">
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Course / College</th>
                                    <th>Consultancy</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentApplications as $app)
                                <tr>
                                    <td>
                                        <div style="font-weight:600;color:var(--gray-800);">{{ $app->course->name ?? 'N/A' }}</div>
                                        <div style="font-size:0.72rem;color:var(--gray-400);margin-top:0.1rem;">{{ $app->college->name ?? 'N/A' }}</div>
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--gray-600);">{{ $app->consultancy->company_name ?? 'N/A' }}</td>
                                    <td>
                                        @php $scfg = $statusConfig[$app->status] ?? ['label' => ucfirst(str_replace('_',' ',$app->status)), 'class' => 'badge-secondary']; @endphp
                                        <span class="badge badge-dot {{ $scfg['class'] }}">{{ $scfg['label'] }}</span>
                                    </td>
                                    <td style="font-size:0.76rem;color:var(--gray-400);font-weight:500;">{{ $app->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('student.application.view', $app->id) }}" class="btn btn-ghost btn-xs">
                                            View <i class="bi bi-chevron-right" style="font-size:0.65rem;"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                <div class="card-body">
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="bi bi-journal-x" style="color:var(--gray-300);"></i></div>
                        <h4>No Applications Yet</h4>
                        <p>Connect with a consultancy to start your application journey.</p>
                        <a href="{{ route('student.consultancies') }}" class="btn btn-primary btn-sm" style="margin-top:0.75rem;">
                            <i class="bi bi-building"></i> Browse Consultancies
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            {{-- Quick Actions --}}
            <div class="card">
                <div class="card-header"><h3><i class="bi bi-lightning-fill" style="color:var(--warning);"></i> Quick Actions</h3></div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:0.5rem;">
                    <a href="{{ route('student.profile') }}" class="btn btn-outline" style="justify-content:flex-start;gap:0.6rem;">
                        <i class="bi bi-person-fill" style="color:var(--primary);font-size:1rem;width:20px;text-align:center;"></i> Edit My Profile
                    </a>
                    <a href="{{ route('student.documents') }}" class="btn btn-outline" style="justify-content:flex-start;gap:0.6rem;">
                        <i class="bi bi-folder-fill" style="color:var(--warning);font-size:1rem;width:20px;text-align:center;"></i> Manage Documents
                    </a>
                    <a href="{{ route('student.consultancies') }}" class="btn btn-outline" style="justify-content:flex-start;gap:0.6rem;">
                        <i class="bi bi-building-fill" style="color:var(--success);font-size:1rem;width:20px;text-align:center;"></i> Browse Consultancies
                    </a>
                    <a href="{{ route('student.applications') }}" class="btn btn-outline" style="justify-content:flex-start;gap:0.6rem;">
                        <i class="bi bi-journal-bookmark-fill" style="color:var(--info);font-size:1rem;width:20px;text-align:center;"></i> Track Applications
                    </a>
                </div>
            </div>

            {{-- Consultancy Links --}}
            <div class="card">
                <div class="card-header">
                    <h3><i class="bi bi-people-fill" style="color:var(--success);"></i> My Consultancies</h3>
                    <a href="{{ route('student.consultancies') }}" class="btn btn-ghost btn-sm">Manage <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body" style="padding:0.75rem 1.35rem;">
                    @if($consultancyLinks->count() > 0)
                        @foreach($consultancyLinks as $link)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.65rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.65rem;">
                                <div style="width:34px;height:34px;border-radius:var(--radius-xs);background:var(--success-light);display:flex;align-items:center;justify-content:center;">
                                    <i class="bi bi-building" style="color:var(--success);font-size:0.85rem;"></i>
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:0.84rem;color:var(--gray-800);">{{ $link->consultancy->company_name ?? 'N/A' }}</div>
                                    <div style="font-size:0.7rem;color:var(--gray-400);font-weight:500;">Since {{ $link->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                            @if($link->status === 'accepted')
                                <span class="badge badge-success">Active</span>
                            @elseif($link->status === 'pending')
                                <span class="badge badge-warning">Pending</span>
                            @else
                                <span class="badge badge-danger">{{ ucfirst($link->status) }}</span>
                            @endif
                        </div>
                        @endforeach
                    @else
                        <div class="empty-state" style="padding:1.5rem 0;">
                            <div class="empty-state-icon"><i class="bi bi-buildings" style="color:var(--gray-300);"></i></div>
                            <h4>No Consultancy Yet</h4>
                            <p>Connect with a consultancy to get started.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Documents Summary --}}
            <div class="card">
                <div class="card-header">
                    <h3><i class="bi bi-folder2-open" style="color:var(--warning);"></i> Documents</h3>
                    <a href="{{ route('student.documents') }}" class="btn btn-ghost btn-sm">Manage <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="card-body" style="padding:0.75rem 1.35rem;">
                    @if($documents->count() > 0)
                        @foreach($documents->take(4) as $doc)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.55rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.6rem;">
                                <div style="width:32px;height:32px;border-radius:var(--radius-xs);display:flex;align-items:center;justify-content:center;{{ in_array($doc->file_type, ['pdf']) ? 'background:#fef2f2;' : 'background:#eff6ff;' }}">
                                    <i class="bi {{ in_array($doc->file_type, ['pdf']) ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-image-fill' }}" style="font-size:0.9rem;{{ in_array($doc->file_type, ['pdf']) ? 'color:var(--danger);' : 'color:var(--info);' }}"></i>
                                </div>
                                <div>
                                    <div style="font-weight:600;font-size:0.82rem;color:var(--gray-800);">{{ ucfirst(str_replace('_',' ',$doc->document_type)) }}</div>
                                    <div style="font-size:0.68rem;color:var(--gray-400);font-weight:500;">{{ $doc->file_name }}</div>
                                </div>
                            </div>
                            @if($doc->is_verified)
                                <span class="badge badge-success"><i class="bi bi-check-lg"></i> Verified</span>
                            @else
                                <span class="badge badge-warning"><i class="bi bi-clock"></i> Pending</span>
                            @endif
                        </div>
                        @endforeach
                        @if($documents->count() > 4)
                            <div style="text-align:center;padding-top:0.5rem;">
                                <a href="{{ route('student.documents') }}" class="btn btn-ghost btn-xs">+{{ $documents->count() - 4 }} more documents</a>
                            </div>
                        @endif
                    @else
                        <div class="empty-state" style="padding:1.5rem 0;">
                            <div class="empty-state-icon"><i class="bi bi-file-earmark-x" style="color:var(--gray-300);"></i></div>
                            <h4>No Documents</h4>
                            <p>Upload your documents to keep them ready.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Profile Completeness --}}
            @if($statistics['profile_completion'] < 100)
            <div class="card" style="border-left:3px solid var(--warning);background:linear-gradient(135deg,#fffbeb 0%,#fff 100%);">
                <div class="card-body">
                    <div style="display:flex;align-items:center;gap:0.6rem;margin-bottom:0.5rem;">
                        <div style="width:32px;height:32px;border-radius:var(--radius-xs);background:var(--warning-light);display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-exclamation-triangle-fill" style="color:var(--warning);font-size:0.9rem;"></i>
                        </div>
                        <div style="font-weight:700;font-size:0.88rem;color:var(--gray-800);">Complete Your Profile</div>
                    </div>
                    <p style="font-size:0.8rem;color:var(--gray-500);margin-bottom:0.75rem;">
                        Your profile is {{ $statistics['profile_completion'] }}% complete. Complete it to improve your application chances.
                    </p>
                    <div class="progress-bar" style="margin-bottom:0.85rem;">
                        <div class="progress-bar-fill" style="width:{{ $statistics['profile_completion'] }}%;background:var(--warning);"></div>
                    </div>
                    <a href="{{ route('student.profile') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-pencil-square"></i> Complete Profile
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
