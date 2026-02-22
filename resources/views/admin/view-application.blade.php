@extends('layouts.admin')

@section('title', 'Application Detail')
@section('subtitle')
<a href="{{ route('admin.applications') }}" style="color: var(--gray-400); text-decoration: none;">Applications</a> → {{ $application->application_number }}
@endsection

@section('content')

@php
    $sc = [
        'submitted' => ['warning', '📋'], 'under_review' => ['info', '🔍'], 'documents_requested' => ['warning', '📄'],
        'interview_scheduled' => ['info', '📅'], 'offer_issued' => ['success', '🎉'], 'accepted_by_student' => ['success', '✅'],
        'fees_paid' => ['success', '💰'], 'registered' => ['success', '🎓'], 'rejected' => ['danger', '❌'], 'waitlisted' => ['secondary', '⏳'],
    ];
    $badge = $sc[$application->status] ?? ['secondary', '❓'];
@endphp

{{-- Header --}}
<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="margin: 0; font-size: 1.15rem; color: var(--gray-800);">
                    {{ $badge[1] }} {{ $application->application_number }}
                </h3>
                <div style="font-size: 0.78rem; color: var(--gray-400); margin-top: 0.25rem;">
                    Submitted {{ $application->created_at->format('M d, Y, h:i A') }} &bull; Last updated {{ $application->updated_at->diffForHumans() }}
                </div>
            </div>
            <span class="badge badge-{{ $badge[0] }}" style="font-size: 0.82rem; padding: 0.35rem 0.85rem;">
                {{ str_replace('_', ' ', ucwords($application->status, '_')) }}
            </span>
        </div>
    </div>
</div>

{{-- Key Entities --}}
<div class="grid grid-3">
    {{-- Student --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title">👤 Student</h3></div>
        <div class="card-body">
            <div class="info-grid" style="grid-template-columns: 1fr;">
                <div class="info-item"><span class="info-label">Name</span><span class="info-value">{{ $application->student->user->name ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Email</span><span class="info-value" style="font-size: 0.75rem;">{{ $application->student->user->email ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Phone</span><span class="info-value">{{ $application->student->phone ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Nationality</span><span class="info-value">{{ $application->student->nationality ?? 'N/A' }}</span></div>
            </div>
        </div>
    </div>

    {{-- College --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title">🏛️ College</h3></div>
        <div class="card-body">
            <div class="info-grid" style="grid-template-columns: 1fr;">
                <div class="info-item"><span class="info-label">Name</span><span class="info-value">
                    @if($application->college)
                        <a href="{{ route('admin.college.detail', $application->college->id) }}" style="color: var(--primary); text-decoration: none;">{{ $application->college->name }}</a>
                    @else N/A @endif
                </span></div>
                <div class="info-item"><span class="info-label">Location</span><span class="info-value">{{ $application->college->city ?? '' }}, {{ $application->college->country ?? '' }}</span></div>
                <div class="info-item"><span class="info-label">Course</span><span class="info-value">{{ $application->course->name ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Level</span><span class="info-value">{{ ucfirst($application->course->level ?? 'N/A') }}</span></div>
            </div>
        </div>
    </div>

    {{-- Consultancy --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title">🏢 Consultancy</h3></div>
        <div class="card-body">
            <div class="info-grid" style="grid-template-columns: 1fr;">
                @if($application->consultancy)
                <div class="info-item"><span class="info-label">Company</span><span class="info-value">
                    <a href="{{ route('admin.consultancy.detail', $application->consultancy->id) }}" style="color: var(--primary); text-decoration: none;">{{ $application->consultancy->company_name }}</a>
                </span></div>
                <div class="info-item"><span class="info-label">City</span><span class="info-value">{{ $application->consultancy->city }}</span></div>
                <div class="info-item"><span class="info-label">Status</span><span class="info-value">
                    <span class="badge badge-{{ $application->consultancy->verification_status === 'verified' ? 'success' : 'warning' }} badge-dot">{{ ucfirst($application->consultancy->verification_status) }}</span>
                </span></div>
                @else
                <div class="info-item"><span class="info-value" style="color: var(--gray-400);">No consultancy</span></div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Application Details --}}
<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3 class="card-title">Application Details</h3></div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item"><span class="info-label">Application #</span><span class="info-value">{{ $application->application_number }}</span></div>
                <div class="info-item"><span class="info-label">Intake</span><span class="info-value">{{ $application->intake ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Academic Year</span><span class="info-value">{{ $application->academic_year ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Priority</span><span class="info-value">{{ ucfirst($application->priority ?? 'normal') }}</span></div>
            </div>
            @if($application->notes)
                <div style="margin-top: 1rem; padding: 0.75rem; background: var(--gray-50); border-radius: 6px;">
                    <span style="font-size: 0.72rem; font-weight: 600; color: var(--gray-500); text-transform: uppercase;">Notes</span>
                    <p style="margin: 0.35rem 0 0; font-size: 0.82rem; color: var(--gray-600);">{{ $application->notes }}</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Student Documents --}}
    <div class="card">
        <div class="card-header"><h3 class="card-title">Student Documents</h3></div>
        <div class="card-body">
            @if($application->student->documents && $application->student->documents->count() > 0)
                @foreach($application->student->documents as $doc)
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0; border-bottom: 1px solid var(--gray-100);">
                    <div>
                        <div style="font-weight: 600; font-size: 0.82rem;">{{ ucfirst(str_replace('_', ' ', $doc->document_type)) }}</div>
                        <div style="font-size: 0.7rem; color: var(--gray-400);">{{ $doc->original_filename ?? 'Document' }}</div>
                    </div>
                    <span class="badge badge-{{ $doc->verification_status === 'verified' ? 'success' : ($doc->verification_status === 'pending' ? 'warning' : 'danger') }} badge-dot">
                        {{ ucfirst($doc->verification_status ?? 'pending') }}
                    </span>
                </div>
                @endforeach
            @else
                <div class="empty-state" style="padding: 1rem;"><p style="color: var(--gray-400);">No documents uploaded</p></div>
            @endif
        </div>
    </div>
</div>

{{-- Status Timeline --}}
<div class="card">
    <div class="card-header"><h3 class="card-title">📌 Status Timeline</h3></div>
    <div class="card-body">
        @if($application->statusLogs && $application->statusLogs->count() > 0)
        <div class="timeline">
            @foreach($application->statusLogs->sortByDesc('created_at') as $log)
            <div class="timeline-item">
                <div class="timeline-marker" style="background: {{ $log->new_status === 'rejected' ? '#ef4444' : ($log->new_status === 'registered' ? '#10b981' : '#6366f1') }};"></div>
                <div class="timeline-content">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <div>
                            <span style="font-weight: 600; font-size: 0.82rem;">
                                {{ str_replace('_', ' ', ucfirst($log->old_status ?? 'New')) }} → {{ str_replace('_', ' ', ucfirst($log->new_status)) }}
                            </span>
                            @if($log->notes)
                                <p style="font-size: 0.78rem; color: var(--gray-500); margin: 0.15rem 0 0;">{{ $log->notes }}</p>
                            @endif
                        </div>
                        <span style="font-size: 0.7rem; color: var(--gray-400); white-space: nowrap;">{{ $log->created_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-state" style="padding: 1.5rem;"><p style="color: var(--gray-400);">No status changes recorded</p></div>
        @endif
    </div>
</div>

@endsection