@extends('layouts.consultancy')

@section('title', 'Student Requests')
@section('subtitle', 'Review and respond to student link requests')

@section('content')
    @if($pendingRequests->isEmpty())
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <div class="empty-state-icon">📨</div>
                    <h4>No Pending Requests</h4>
                    <p>Students will appear here when they request to link with your consultancy.</p>
                    <a href="{{ route('consultancy.dashboard') }}" class="btn btn-primary mt-2">Back to Dashboard</a>
                </div>
            </div>
        </div>
    @else
        {{-- Summary Banner --}}
        <div class="card" style="border-left:3px solid var(--warning);">
            <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <span class="fw-700" style="color:var(--gray-900);">{{ $pendingRequests->count() }} pending request{{ $pendingRequests->count() > 1 ? 's' : '' }}</span>
                    <span class="text-sm text-muted" style="margin-left:0.5rem;">Review student profiles before making a decision</span>
                </div>
                <span class="badge badge-warning badge-dot">Requires Action</span>
            </div>
        </div>

        {{-- Requests Table --}}
        <div class="card">
            <div class="card-header">
                <h3>Pending Requests</h3>
            </div>
            <div class="card-body-flush">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Profile Status</th>
                                <th>Documents</th>
                                <th>Message</th>
                                <th>Requested</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pendingRequests as $req)
                                @php
                                    $student = $req->student;
                                    $profileFields = ['phone','date_of_birth','gender','address','city','passport_number'];
                                    $filled = collect($profileFields)->filter(fn($f) => !empty($student->$f))->count();
                                    $profilePct = round(($filled / count($profileFields)) * 100);
                                    $docCount = $student->documents ? $student->documents->count() : 0;
                                @endphp
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:0.65rem;">
                                            <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;color:var(--primary);flex-shrink:0;">
                                                {{ strtoupper(substr($student->user->name ?? 'S', 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="fw-600">{{ $student->user->name ?? 'N/A' }}</div>
                                                <div class="text-xs text-muted">{{ $student->user->email ?? '' }}</div>
                                                @if($student->phone)
                                                    <div class="text-xs text-muted">{{ $student->phone }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:0.5rem;">
                                            <div style="width:38px;height:38px;border-radius:50%;background:{{ $profilePct >= 80 ? 'var(--success-light)' : ($profilePct >= 50 ? 'var(--warning-light)' : 'var(--danger-light)') }};display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.72rem;color:{{ $profilePct >= 80 ? 'var(--success)' : ($profilePct >= 50 ? 'var(--amber)' : 'var(--danger)') }};">
                                                {{ $profilePct }}%
                                            </div>
                                            <span class="badge {{ $profilePct >= 80 ? 'badge-success' : ($profilePct >= 50 ? 'badge-warning' : 'badge-danger') }}">
                                                {{ $profilePct >= 80 ? 'Complete' : ($profilePct >= 50 ? 'Partial' : 'Incomplete') }}
                                            </span>
                                        </div>
                                    </td>
                                    <td style="text-align:center;">
                                        <span class="fw-700" style="font-size:1.1rem;color:{{ $docCount > 0 ? 'var(--primary)' : 'var(--gray-300)' }};">{{ $docCount }}</span>
                                        <div class="text-xs text-muted">uploaded</div>
                                    </td>
                                    <td style="max-width:200px;">
                                        <span class="text-sm text-muted truncate" style="display:block;">{{ $req->student_message ?? '—' }}</span>
                                    </td>
                                    <td class="text-sm text-muted">{{ $req->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div style="display:flex;flex-direction:column;gap:0.35rem;">
                                            <a href="{{ route('consultancy.student.profile', $student->id) }}" class="btn btn-sm btn-outline-primary" style="width:100%;justify-content:center;">
                                                👤 Review Profile
                                            </a>
                                            <div style="display:flex;gap:0.25rem;">
                                                <form method="POST" action="{{ route('consultancy.student-requests.respond', $req->id) }}" style="flex:1;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="accepted">
                                                    <button type="submit" class="btn btn-xs btn-success" style="width:100%;">✓ Accept</button>
                                                </form>
                                                <form method="POST" action="{{ route('consultancy.student-requests.respond', $req->id) }}" style="flex:1;">
                                                    @csrf
                                                    <input type="hidden" name="status" value="rejected">
                                                    <button type="submit" class="btn btn-xs btn-danger" style="width:100%;" onclick="return confirm('Reject this student?')">✗ Reject</button>
                                                </form>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Tip --}}
        <div class="alert alert-info">
            <strong>Tip:</strong> Click "Review Profile" to see the student's full details, documents, and readiness assessment before making a decision.
        </div>
    @endif
@endsection
