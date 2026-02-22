@extends('layouts.consultancy')

@section('title', 'Application ' . $application->application_number)
@section('subtitle', 'Application details and status history')

@section('content')
    {{-- Back Link --}}
    <div style="margin-bottom:1rem;">
        <a href="{{ route('consultancy.applications') }}" class="btn btn-sm btn-outline">← Back to Applications</a>
    </div>

    @php
        $statusMap = [
            'submitted' => ['badge-info', 'blue'],
            'under_review' => ['badge-warning', 'amber'],
            'documents_requested' => ['badge-warning', 'amber'],
            'interview_scheduled' => ['badge-purple', 'blue'],
            'offer_issued' => ['badge-success', 'green'],
            'accepted_by_student' => ['badge-success', 'green'],
            'fees_paid' => ['badge-success', 'green'],
            'registered' => ['badge-teal', 'green'],
            'rejected' => ['badge-danger', 'red'],
            'waitlisted' => ['badge-secondary', 'amber'],
        ];
        $badgeClass = $statusMap[$application->status][0] ?? 'badge-secondary';
        $dotColor = $statusMap[$application->status][1] ?? 'blue';
    @endphp

    {{-- Status Banner --}}
    <div class="card" style="border-left:3px solid {{ in_array($application->status, ['offer_issued','accepted_by_student','fees_paid','registered']) ? 'var(--success)' : ($application->status === 'rejected' ? 'var(--danger)' : 'var(--primary)') }};">
        <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div>
                <div style="display:flex;align-items:center;gap:0.75rem;">
                    <span class="fw-700" style="font-size:1.1rem;color:var(--gray-900);">{{ $application->application_number }}</span>
                    <span class="badge badge-dot {{ $badgeClass }}">{{ ucwords(str_replace('_', ' ', $application->status)) }}</span>
                </div>
                <div class="text-sm text-muted mt-1">Submitted on {{ $application->created_at->format('F d, Y \a\t H:i') }}</div>
            </div>
            <div style="display:flex;gap:0.5rem;">
                @if($application->student)
                    <a href="{{ route('consultancy.student.profile', $application->student->id) }}" class="btn btn-sm btn-outline-primary">View Student</a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid-2-1">
        {{-- Left Column --}}
        <div>
            {{-- Application Details --}}
            <div class="card">
                <div class="card-header">
                    <h3>Application Details</h3>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Student</div>
                            <div class="info-value">{{ $application->student->user->name ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Student Email</div>
                            <div class="info-value">{{ $application->student->user->email ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">College</div>
                            <div class="info-value">{{ $application->college->name ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">College Location</div>
                            <div class="info-value">{{ $application->college->city ?? 'N/A' }}, {{ $application->college->country ?? '' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Course</div>
                            <div class="info-value">{{ $application->course->name ?? 'N/A' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Level / Duration</div>
                            <div class="info-value">{{ ucfirst($application->course->level ?? 'N/A') }} — {{ $application->course->duration ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cover Letter --}}
            @if($application->cover_letter)
            <div class="card">
                <div class="card-header">
                    <h3>Cover Letter</h3>
                </div>
                <div class="card-body">
                    <p style="color:var(--gray-600);line-height:1.7;white-space:pre-line;">{{ $application->cover_letter }}</p>
                </div>
            </div>
            @endif

            {{-- Consultancy Remarks --}}
            @if($application->consultancy_remarks)
            <div class="card">
                <div class="card-header">
                    <h3>Consultancy Remarks</h3>
                </div>
                <div class="card-body">
                    <p style="color:var(--gray-600);line-height:1.6;">{{ $application->consultancy_remarks }}</p>
                </div>
            </div>
            @endif

            {{-- College Remarks --}}
            @if($application->college_remarks)
            <div class="card" style="border-left:3px solid var(--info);">
                <div class="card-header">
                    <h3>College Remarks</h3>
                </div>
                <div class="card-body">
                    <p style="color:var(--gray-600);line-height:1.6;">{{ $application->college_remarks }}</p>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column --}}
        <div>
            {{-- Status Summary --}}
            <div class="card">
                <div class="card-header">
                    <h3>Status</h3>
                </div>
                <div class="card-body" style="text-align:center;">
                    <div style="width:64px;height:64px;border-radius:50%;background:{{ in_array($application->status, ['offer_issued','accepted_by_student','fees_paid','registered']) ? 'var(--success-light)' : ($application->status === 'rejected' ? 'var(--danger-light)' : 'var(--info-light)') }};display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem;margin-bottom:0.65rem;">
                        @if(in_array($application->status, ['offer_issued','accepted_by_student','fees_paid','registered']))
                            🎉
                        @elseif($application->status === 'rejected')
                            ✗
                        @else
                            ⏳
                        @endif
                    </div>
                    <div class="fw-700" style="color:var(--gray-900);font-size:1rem;">
                        {{ ucwords(str_replace('_', ' ', $application->status)) }}
                    </div>
                    <div class="text-xs text-muted mt-1">
                        Last updated {{ $application->updated_at->diffForHumans() }}
                    </div>
                </div>
            </div>

            {{-- Status History --}}
            <div class="card">
                <div class="card-header">
                    <h3>Status History</h3>
                </div>
                <div class="card-body">
                    @if($application->statusLogs && $application->statusLogs->count())
                        <div class="timeline">
                            @foreach($application->statusLogs->sortByDesc('created_at') as $log)
                            @php
                                $logStatus = $log->new_status ?? $log->status ?? 'unknown';
                                $logDotColor = in_array($logStatus, ['offer_issued','accepted_by_student','fees_paid','registered']) ? 'green' : ($logStatus === 'rejected' ? 'red' : ($logStatus === 'submitted' ? 'blue' : 'amber'));
                            @endphp
                            <div class="timeline-item">
                                <div class="timeline-dot {{ $logDotColor }}"></div>
                                <div class="timeline-content">
                                    <div class="timeline-title">{{ ucwords(str_replace('_', ' ', $logStatus)) }}</div>
                                    <div class="timeline-meta">{{ $log->created_at->format('M d, Y \a\t H:i') }}</div>
                                    @if($log->notes)
                                        <div class="timeline-body">{{ $log->notes }}</div>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state" style="padding:1.5rem;">
                            <p class="text-muted">No status changes recorded yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Quick Info --}}
            <div class="card">
                <div class="card-header">
                    <h3>Quick Info</h3>
                </div>
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Application #</span>
                            <span class="text-sm fw-600">{{ $application->application_number }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Submitted</span>
                            <span class="text-sm fw-600">{{ $application->created_at->format('M d, Y') }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Days Elapsed</span>
                            <span class="text-sm fw-600">{{ $application->created_at->diffInDays(now()) }} days</span>
                        </div>
                        @if($application->course && $application->course->tuition_fee)
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Tuition Fee</span>
                            <span class="text-sm fw-600">{{ number_format($application->course->tuition_fee) }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
