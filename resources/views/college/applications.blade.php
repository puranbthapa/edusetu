@extends('layouts.college')

@section('title', 'Applications')
@section('subtitle', 'Review and manage student applications')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @php
        $allStatuses = [
            '' => ['label' => 'All', 'icon' => '📋'],
            'submitted' => ['label' => 'Submitted', 'icon' => '🆕'],
            'under_review' => ['label' => 'Under Review', 'icon' => '🔍'],
            'documents_requested' => ['label' => 'Docs Requested', 'icon' => '📄'],
            'interview_scheduled' => ['label' => 'Interview', 'icon' => '🎤'],
            'offer_issued' => ['label' => 'Offer Issued', 'icon' => '✅'],
            'waitlisted' => ['label' => 'Waitlisted', 'icon' => '⏳'],
            'rejected' => ['label' => 'Rejected', 'icon' => '❌'],
            'accepted_by_student' => ['label' => 'Accepted', 'icon' => '🤝'],
            'fees_paid' => ['label' => 'Fees Paid', 'icon' => '💰'],
            'registered' => ['label' => 'Registered', 'icon' => '🎓'],
        ];

        $statusBadge = [
            'submitted' => 'badge-info badge-dot',
            'under_review' => 'badge-warning badge-dot',
            'documents_requested' => 'badge-warning',
            'interview_scheduled' => 'badge-primary',
            'offer_issued' => 'badge-success badge-dot',
            'accepted_by_student' => 'badge-success',
            'fees_paid' => 'badge-success',
            'registered' => 'badge-success',
            'rejected' => 'badge-danger badge-dot',
            'waitlisted' => 'badge-secondary',
        ];
    @endphp

    {{-- Status Filter Tabs --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-body" style="padding:0.5rem 0.75rem;">
            <div class="pill-tabs" style="border:none;margin:0;padding:0;gap:0.25rem;flex-wrap:wrap;">
                @foreach($allStatuses as $key => $info)
                    <a href="{{ route('college.applications', $key ? ['status' => $key] : []) }}"
                       class="pill-tab {{ ($status ?? '') === $key ? 'active' : '' }}"
                       style="text-decoration:none;font-size:0.78rem;padding:0.35rem 0.75rem;">
                        {{ $info['icon'] }} {{ $info['label'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Results Summary --}}
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1rem;">
        <div style="font-size:0.85rem;color:var(--gray-500);">
            @if($status)
                Showing <strong style="color:var(--gray-800);">{{ ucwords(str_replace('_', ' ', $status)) }}</strong> applications
            @else
                Showing <strong style="color:var(--gray-800);">all</strong> applications
            @endif
            <span class="badge badge-secondary" style="margin-left:0.3rem;">{{ $applications->count() }}</span>
        </div>
    </div>

    {{-- Applications Table --}}
    <div class="card">
        <div class="card-body-flush">
            @if($applications->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h4>No applications found</h4>
                    <p>
                        @if($status)
                            No applications with status "{{ str_replace('_', ' ', $status) }}".
                            <br><a href="{{ route('college.applications') }}" style="color:var(--primary);font-weight:500;">View all applications →</a>
                        @else
                            Applications submitted by consultancies will appear here.
                        @endif
                    </p>
                </div>
            @else
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Application</th>
                                <th>Student</th>
                                <th>Course</th>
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
                                        <span style="font-weight:600;color:var(--gray-900);">{{ $app->application_number }}</span>
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:0.5rem;">
                                            <div style="width:32px;height:32px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.75rem;flex-shrink:0;">
                                                {{ strtoupper(substr($app->student->user->name ?? 'N', 0, 2)) }}
                                            </div>
                                            <div>
                                                <div style="font-weight:500;font-size:0.85rem;">{{ $app->student->user->name ?? 'N/A' }}</div>
                                                <div style="font-size:0.7rem;color:var(--gray-400);">{{ $app->student->user->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size:0.85rem;">{{ $app->course->name ?? 'N/A' }}</div>
                                        <div style="font-size:0.7rem;color:var(--gray-400);">{{ ucfirst($app->course->level ?? '') }}</div>
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--gray-600);">{{ $app->consultancy->company_name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge {{ $statusBadge[$app->status] ?? 'badge-secondary' }}">
                                            {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                        </span>
                                    </td>
                                    <td style="font-size:0.8rem;color:var(--gray-500);">{{ $app->created_at->format('M d, Y') }}</td>
                                    <td style="font-size:0.8rem;color:var(--gray-500);">{{ $app->updated_at->diffForHumans() }}</td>
                                    <td>
                                        <a href="{{ route('college.application.view', $app->id) }}" class="btn btn-xs btn-primary">
                                            Review
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
