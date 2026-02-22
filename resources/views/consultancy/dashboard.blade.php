@extends('layouts.consultancy')

@section('title', 'Dashboard')
@section('subtitle', 'Welcome back, ' . $consultancy->company_name)

@section('content')
    {{-- KPI Cards --}}
    <div class="stats-row">
        <div class="stat-card emerald">
            <div class="stat-icon emerald">👥</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['total_students'] ?? 0 }}</div>
                <div class="stat-label">Active Students</div>
            </div>
        </div>
        <div class="stat-card amber">
            <div class="stat-icon amber">📨</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['pending_requests'] ?? 0 }}</div>
                <div class="stat-label">Pending Requests</div>
                @if(($statistics['pending_requests'] ?? 0) > 0)
                    <div class="stat-sub" style="color:var(--warning);">Needs attention</div>
                @endif
            </div>
        </div>
        <div class="stat-card blue">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['total_applications'] ?? 0 }}</div>
                <div class="stat-label">Total Applications</div>
            </div>
        </div>
        <div class="stat-card purple">
            <div class="stat-icon purple">🎓</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['offers_received'] ?? 0 }}</div>
                <div class="stat-label">Offers Received</div>
            </div>
        </div>
        <div class="stat-card teal">
            <div class="stat-icon teal">📈</div>
            <div class="stat-info">
                <div class="stat-value">{{ $successRate }}%</div>
                <div class="stat-label">Success Rate</div>
            </div>
        </div>
    </div>

    {{-- Application Pipeline --}}
    @if($statistics['total_applications'] > 0)
    <div class="card">
        <div class="card-header">
            <h3>Application Pipeline</h3>
            <a href="{{ route('consultancy.applications') }}" class="btn btn-sm btn-outline">View All</a>
        </div>
        <div class="card-body">
            <div class="pipeline">
                @php
                    $stages = [
                        ['key' => 'submitted', 'label' => 'Submitted'],
                        ['key' => 'under_review', 'label' => 'Review'],
                        ['key' => 'documents_requested', 'label' => 'Docs Req.'],
                        ['key' => 'interview_scheduled', 'label' => 'Interview'],
                        ['key' => 'offer_issued', 'label' => 'Offer'],
                        ['key' => 'accepted_by_student', 'label' => 'Accepted'],
                        ['key' => 'fees_paid', 'label' => 'Fees Paid'],
                        ['key' => 'registered', 'label' => 'Enrolled'],
                    ];
                @endphp
                @foreach($stages as $stage)
                    <div class="pipeline-stage {{ $pipeline[$stage['key']] > 0 ? 'filled' : '' }}">
                        <span class="pipeline-count">{{ $pipeline[$stage['key']] }}</span>
                        {{ $stage['label'] }}
                    </div>
                @endforeach
                @if($pipeline['rejected'] > 0)
                    <div class="pipeline-stage" style="background:var(--danger-light);color:var(--danger);">
                        <span class="pipeline-count">{{ $pipeline['rejected'] }}</span>
                        Rejected
                    </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <div class="grid-3-2">
        {{-- Left: Recent Applications --}}
        <div>
            {{-- Pending Requests Alert --}}
            @if($pendingRequests->count() > 0)
            <div class="card" style="border-left: 3px solid var(--warning);">
                <div class="card-header">
                    <h3>
                        <span style="color:var(--warning);">📨</span>
                        Pending Student Requests ({{ $pendingRequests->count() }})
                    </h3>
                    <a href="{{ route('consultancy.student-requests') }}" class="btn btn-sm btn-warning">Review All</a>
                </div>
                <div class="card-body-flush">
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingRequests->take(5) as $req)
                                <tr>
                                    <td>
                                        <div class="fw-600">{{ $req->student->user->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-muted">{{ $req->student->user->email ?? '' }}</div>
                                    </td>
                                    <td class="text-sm text-muted" style="max-width:160px;">
                                        <span class="truncate" style="display:block;">{{ $req->student_message ?? '—' }}</span>
                                    </td>
                                    <td class="text-sm text-muted">{{ $req->created_at->format('M d') }}</td>
                                    <td>
                                        <div style="display:flex;gap:0.3rem;">
                                            <a href="{{ route('consultancy.student.profile', $req->student->id) }}" class="btn btn-xs btn-outline-primary">Review</a>
                                            <form method="POST" action="{{ route('consultancy.student-requests.respond', $req->id) }}" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="status" value="accepted">
                                                <button class="btn btn-xs btn-success">✓</button>
                                            </form>
                                            <form method="POST" action="{{ route('consultancy.student-requests.respond', $req->id) }}" style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-xs btn-danger" onclick="return confirm('Reject?')">✗</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            {{-- Recent Applications --}}
            <div class="card">
                <div class="card-header">
                    <h3>Recent Applications</h3>
                    <a href="{{ route('consultancy.applications') }}" class="btn btn-sm btn-outline">View All</a>
                </div>
                @if($recentApplications->isEmpty())
                    <div class="card-body">
                        <div class="empty-state">
                            <div class="empty-state-icon">📋</div>
                            <h4>No Applications Yet</h4>
                            <p>Submit applications for your students to get started.</p>
                            <a href="{{ route('consultancy.students') }}" class="btn btn-primary mt-2">View Students</a>
                        </div>
                    </div>
                @else
                    <div class="card-body-flush">
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>App #</th>
                                        <th>Student</th>
                                        <th>College / Course</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentApplications as $app)
                                    @php
                                        $statusMap = [
                                            'submitted' => 'badge-info',
                                            'under_review' => 'badge-warning',
                                            'documents_requested' => 'badge-warning',
                                            'interview_scheduled' => 'badge-purple',
                                            'offer_issued' => 'badge-success',
                                            'accepted_by_student' => 'badge-success',
                                            'fees_paid' => 'badge-success',
                                            'registered' => 'badge-teal',
                                            'rejected' => 'badge-danger',
                                            'waitlisted' => 'badge-secondary',
                                        ];
                                    @endphp
                                    <tr>
                                        <td class="fw-600" style="color:var(--primary);">{{ $app->application_number ?? '#' . $app->id }}</td>
                                        <td>
                                            <div class="fw-600">{{ $app->student->user->name ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            <div class="fw-600 text-sm">{{ $app->course->name ?? 'N/A' }}</div>
                                            <div class="text-xs text-muted">{{ $app->college->name ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge badge-dot {{ $statusMap[$app->status] ?? 'badge-secondary' }}">
                                                {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                            </span>
                                        </td>
                                        <td class="text-sm text-muted">{{ $app->created_at->format('M d') }}</td>
                                        <td>
                                            <a href="{{ route('consultancy.application.view', $app->id) }}" class="btn btn-xs btn-ghost">View →</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Right Column: Quick Actions & Student List --}}
        <div>
            {{-- Quick Actions --}}
            <div class="card">
                <div class="card-header">
                    <h3>Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:0.6rem;">
                        <a href="{{ route('consultancy.student-requests') }}" class="btn btn-primary" style="justify-content:space-between;width:100%;">
                            <span>📨 Student Requests</span>
                            @if(($statistics['pending_requests'] ?? 0) > 0)
                                <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;font-size:0.7rem;">{{ $statistics['pending_requests'] }}</span>
                            @endif
                        </a>
                        <a href="{{ route('consultancy.students') }}" class="btn btn-info" style="justify-content:space-between;width:100%;">
                            <span>👥 My Students</span>
                            <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;font-size:0.7rem;">{{ $statistics['total_students'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('consultancy.applications') }}" class="btn btn-outline" style="justify-content:flex-start;width:100%;">
                            📋 All Applications
                        </a>
                    </div>
                </div>
            </div>

            {{-- Consultancy Info Card --}}
            <div class="card">
                <div class="card-header">
                    <h3>Business Profile</h3>
                </div>
                <div class="card-body">
                    <div style="text-align:center;margin-bottom:1rem;">
                        <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#059669,#10b981);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;">
                            {{ strtoupper(substr($consultancy->company_name ?? 'C', 0, 2)) }}
                        </div>
                        <div class="fw-700 mt-1" style="color:var(--gray-900);">{{ $consultancy->company_name }}</div>
                        @if($consultancy->isVerified())
                            <span class="badge badge-success mt-1">✓ Verified Consultancy</span>
                        @else
                            <span class="badge badge-warning mt-1">Pending Verification</span>
                        @endif
                    </div>
                    <hr class="divider">
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        @if($consultancy->email)
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Email</span>
                            <span class="text-sm fw-600">{{ Str::limit($consultancy->email, 22) }}</span>
                        </div>
                        @endif
                        @if($consultancy->phone)
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Phone</span>
                            <span class="text-sm fw-600">{{ $consultancy->phone }}</span>
                        </div>
                        @endif
                        @if($consultancy->city)
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">City</span>
                            <span class="text-sm fw-600">{{ $consultancy->city }}</span>
                        </div>
                        @endif
                        @if($consultancy->destination_countries)
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;">
                            <span class="text-sm text-muted">Destinations</span>
                            <div style="text-align:right;">
                                @foreach($consultancy->destination_countries as $country)
                                    <span class="badge badge-secondary" style="margin:0.1rem 0;">{{ $country }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Active Students Snapshot --}}
            @if($acceptedStudents->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h3>Active Students</h3>
                    <a href="{{ route('consultancy.students') }}" class="btn btn-xs btn-ghost">View All</a>
                </div>
                <div class="card-body" style="padding:0.5rem 1.25rem;">
                    @foreach($acceptedStudents->take(5) as $link)
                    <div style="display:flex;align-items:center;gap:0.65rem;padding:0.55rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                        <div style="width:32px;height:32px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:700;color:var(--primary);">
                            {{ strtoupper(substr($link->student->user->name ?? 'S', 0, 2)) }}
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div class="text-sm fw-600 truncate">{{ $link->student->user->name ?? 'N/A' }}</div>
                            <div class="text-xs text-muted">{{ $link->student->documents->count() }} docs</div>
                        </div>
                        <div>
                            @if($link->student->profile_status === 'complete')
                                <span class="badge badge-success" style="font-size:0.65rem;">Ready</span>
                            @else
                                <span class="badge badge-warning" style="font-size:0.65rem;">Incomplete</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
