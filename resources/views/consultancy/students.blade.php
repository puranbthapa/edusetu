@extends('layouts.consultancy')

@section('title', 'My Students')
@section('subtitle', 'Students linked to your consultancy')

@section('content')
    @if($students->isEmpty())
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <div class="empty-state-icon">👥</div>
                    <h4>No Students Linked Yet</h4>
                    <p>Accept student requests to start managing their applications.</p>
                    <a href="{{ route('consultancy.student-requests') }}" class="btn btn-primary mt-2">View Pending Requests</a>
                </div>
            </div>
        </div>
    @else
        {{-- Summary --}}
        <div class="stats-row" style="grid-template-columns:repeat(3,1fr);">
            <div class="stat-card emerald">
                <div class="stat-icon emerald">👥</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $students->count() }}</div>
                    <div class="stat-label">Total Students</div>
                </div>
            </div>
            <div class="stat-card blue">
                <div class="stat-icon blue">✅</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $students->filter(fn($l) => $l->student->profile_status === 'complete')->count() }}</div>
                    <div class="stat-label">Profile Complete</div>
                </div>
            </div>
            <div class="stat-card amber">
                <div class="stat-icon amber">📄</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $students->sum(fn($l) => $l->student->documents->count()) }}</div>
                    <div class="stat-label">Total Documents</div>
                </div>
            </div>
        </div>

        {{-- Student Cards --}}
        <div class="card">
            <div class="card-header">
                <h3>Linked Students</h3>
                <span class="badge badge-primary">{{ $students->count() }} total</span>
            </div>
            <div class="card-body-flush">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Contact</th>
                                <th>Profile</th>
                                <th>Documents</th>
                                <th>Linked Since</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $link)
                            @php
                                $st = $link->student;
                                $docCount = $st->documents ? $st->documents->count() : 0;
                                $profileFields = ['phone','date_of_birth','gender','address','city','passport_number'];
                                $filled = collect($profileFields)->filter(fn($f) => !empty($st->$f))->count();
                                $pct = round(($filled / count($profileFields)) * 100);
                            @endphp
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:0.65rem;">
                                        <div style="width:36px;height:36px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:0.72rem;font-weight:700;color:var(--primary);flex-shrink:0;">
                                            {{ strtoupper(substr($st->user->name ?? 'S', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="fw-600">{{ $st->user->name ?? 'N/A' }}</div>
                                            <div class="text-xs text-muted">{{ $st->city ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-sm">{{ $st->user->email ?? 'N/A' }}</div>
                                    <div class="text-xs text-muted">{{ $st->phone ?? '—' }}</div>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:0.5rem;">
                                        <div style="width:40px;">
                                            <div class="progress-bar" style="height:6px;">
                                                <div class="progress-bar-fill" style="width:{{ $pct }}%;background:{{ $pct >= 80 ? 'var(--success)' : ($pct >= 50 ? 'var(--warning)' : 'var(--danger)') }};"></div>
                                            </div>
                                        </div>
                                        <span class="badge {{ $pct >= 80 ? 'badge-success' : ($pct >= 50 ? 'badge-warning' : 'badge-danger') }}">{{ $pct }}%</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-700" style="color:{{ $docCount > 0 ? 'var(--primary)' : 'var(--gray-300)' }};">{{ $docCount }}</span>
                                    <span class="text-xs text-muted">files</span>
                                </td>
                                <td class="text-sm text-muted">{{ $link->responded_at ? $link->responded_at->format('M d, Y') : $link->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div style="display:flex;gap:0.35rem;align-items:center;">
                                        <a href="{{ route('consultancy.student.profile', $st->id) }}" class="btn btn-xs btn-outline-primary">Profile</a>
                                        @if($st->profile_status === 'complete')
                                            <a href="{{ route('consultancy.application.create', $st->id) }}" class="btn btn-xs btn-primary">Apply</a>
                                        @else
                                            <span class="text-xs text-muted" style="padding:0 0.25rem;">Incomplete</span>
                                        @endif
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
@endsection
