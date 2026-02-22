@extends('layouts.college')

@section('title', 'Application ' . $application->application_number)
@section('subtitle', 'Review application details and update status')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error) {{ $error }} @endforeach
        </div>
    @endif

    @php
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

    {{-- Back link --}}
    <div style="margin-bottom:1rem;">
        <a href="{{ route('college.applications') }}" style="color:var(--gray-500);font-size:0.85rem;text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem;">
            ← Back to Applications
        </a>
    </div>

    {{-- Application Header Card --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div style="display:flex;align-items:center;gap:1rem;">
                <div style="width:48px;height:48px;border-radius:50%;background:var(--primary-light);color:var(--primary);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1rem;">
                    {{ strtoupper(substr($application->student->user->name ?? 'N', 0, 2)) }}
                </div>
                <div>
                    <h3 style="margin:0;font-size:1.1rem;color:var(--gray-900);">{{ $application->student->user->name ?? 'N/A' }}</h3>
                    <div style="font-size:0.82rem;color:var(--gray-500);">{{ $application->student->user->email ?? '' }} · {{ $application->student->phone ?? '' }}</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:1rem;">
                <div style="text-align:right;">
                    <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;">Application</div>
                    <div style="font-weight:700;color:var(--gray-900);">{{ $application->application_number }}</div>
                </div>
                <span class="badge {{ $statusBadge[$application->status] ?? 'badge-secondary' }}" style="font-size:0.85rem;padding:0.4rem 1rem;">
                    {{ ucwords(str_replace('_', ' ', $application->status)) }}
                </span>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;align-items:start;">
        {{-- Left Column: Details --}}
        <div>
            {{-- Course & Consultancy Info --}}
            <div class="card">
                <div class="card-header"><h3>Application Details</h3></div>
                <div class="card-body">
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.25rem;">Course</div>
                            <div style="font-weight:600;color:var(--gray-800);">{{ $application->course->name ?? 'N/A' }}</div>
                            <div style="font-size:0.78rem;color:var(--gray-500);">{{ ucfirst($application->course->level ?? '') }} · {{ $application->course->duration ?? '' }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.25rem;">Tuition Fee</div>
                            <div style="font-weight:600;color:var(--gray-800);">{{ ($application->course->currency ?? 'NPR') . ' ' . number_format($application->course->tuition_fee ?? 0) }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.25rem;">Consultancy</div>
                            <div style="font-weight:600;color:var(--gray-800);">{{ $application->consultancy->company_name ?? 'N/A' }}</div>
                            <div style="font-size:0.78rem;color:var(--gray-500);">{{ $application->consultancy->user->email ?? '' }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.25rem;">Submitted On</div>
                            <div style="font-weight:600;color:var(--gray-800);">{{ $application->created_at->format('F d, Y') }}</div>
                            <div style="font-size:0.78rem;color:var(--gray-500);">{{ $application->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Student Information --}}
            <div class="card">
                <div class="card-header"><h3>Student Information</h3></div>
                <div class="card-body">
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;">
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Full Name</div>
                            <div style="font-weight:500;color:var(--gray-800);">{{ $application->student->user->name ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Email</div>
                            <div style="font-weight:500;color:var(--gray-800);">{{ $application->student->user->email ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Phone</div>
                            <div style="font-weight:500;color:var(--gray-800);">{{ $application->student->phone ?? 'N/A' }}</div>
                        </div>
                        @if($application->student->date_of_birth)
                            <div>
                                <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Date of Birth</div>
                                <div style="font-weight:500;color:var(--gray-800);">{{ \Carbon\Carbon::parse($application->student->date_of_birth)->format('M d, Y') }}</div>
                            </div>
                        @endif
                        @if($application->student->nationality)
                            <div>
                                <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Nationality</div>
                                <div style="font-weight:500;color:var(--gray-800);">{{ $application->student->nationality }}</div>
                            </div>
                        @endif
                        @if($application->student->passport_number)
                            <div>
                                <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Passport</div>
                                <div style="font-weight:500;color:var(--gray-800);">{{ $application->student->passport_number }}</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Cover Letter --}}
            @if($application->cover_letter)
                <div class="card">
                    <div class="card-header"><h3>Cover Letter</h3></div>
                    <div class="card-body">
                        <div style="color:var(--gray-600);line-height:1.7;font-size:0.88rem;white-space:pre-line;">{{ $application->cover_letter }}</div>
                    </div>
                </div>
            @endif

            {{-- Consultancy Remarks --}}
            @if($application->consultancy_remarks)
                <div class="card">
                    <div class="card-header"><h3>Consultancy Remarks</h3></div>
                    <div class="card-body">
                        <div style="color:var(--gray-600);line-height:1.7;font-size:0.88rem;background:var(--gray-50);padding:1rem;border-radius:var(--radius);border-left:3px solid var(--info);">{{ $application->consultancy_remarks }}</div>
                    </div>
                </div>
            @endif

            {{-- Student Documents --}}
            <div class="card">
                <div class="card-header"><h3>Student Documents</h3></div>
                <div class="card-body-flush">
                    @if($application->student->documents && $application->student->documents->count())
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Document Type</th>
                                        <th>Uploaded</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($application->student->documents as $i => $doc)
                                        <tr>
                                            <td style="color:var(--gray-400);">{{ $i + 1 }}</td>
                                            <td style="font-weight:500;">
                                                📄 {{ ucwords(str_replace('_', ' ', $doc->document_type)) }}
                                            </td>
                                            <td style="font-size:0.82rem;color:var(--gray-500);">{{ $doc->created_at->format('M d, Y') }}</td>
                                            <td>
                                                @if($doc->is_verified ?? false)
                                                    <span class="badge badge-success badge-dot">Verified</span>
                                                @else
                                                    <span class="badge badge-warning badge-dot">Pending</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state" style="padding:2rem;">
                            <div class="empty-state-icon">📄</div>
                            <p>No documents uploaded by student.</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Application Documents --}}
            @if($application->documents && $application->documents->count())
                <div class="card">
                    <div class="card-header"><h3>Application Documents</h3></div>
                    <div class="card-body-flush">
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Document</th>
                                        <th>Uploaded</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($application->documents as $i => $doc)
                                        <tr>
                                            <td style="color:var(--gray-400);">{{ $i + 1 }}</td>
                                            <td style="font-weight:500;">📎 {{ ucwords(str_replace('_', ' ', $doc->document_type ?? $doc->type ?? 'Document')) }}</td>
                                            <td style="font-size:0.82rem;color:var(--gray-500);">{{ $doc->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Right Column: Actions & Timeline --}}
        <div>
            {{-- Update Status --}}
            <div class="card">
                <div class="card-header">
                    <h3>Update Status</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('college.application.update-status', $application->id) }}">
                        @csrf
                        <div class="form-group">
                            <label>New Status</label>
                            <select name="status" required class="form-select">
                                <option value="">Select status…</option>
                                @php
                                    $availableStatuses = [
                                        'under_review' => ['🔍', 'Under Review'],
                                        'documents_requested' => ['📄', 'Documents Requested'],
                                        'interview_scheduled' => ['🎤', 'Interview Scheduled'],
                                        'offer_issued' => ['✅', 'Offer Issued'],
                                        'waitlisted' => ['⏳', 'Waitlisted'],
                                        'rejected' => ['❌', 'Rejected'],
                                    ];
                                @endphp
                                @foreach($availableStatuses as $val => [$icon, $label])
                                    <option value="{{ $val }}" {{ $application->status === $val ? 'selected' : '' }}>
                                        {{ $icon }} {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Notes <span style="font-weight:400;color:var(--gray-400);">(optional)</span></label>
                            <textarea name="notes" rows="3" class="form-textarea" placeholder="Add notes about this status change…"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">
                            Update Status
                        </button>
                    </form>
                </div>
            </div>

            {{-- Quick Info --}}
            <div class="card">
                <div class="card-header"><h3>Quick Info</h3></div>
                <div class="card-body" style="padding:0;">
                    <div style="padding:0.75rem 1rem;border-bottom:1px solid var(--gray-100);display:flex;justify-content:space-between;">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Created</span>
                        <span style="font-size:0.82rem;font-weight:500;">{{ $application->created_at->format('M d, Y') }}</span>
                    </div>
                    <div style="padding:0.75rem 1rem;border-bottom:1px solid var(--gray-100);display:flex;justify-content:space-between;">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Updated</span>
                        <span style="font-size:0.82rem;font-weight:500;">{{ $application->updated_at->diffForHumans() }}</span>
                    </div>
                    <div style="padding:0.75rem 1rem;border-bottom:1px solid var(--gray-100);display:flex;justify-content:space-between;">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Status Changes</span>
                        <span style="font-size:0.82rem;font-weight:500;">{{ $application->statusLogs ? $application->statusLogs->count() : 0 }}</span>
                    </div>
                    <div style="padding:0.75rem 1rem;display:flex;justify-content:space-between;">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Intake</span>
                        <span style="font-size:0.82rem;font-weight:500;">{{ $application->intake_date ? \Carbon\Carbon::parse($application->intake_date)->format('M Y') : '—' }}</span>
                    </div>
                </div>
            </div>

            {{-- Status Timeline --}}
            <div class="card">
                <div class="card-header"><h3>Status History</h3></div>
                <div class="card-body">
                    @if($application->statusLogs && $application->statusLogs->count())
                        <div class="timeline">
                            @foreach($application->statusLogs->sortByDesc('created_at') as $log)
                                <div class="timeline-item">
                                    <div class="timeline-dot"></div>
                                    <div class="timeline-content">
                                        <div class="timeline-title">
                                            <span class="badge {{ $statusBadge[$log->new_status ?? $log->status ?? ''] ?? 'badge-secondary' }}" style="font-size:0.7rem;">
                                                {{ ucwords(str_replace('_', ' ', $log->new_status ?? $log->status ?? '')) }}
                                            </span>
                                        </div>
                                        <div class="timeline-meta">
                                            {{ $log->created_at->format('M d, Y H:i') }}
                                            @if($log->changedBy)
                                                · by {{ $log->changedBy->name }}
                                            @endif
                                        </div>
                                        @if($log->notes)
                                            <div style="margin-top:0.3rem;font-size:0.78rem;color:var(--gray-600);background:var(--gray-50);padding:0.5rem 0.75rem;border-radius:var(--radius-sm);">
                                                {{ $log->notes }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state" style="padding:1.5rem;">
                            <div class="empty-state-icon">📜</div>
                            <p>No status changes recorded yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
