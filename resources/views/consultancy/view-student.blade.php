@extends('layouts.consultancy')

@section('title', 'Student Profile Review')
@section('subtitle', 'Review ' . $student->user->name . '\'s details')

@section('content')
    {{-- Navigation --}}
    <div style="margin-bottom:1rem;">
        @if($link->status === 'pending')
            <a href="{{ route('consultancy.student-requests') }}" class="btn btn-sm btn-outline">← Back to Student Requests</a>
        @else
            <a href="{{ route('consultancy.students') }}" class="btn btn-sm btn-outline">← Back to Students</a>
        @endif
    </div>

    {{-- Status Banner --}}
    @if($link->status === 'pending')
    <div class="card" style="border-left:3px solid var(--warning);">
        <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div>
                <div class="fw-700" style="color:var(--amber);">Pending Request</div>
                <div class="text-sm text-muted">Requested on {{ $link->created_at->format('M d, Y') }}. Review profile below before deciding.</div>
                @if($link->student_message)
                    <div class="text-sm" style="color:var(--gray-500);font-style:italic;margin-top:0.25rem;">"{{ $link->student_message }}"</div>
                @endif
            </div>
            <div style="display:flex;gap:0.5rem;flex-shrink:0;">
                <form method="POST" action="{{ route('consultancy.student-requests.respond', $link->id) }}">
                    @csrf
                    <input type="hidden" name="status" value="accepted">
                    <button type="submit" class="btn btn-success">✓ Accept Student</button>
                </form>
                <form method="POST" action="{{ route('consultancy.student-requests.respond', $link->id) }}" onsubmit="return confirm('Are you sure you want to reject this student?')">
                    @csrf
                    <input type="hidden" name="status" value="rejected">
                    <button type="submit" class="btn btn-danger">✗ Reject</button>
                </form>
            </div>
        </div>
    </div>
    @elseif($link->status === 'accepted')
    <div class="card" style="border-left:3px solid var(--success);">
        <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;">
            <div>
                <div class="fw-600" style="color:var(--success);">✓ Linked Student</div>
                <div class="text-xs text-muted">Accepted on {{ $link->responded_at ? $link->responded_at->format('M d, Y') : 'N/A' }}</div>
            </div>
            @if($student->profile_status === 'complete')
                <a href="{{ route('consultancy.application.create', $student->id) }}" class="btn btn-primary">Submit Application →</a>
            @endif
        </div>
    </div>
    @endif

    <div class="grid-2-1">
        {{-- Left Column --}}
        <div>
            {{-- Personal Information --}}
            <div class="card">
                <div class="card-header">
                    <h3>Personal Information</h3>
                </div>
                <div class="card-body">
                    @php
                        $fields = [
                            ['label' => 'Full Name', 'value' => $student->user->name ?? 'N/A'],
                            ['label' => 'Email', 'value' => $student->user->email ?? 'N/A'],
                            ['label' => 'Phone', 'value' => $student->phone],
                            ['label' => 'Date of Birth', 'value' => $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('M d, Y') . ' (' . \Carbon\Carbon::parse($student->date_of_birth)->age . ' yrs)' : null],
                            ['label' => 'Gender', 'value' => $student->gender ? ucfirst($student->gender) : null],
                            ['label' => 'City', 'value' => $student->city],
                            ['label' => 'Address', 'value' => $student->address],
                            ['label' => 'Country', 'value' => $student->country],
                            ['label' => 'Passport Number', 'value' => $student->passport_number],
                        ];
                    @endphp
                    <div class="info-grid">
                        @foreach($fields as $field)
                        <div class="info-item">
                            <div class="info-label">{{ $field['label'] }}</div>
                            @if($field['value'])
                                <div class="info-value">{{ $field['value'] }}</div>
                            @else
                                <div class="info-value muted">Not provided</div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Academic History --}}
            <div class="card">
                <div class="card-header">
                    <h3>Academic History</h3>
                </div>
                @php $academic = is_array($student->academic_history) ? $student->academic_history : json_decode($student->academic_history, true); @endphp
                @if($academic && count($academic) > 0)
                    <div class="card-body-flush">
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Institution</th>
                                        <th>Degree / Level</th>
                                        <th>Year</th>
                                        <th>Grade / GPA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($academic as $entry)
                                    <tr>
                                        <td class="fw-600">{{ $entry['institution'] ?? 'N/A' }}</td>
                                        <td>{{ $entry['degree'] ?? $entry['level'] ?? 'N/A' }}</td>
                                        <td>{{ $entry['year'] ?? $entry['completion_year'] ?? 'N/A' }}</td>
                                        <td>{{ $entry['grade'] ?? $entry['gpa'] ?? 'N/A' }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="card-body">
                        <div class="empty-state" style="padding:1.5rem;">
                            <div class="empty-state-icon">📚</div>
                            <p class="text-muted">No academic history recorded.</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Documents --}}
            <div class="card">
                <div class="card-header">
                    <h3>Uploaded Documents</h3>
                    <span class="badge badge-primary">{{ $student->documents ? $student->documents->count() : 0 }} files</span>
                </div>
                @if($student->documents && $student->documents->count() > 0)
                    <div class="card-body-flush">
                        <div class="table-wrapper">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Document Type</th>
                                        <th>File Name</th>
                                        <th>Size</th>
                                        <th>Verification</th>
                                        <th>Uploaded</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($student->documents as $doc)
                                    <tr>
                                        <td class="fw-600">{{ ucfirst(str_replace('_',' ',$doc->document_type)) }}</td>
                                        <td class="text-sm text-muted truncate" style="max-width:180px;">{{ $doc->file_name }}</td>
                                        <td class="text-sm text-muted">
                                            @if($doc->file_size) {{ round($doc->file_size / 1024, 1) }} KB @else — @endif
                                        </td>
                                        <td>
                                            @if($doc->is_verified)
                                                <span class="badge badge-success">✓ Verified</span>
                                            @else
                                                <span class="badge badge-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td class="text-xs text-muted">{{ $doc->created_at->format('M d, Y') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Document Checklist --}}
                    <div class="card-body" style="padding-top:0.75rem;">
                        <div style="padding:0.75rem 1rem;background:var(--info-light);border-radius:var(--radius-sm);border:1px solid #bae6fd;">
                            <div class="fw-600 text-xs" style="color:#0c4a6e;margin-bottom:0.5rem;">Document Checklist</div>
                            @php
                                $requiredDocs = ['passport','citizenship','academic_certificate','transcript','ielts','personal_statement'];
                                $uploadedTypes = $student->documents->pluck('document_type')->toArray();
                            @endphp
                            <div style="display:flex;flex-wrap:wrap;gap:0.4rem;">
                                @foreach($requiredDocs as $type)
                                    @if(in_array($type, $uploadedTypes))
                                        <span class="badge badge-success">✓ {{ ucfirst(str_replace('_',' ',$type)) }}</span>
                                    @else
                                        <span class="badge badge-danger">✗ {{ ucfirst(str_replace('_',' ',$type)) }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card-body">
                        <div class="empty-state" style="padding:1.5rem;">
                            <div class="empty-state-icon">📄</div>
                            <p class="text-muted">No documents uploaded yet.</p>
                            <p class="text-xs text-muted mt-1">The student needs to upload documents before applications can be submitted.</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Applications via this consultancy --}}
            @if($applications->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h3>Applications via Your Consultancy</h3>
                    <span class="badge badge-primary">{{ $applications->count() }}</span>
                </div>
                <div class="card-body-flush">
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>App #</th>
                                    <th>Course / College</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $app)
                                @php
                                    $statusColors = [
                                        'submitted' => 'badge-info', 'under_review' => 'badge-warning',
                                        'offer_issued' => 'badge-success', 'rejected' => 'badge-danger',
                                        'accepted_by_student' => 'badge-success', 'fees_paid' => 'badge-success',
                                        'registered' => 'badge-teal',
                                    ];
                                @endphp
                                <tr>
                                    <td class="fw-600" style="color:var(--primary);">{{ $app->application_number ?? '#' . $app->id }}</td>
                                    <td>
                                        <div class="fw-600 text-sm">{{ $app->course->name ?? 'N/A' }}</div>
                                        <div class="text-xs text-muted">{{ $app->college->name ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        <span class="badge badge-dot {{ $statusColors[$app->status] ?? 'badge-warning' }}">
                                            {{ ucfirst(str_replace('_',' ',$app->status)) }}
                                        </span>
                                    </td>
                                    <td class="text-sm text-muted">{{ $app->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('consultancy.application.view', $app->id) }}" class="btn btn-xs btn-ghost">View →</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column — Summary & Actions --}}
        <div>
            {{-- Profile Card --}}
            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#059669,#10b981);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:700;">
                        {{ strtoupper(substr($student->user->name ?? 'S', 0, 2)) }}
                    </div>
                    <div class="fw-700 mt-1" style="color:var(--gray-900);font-size:1.05rem;">{{ $student->user->name }}</div>
                    <div class="text-sm text-muted">{{ $student->user->email }}</div>
                    <div class="mt-1">
                        @if($link->status === 'pending')
                            <span class="badge badge-warning">⏳ Pending Request</span>
                        @elseif($link->status === 'accepted')
                            <span class="badge badge-success">✓ Linked Student</span>
                        @else
                            <span class="badge badge-danger">✗ {{ ucfirst($link->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Profile Completion --}}
            <div class="card">
                <div class="card-header">
                    <h3>Profile Completeness</h3>
                </div>
                <div class="card-body" style="text-align:center;">
                    <div style="width:72px;height:72px;border-radius:50%;background:{{ $statistics['profile_completion'] >= 80 ? 'var(--success-light)' : ($statistics['profile_completion'] >= 50 ? 'var(--warning-light)' : 'var(--danger-light)') }};display:inline-flex;align-items:center;justify-content:center;font-size:1.3rem;font-weight:800;color:{{ $statistics['profile_completion'] >= 80 ? 'var(--success)' : ($statistics['profile_completion'] >= 50 ? 'var(--amber)' : 'var(--danger)') }};">
                        {{ $statistics['profile_completion'] }}%
                    </div>
                    <div class="progress-bar mt-1">
                        <div class="progress-bar-fill" style="width:{{ $statistics['profile_completion'] }}%;background:{{ $statistics['profile_completion'] >= 80 ? 'var(--success)' : ($statistics['profile_completion'] >= 50 ? 'var(--warning)' : 'var(--danger)') }};"></div>
                    </div>
                    <div class="text-xs text-muted mt-1">
                        @if($statistics['profile_completion'] >= 80)
                            Profile looks good for applications.
                        @elseif($statistics['profile_completion'] >= 50)
                            Some fields still missing.
                        @else
                            Significant info still needed.
                        @endif
                    </div>
                </div>
            </div>

            {{-- Quick Stats --}}
            <div class="card">
                <div class="card-header">
                    <h3>Quick Stats</h3>
                </div>
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:0;">
                        <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--gray-100);">
                            <span class="text-sm text-muted">Total Applications</span>
                            <span class="fw-700" style="color:var(--gray-900);">{{ $statistics['total_applications'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--gray-100);">
                            <span class="text-sm text-muted">Documents Uploaded</span>
                            <span class="fw-700" style="color:var(--gray-900);">{{ $statistics['documents_uploaded'] }}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:0.5rem 0;border-bottom:1px solid var(--gray-100);">
                            <span class="text-sm text-muted">Profile Status</span>
                            <span class="badge {{ $student->profile_status === 'complete' ? 'badge-success' : 'badge-warning' }}">
                                {{ ucfirst($student->profile_status ?? 'incomplete') }}
                            </span>
                        </div>
                        <div style="display:flex;justify-content:space-between;padding:0.5rem 0;">
                            <span class="text-sm text-muted">Registered</span>
                            <span class="text-sm fw-600">{{ $student->user->created_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Application Readiness --}}
            <div class="card">
                <div class="card-header">
                    <h3>Application Readiness</h3>
                </div>
                <div class="card-body">
                    @php
                        $checks = [
                            ['label' => 'Profile Complete', 'pass' => $student->profile_status === 'complete'],
                            ['label' => 'Has Phone Number', 'pass' => !empty($student->phone)],
                            ['label' => 'Has Passport', 'pass' => !empty($student->passport_number)],
                            ['label' => 'Has Documents', 'pass' => $student->documents && $student->documents->count() > 0],
                            ['label' => 'Has Academic History', 'pass' => !empty($academic) && count($academic) > 0],
                        ];
                        $passCount = collect($checks)->where('pass', true)->count();
                    @endphp
                    @foreach($checks as $check)
                    <div class="checklist-item">
                        @if($check['pass'])
                            <span class="check-pass">✓</span>
                            <span class="check-label pass">{{ $check['label'] }}</span>
                        @else
                            <span class="check-fail">✗</span>
                            <span class="check-label fail">{{ $check['label'] }}</span>
                        @endif
                    </div>
                    @endforeach
                    <div style="margin-top:0.75rem;padding:0.5rem;border-radius:var(--radius-sm);background:{{ $passCount >= 4 ? 'var(--success-light)' : ($passCount >= 2 ? 'var(--warning-light)' : 'var(--danger-light)') }};text-align:center;">
                        <span class="text-xs fw-700" style="color:{{ $passCount >= 4 ? 'var(--success)' : ($passCount >= 2 ? 'var(--amber)' : 'var(--danger)') }};">
                            {{ $passCount }}/{{ count($checks) }} checks passed
                            @if($passCount >= 4) — Ready @elseif($passCount >= 2) — Partially Ready @else — Not Ready @endif
                        </span>
                    </div>
                </div>
            </div>

            {{-- Decision box for pending --}}
            @if($link->status === 'pending')
            <div class="card" style="border:2px solid var(--warning);">
                <div class="card-header">
                    <h3 style="color:var(--amber);">Decision</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('consultancy.student-requests.respond', $link->id) }}" style="margin-bottom:0.5rem;">
                        @csrf
                        <input type="hidden" name="status" value="accepted">
                        <div class="form-group">
                            <label>Notes (optional)</label>
                            <textarea name="notes" class="form-textarea" rows="2" placeholder="Welcome message or notes..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success" style="width:100%;">✓ Accept Student</button>
                    </form>
                    <form method="POST" action="{{ route('consultancy.student-requests.respond', $link->id) }}" onsubmit="return confirm('Reject this student request?')">
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit" class="btn btn-outline" style="width:100%;color:var(--danger);border-color:var(--danger);">✗ Reject Request</button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
