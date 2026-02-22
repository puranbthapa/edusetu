@extends('layouts.student')

@section('title', 'Dashboard')
@section('subtitle', 'Welcome back, ' . $student->user->name)

@section('content')
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- KPI Stats Row --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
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
            <div class="stat-icon green">🏢</div>
            <div class="stat-info">
                <div class="stat-value">{{ $activeConsultancies->count() }}</div>
                <div class="stat-label">Active Consultancies</div>
                <div class="stat-change {{ $pendingRequests->count() > 0 ? 'up' : 'neutral' }}">
                    {{ $pendingRequests->count() }} pending request{{ $pendingRequests->count() !== 1 ? 's' : '' }}
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">📄</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['documents_uploaded'] }}</div>
                <div class="stat-label">Documents</div>
                <div class="stat-change neutral">
                    {{ $documents->where('is_verified', true)->count() }} verified
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">👤</div>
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
            <h3>Application Pipeline</h3>
            <a href="{{ route('student.applications') }}" class="btn btn-ghost btn-sm">View All →</a>
        </div>
        <div class="card-body">
            <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                @php
                    $statusConfig = [
                        'submitted' => ['label' => 'Submitted', 'class' => 'badge-info', 'icon' => '📨'],
                        'under_review' => ['label' => 'Under Review', 'class' => 'badge-warning', 'icon' => '🔍'],
                        'documents_requested' => ['label' => 'Docs Requested', 'class' => 'badge-purple', 'icon' => '📎'],
                        'interview_scheduled' => ['label' => 'Interview', 'class' => 'badge-primary', 'icon' => '🗓️'],
                        'offer_issued' => ['label' => 'Offer Issued', 'class' => 'badge-success', 'icon' => '🎉'],
                        'accepted_by_student' => ['label' => 'Accepted', 'class' => 'badge-success', 'icon' => '✅'],
                        'rejected' => ['label' => 'Rejected', 'class' => 'badge-danger', 'icon' => '✗'],
                        'waitlisted' => ['label' => 'Waitlisted', 'class' => 'badge-secondary', 'icon' => '⏳'],
                        'fees_paid' => ['label' => 'Fees Paid', 'class' => 'badge-success', 'icon' => '💰'],
                        'registered' => ['label' => 'Registered', 'class' => 'badge-success', 'icon' => '🎓'],
                    ];
                    $allStatuses = $applications->groupBy('status');
                @endphp
                @foreach($allStatuses as $statusKey => $group)
                    @php $cfg = $statusConfig[$statusKey] ?? ['label' => ucfirst(str_replace('_',' ',$statusKey)), 'class' => 'badge-secondary', 'icon' => '•']; @endphp
                    <a href="{{ route('student.applications', ['status' => $statusKey]) }}" style="text-decoration:none;">
                        <div style="display:flex;align-items:center;gap:0.5rem;padding:0.6rem 1rem;background:var(--gray-50);border-radius:var(--radius-sm);border:1px solid var(--gray-200);min-width:140px;">
                            <span style="font-size:1.2rem;">{{ $cfg['icon'] }}</span>
                            <div>
                                <div style="font-size:1.1rem;font-weight:800;color:var(--gray-900);">{{ $group->count() }}</div>
                                <div style="font-size:0.72rem;color:var(--gray-500);">{{ $cfg['label'] }}</div>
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
                    <h3>Recent Applications</h3>
                    <a href="{{ route('student.applications') }}" class="btn btn-ghost btn-sm">View All →</a>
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
                                        <div style="font-size:0.75rem;color:var(--gray-400);">{{ $app->college->name ?? 'N/A' }}</div>
                                    </td>
                                    <td style="font-size:0.82rem;">{{ $app->consultancy->company_name ?? 'N/A' }}</td>
                                    <td>
                                        @php $scfg = $statusConfig[$app->status] ?? ['label' => ucfirst(str_replace('_',' ',$app->status)), 'class' => 'badge-secondary']; @endphp
                                        <span class="badge badge-dot {{ $scfg['class'] }}">{{ $scfg['label'] }}</span>
                                    </td>
                                    <td style="font-size:0.78rem;color:var(--gray-400);">{{ $app->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('student.application.view', $app->id) }}" class="btn btn-ghost btn-xs">View</a>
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
                        <div class="empty-state-icon">📋</div>
                        <h4>No Applications Yet</h4>
                        <p>Connect with a consultancy to start your application journey.</p>
                        <a href="{{ route('student.consultancies') }}" class="btn btn-primary btn-sm" style="margin-top:0.75rem;">Browse Consultancies</a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Right Column --}}
        <div>
            {{-- Quick Actions --}}
            <div class="card">
                <div class="card-header"><h3>Quick Actions</h3></div>
                <div class="card-body" style="display:flex;flex-direction:column;gap:0.5rem;">
                    <a href="{{ route('student.profile') }}" class="btn btn-outline" style="justify-content:flex-start;">
                        <span>👤</span> Edit My Profile
                    </a>
                    <a href="{{ route('student.documents') }}" class="btn btn-outline" style="justify-content:flex-start;">
                        <span>📄</span> Manage Documents
                    </a>
                    <a href="{{ route('student.consultancies') }}" class="btn btn-outline" style="justify-content:flex-start;">
                        <span>🏢</span> Browse Consultancies
                    </a>
                    <a href="{{ route('student.applications') }}" class="btn btn-outline" style="justify-content:flex-start;">
                        <span>📋</span> Track Applications
                    </a>
                </div>
            </div>

            {{-- Consultancy Links --}}
            <div class="card">
                <div class="card-header">
                    <h3>My Consultancies</h3>
                    <a href="{{ route('student.consultancies') }}" class="btn btn-ghost btn-sm">Manage →</a>
                </div>
                <div class="card-body" style="padding:0.75rem 1.25rem;">
                    @if($consultancyLinks->count() > 0)
                        @foreach($consultancyLinks as $link)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.6rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                            <div>
                                <div style="font-weight:600;font-size:0.84rem;color:var(--gray-800);">{{ $link->consultancy->company_name ?? 'N/A' }}</div>
                                <div style="font-size:0.72rem;color:var(--gray-400);">Since {{ $link->created_at->format('M d, Y') }}</div>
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
                            <div class="empty-state-icon">🏢</div>
                            <h4>No Consultancy Yet</h4>
                            <p>Connect with a consultancy to get started.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Documents Summary --}}
            <div class="card">
                <div class="card-header">
                    <h3>Documents</h3>
                    <a href="{{ route('student.documents') }}" class="btn btn-ghost btn-sm">Manage →</a>
                </div>
                <div class="card-body" style="padding:0.75rem 1.25rem;">
                    @if($documents->count() > 0)
                        @foreach($documents->take(4) as $doc)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.5rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.5rem;">
                                <span style="font-size:1rem;">{{ in_array($doc->file_type, ['pdf']) ? '📕' : '🖼️' }}</span>
                                <div>
                                    <div style="font-weight:500;font-size:0.82rem;color:var(--gray-800);">{{ ucfirst(str_replace('_',' ',$doc->document_type)) }}</div>
                                    <div style="font-size:0.7rem;color:var(--gray-400);">{{ $doc->file_name }}</div>
                                </div>
                            </div>
                            @if($doc->is_verified)
                                <span class="badge badge-success">Verified</span>
                            @else
                                <span class="badge badge-warning">Pending</span>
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
                            <div class="empty-state-icon">📄</div>
                            <h4>No Documents</h4>
                            <p>Upload your documents to keep them ready.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Profile Completeness --}}
            @if($statistics['profile_completion'] < 100)
            <div class="card" style="border-left:3px solid var(--warning);">
                <div class="card-body">
                    <div style="display:flex;align-items:center;gap:0.5rem;margin-bottom:0.5rem;">
                        <span style="font-size:1.1rem;">⚠️</span>
                        <div style="font-weight:700;font-size:0.88rem;color:var(--gray-800);">Complete Your Profile</div>
                    </div>
                    <p style="font-size:0.8rem;color:var(--gray-500);margin-bottom:0.75rem;">
                        Your profile is {{ $statistics['profile_completion'] }}% complete. Complete it to improve your application chances.
                    </p>
                    <a href="{{ route('student.profile') }}" class="btn btn-primary btn-sm">Complete Profile →</a>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
