@extends('layouts.student')

@section('title', 'My Applications')
@section('subtitle', 'Track all your college applications')

@section('content')
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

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
    @endphp

    {{-- Stats Row --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <div class="stat-value">{{ $applications->count() }}</div>
                <div class="stat-label">{{ $status ? ucfirst(str_replace('_',' ', $status)) : 'Total' }} Applications</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">🎉</div>
            <div class="stat-info">
                <div class="stat-value">{{ $applications->whereIn('status', ['offer_issued','accepted_by_student','fees_paid','registered'])->count() }}</div>
                <div class="stat-label">Offers / Accepted</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">🔍</div>
            <div class="stat-info">
                <div class="stat-value">{{ $applications->whereIn('status', ['submitted','under_review','documents_requested','interview_scheduled'])->count() }}</div>
                <div class="stat-label">In Progress</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">✗</div>
            <div class="stat-info">
                <div class="stat-value">{{ $applications->where('status', 'rejected')->count() }}</div>
                <div class="stat-label">Rejected</div>
            </div>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div class="card" style="margin-bottom:1.25rem;">
        <div class="card-body" style="padding:0.75rem 1.25rem;">
            <div class="pill-tabs">
                <a href="{{ route('student.applications') }}" class="pill-tab {{ !$status ? 'active' : '' }}">All</a>
                <a href="{{ route('student.applications', ['status' => 'submitted']) }}" class="pill-tab {{ $status === 'submitted' ? 'active' : '' }}">Submitted</a>
                <a href="{{ route('student.applications', ['status' => 'under_review']) }}" class="pill-tab {{ $status === 'under_review' ? 'active' : '' }}">Under Review</a>
                <a href="{{ route('student.applications', ['status' => 'documents_requested']) }}" class="pill-tab {{ $status === 'documents_requested' ? 'active' : '' }}">Docs Requested</a>
                <a href="{{ route('student.applications', ['status' => 'interview_scheduled']) }}" class="pill-tab {{ $status === 'interview_scheduled' ? 'active' : '' }}">Interview</a>
                <a href="{{ route('student.applications', ['status' => 'offer_issued']) }}" class="pill-tab {{ $status === 'offer_issued' ? 'active' : '' }}">Offer Issued</a>
                <a href="{{ route('student.applications', ['status' => 'accepted_by_student']) }}" class="pill-tab {{ $status === 'accepted_by_student' ? 'active' : '' }}">Accepted</a>
                <a href="{{ route('student.applications', ['status' => 'rejected']) }}" class="pill-tab {{ $status === 'rejected' ? 'active' : '' }}">Rejected</a>
            </div>
        </div>
    </div>

    {{-- Applications Table --}}
    <div class="card">
        <div class="card-header">
            <h3>
                @if($status)
                    {{ $statusConfig[$status]['label'] ?? ucfirst(str_replace('_',' ',$status)) }} Applications
                @else
                    All Applications
                @endif
            </h3>
        </div>
        @if($applications->count() > 0)
        <div class="card-body-flush">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>App #</th>
                            <th>Course / College</th>
                            <th>Consultancy</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th>Last Updated</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $app)
                        <tr>
                            <td>
                                <span style="font-weight:600;font-size:0.82rem;color:var(--primary);">{{ $app->application_number ?? '#' . $app->id }}</span>
                            </td>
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
                            <td style="font-size:0.78rem;color:var(--gray-400);">{{ $app->updated_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('student.application.view', $app->id) }}" class="btn btn-ghost btn-xs">View Details</a>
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
                <h4>No Applications Found</h4>
                @if($status)
                    <p>No applications with status "{{ str_replace('_',' ',$status) }}".</p>
                    <a href="{{ route('student.applications') }}" class="btn btn-outline btn-sm" style="margin-top:0.75rem;">View All Applications</a>
                @else
                    <p>Your consultancy will submit applications on your behalf.</p>
                    <a href="{{ route('student.consultancies') }}" class="btn btn-primary btn-sm" style="margin-top:0.75rem;">Browse Consultancies</a>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- Info Card --}}
    <div class="card" style="border-left:3px solid var(--info);margin-top:0.5rem;">
        <div class="card-body" style="display:flex;align-items:center;gap:0.75rem;">
            <span style="font-size:1.3rem;">ℹ️</span>
            <div>
                <div style="font-weight:600;font-size:0.85rem;color:var(--gray-800);">How Applications Work</div>
                <div style="font-size:0.8rem;color:var(--gray-500);">
                    Applications are submitted through your linked consultancy. They manage the submission process and keep you updated on the status. Click "View Details" on any application to see its full history.
                </div>
            </div>
        </div>
    </div>
@endsection
