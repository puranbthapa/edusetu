@extends('layouts.consultancy')

@section('title', $college->name)
@section('subtitle', $college->city . ', ' . $college->country)

@section('content')

{{-- Back Button --}}
<div style="margin-bottom: 1rem;">
    <a href="{{ route('consultancy.colleges') }}" style="font-size: 0.82rem; color: var(--primary); text-decoration: none; font-weight: 500;">
        ← Back to College Directory
    </a>
</div>

{{-- College Header Banner --}}
<div class="card" style="background: linear-gradient(135deg, #064e3b 0%, #059669 100%); color: #fff; border: none;">
    <div class="card-body" style="padding: 1.5rem;">
        <div style="display: flex; align-items: center; gap: 1.25rem;">
            <div style="width: 64px; height: 64px; border-radius: var(--radius-md); background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; flex-shrink: 0;">
                {{ strtoupper(substr($college->name, 0, 2)) }}
            </div>
            <div style="flex: 1;">
                <h2 style="margin: 0 0 0.25rem; font-size: 1.35rem; font-weight: 800;">{{ $college->name }}</h2>
                <div style="display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.82rem; opacity: 0.9;">
                    <span>📍 {{ $college->city }}, {{ $college->country }}</span>
                    @if($college->email)
                        <span>✉️ {{ $college->email }}</span>
                    @endif
                    @if($college->phone)
                        <span>📞 {{ $college->phone }}</span>
                    @endif
                </div>
            </div>
            <div>
                <span class="badge badge-success" style="background: rgba(255,255,255,0.2); color: #fff; font-size: 0.75rem;">✓ Verified</span>
            </div>
        </div>
    </div>
</div>

{{-- Quick Stats --}}
<div class="stats-row" style="grid-template-columns: repeat(4, 1fr);">
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--primary-light); color: var(--primary);">📚</div>
        <div>
            <div class="stat-value">{{ $college->courses_count }}</div>
            <div class="stat-label">Active Courses</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;">📋</div>
        <div>
            <div class="stat-value">{{ $college->applications_count }}</div>
            <div class="stat-label">Total Applications</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #d97706;">🎓</div>
        <div>
            <div class="stat-value">{{ $levelCounts->count() }}</div>
            <div class="stat-label">Program Levels</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #fce7f3; color: #db2777;">📋</div>
        <div>
            <div class="stat-value">{{ $myApplications->count() }}</div>
            <div class="stat-label">My Applications</div>
        </div>
    </div>
</div>

<div class="grid-2-1">
    {{-- Left Column --}}
    <div>
        {{-- About College --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🏛️ About This College</h3>
            </div>
            <div class="card-body">
                @if($college->description)
                    <p style="font-size: 0.85rem; color: var(--gray-600); line-height: 1.65; margin: 0 0 1rem;">{{ $college->description }}</p>
                @else
                    <p style="font-size: 0.82rem; color: var(--gray-400); font-style: italic;">No description provided.</p>
                @endif

                <div class="info-grid" style="margin-top: 0.75rem;">
                    <div class="info-item">
                        <span class="info-label">Location</span>
                        <span class="info-value">{{ $college->address }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">City</span>
                        <span class="info-value">{{ $college->city }}, {{ $college->country }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $college->email }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Phone</span>
                        <span class="info-value">{{ $college->phone }}</span>
                    </div>
                    @if($college->website)
                    <div class="info-item">
                        <span class="info-label">Website</span>
                        <span class="info-value">
                            <a href="{{ $college->website }}" target="_blank" style="color: var(--primary); text-decoration: none;">{{ $college->website }} ↗</a>
                        </span>
                    </div>
                    @endif
                    <div class="info-item">
                        <span class="info-label">Verified Since</span>
                        <span class="info-value">{{ $college->verified_at ? $college->verified_at->format('M d, Y') : 'N/A' }}</span>
                    </div>
                </div>

                @if($college->facilities && is_array($college->facilities) && count($college->facilities) > 0)
                    <div style="margin-top: 1rem;">
                        <div style="font-size: 0.78rem; font-weight: 600; color: var(--gray-600); margin-bottom: 0.5rem;">Facilities</div>
                        <div style="display: flex; gap: 0.35rem; flex-wrap: wrap;">
                            @foreach($college->facilities as $facility)
                                <span style="padding: 0.25rem 0.65rem; background: var(--primary-light); color: var(--primary); border-radius: 14px; font-size: 0.72rem; font-weight: 500;">{{ $facility }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Course Catalog --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📚 Course Catalog ({{ $courses->count() }})</h3>
                @if($feeRange)
                    <span style="font-size: 0.72rem; color: var(--gray-400);">
                        Fee Range: {{ $feeRange['currency'] }} {{ number_format($feeRange['min']) }} – {{ number_format($feeRange['max']) }}
                    </span>
                @endif
            </div>

            {{-- Level Tabs --}}
            @if($levelCounts->count() > 1)
            <div style="padding: 0.5rem 1.25rem 0;">
                <div class="pill-tabs" id="levelTabs">
                    <button class="pill-tab active" onclick="filterCourses('all', this)">All ({{ $courses->count() }})</button>
                    @foreach($levelCounts as $level => $count)
                        <button class="pill-tab" onclick="filterCourses('{{ $level }}', this)">{{ ucfirst($level) }} ({{ $count }})</button>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="card-body" style="padding: 0;">
                @if($courses->count() > 0)
                    @foreach($courses as $course)
                    <div class="course-row" data-level="{{ $course->level }}" style="padding: 1rem 1.25rem; border-bottom: 1px solid var(--gray-100); transition: background 0.15s;" onmouseover="this.style.background='var(--gray-50)'" onmouseout="this.style.background='transparent'">
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem;">
                            <div style="flex: 1; min-width: 0;">
                                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.3rem;">
                                    <span style="font-weight: 700; font-size: 0.88rem; color: var(--gray-800);">{{ $course->name }}</span>
                                    @if($course->code)
                                        <span style="font-size: 0.68rem; padding: 0.1rem 0.4rem; background: var(--gray-100); border-radius: 4px; color: var(--gray-500);">{{ $course->code }}</span>
                                    @endif
                                </div>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.75rem; color: var(--gray-500);">
                                    <span class="badge badge-info" style="font-size: 0.65rem;">{{ ucfirst($course->level) }}</span>
                                    <span>⏱️ {{ $course->duration }}</span>
                                    @if($course->tuition_fee)
                                        <span>💰 {{ $course->currency }} {{ number_format($course->tuition_fee) }}</span>
                                    @endif
                                    @if($course->available_seats)
                                        <span>💺 {{ $course->available_seats }} seats</span>
                                    @endif
                                    @if($course->intake_start)
                                        <span>📅 Intake: {{ $course->intake_start->format('M Y') }}{{ $course->intake_end ? ' – ' . $course->intake_end->format('M Y') : '' }}</span>
                                    @endif
                                </div>
                                @if($course->description)
                                    <p style="font-size: 0.75rem; color: var(--gray-400); margin: 0.3rem 0 0; line-height: 1.5;">{{ Str::limit($course->description, 150) }}</p>
                                @endif
                                @if($course->eligibility_criteria && is_array($course->eligibility_criteria) && count($course->eligibility_criteria) > 0)
                                    <div style="margin-top: 0.4rem;">
                                        <span style="font-size: 0.68rem; font-weight: 600; color: var(--gray-500);">Eligibility:</span>
                                        @foreach(array_slice($course->eligibility_criteria, 0, 3) as $criteria)
                                            <span style="font-size: 0.68rem; color: var(--gray-400); margin-left: 0.25rem;">• {{ $criteria }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                            <div style="flex-shrink: 0; text-align: right;">
                                @if($course->tuition_fee)
                                    <div style="font-weight: 800; font-size: 1rem; color: var(--primary);">{{ $course->currency }} {{ number_format($course->tuition_fee) }}</div>
                                    <div style="font-size: 0.65rem; color: var(--gray-400);">tuition fee</div>
                                @endif
                                @if(isset($courseCommissions[$course->id]))
                                    @php $comm = $courseCommissions[$course->id]; @endphp
                                    <div style="margin-top: 0.4rem; padding: 0.3rem 0.6rem; background: linear-gradient(135deg, #ecfdf5, #d1fae5); border-radius: 6px; border: 1px solid #a7f3d0;">
                                        <div style="font-weight: 700; font-size: 0.88rem; color: #059669;">💰 {{ $course->currency ?? 'NPR' }} {{ number_format($comm['amount']) }}</div>
                                        <div style="font-size: 0.62rem; color: #6ee7b7; font-weight: 500;">commission ({{ $comm['display'] }})</div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">📚</div>
                        <h4>No active courses</h4>
                        <p>This college hasn't listed any active courses yet.</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- My Applications to This College --}}
        @if($myApplications->count() > 0)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📋 My Applications to {{ $college->name }}</h3>
            </div>
            <div class="card-body" style="padding: 0;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>App #</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myApplications as $app)
                        <tr>
                            <td><span class="fw-600">{{ $app->application_number }}</span></td>
                            <td>{{ $app->student->user->name ?? 'N/A' }}</td>
                            <td>{{ $app->course->name ?? 'N/A' }}</td>
                            <td>
                                @php
                                    $statusColors = [
                                        'submitted' => 'info', 'under_review' => 'warning',
                                        'documents_requested' => 'warning', 'interview_scheduled' => 'info',
                                        'offer_issued' => 'success', 'accepted_by_student' => 'success',
                                        'fees_paid' => 'success', 'registered' => 'success',
                                        'rejected' => 'danger', 'waitlisted' => 'secondary'
                                    ];
                                    $color = $statusColors[$app->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-{{ $color }}">{{ ucwords(str_replace('_', ' ', $app->status)) }}</span>
                            </td>
                            <td style="font-size: 0.78rem; color: var(--gray-500);">{{ $app->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('consultancy.application.view', $app->id) }}" class="btn btn-outline btn-sm">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    {{-- Right Column --}}
    <div>
        {{-- Quick Info Card --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">ℹ️ Quick Info</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="display: flex; justify-content: space-between; padding-bottom: 0.65rem; border-bottom: 1px solid var(--gray-100);">
                        <span style="font-size: 0.78rem; color: var(--gray-500);">Active Courses</span>
                        <span style="font-size: 0.88rem; font-weight: 700; color: var(--primary);">{{ $college->courses_count }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 0.65rem; border-bottom: 1px solid var(--gray-100);">
                        <span style="font-size: 0.78rem; color: var(--gray-500);">Total Applications</span>
                        <span style="font-size: 0.88rem; font-weight: 700; color: var(--gray-700);">{{ $college->applications_count }}</span>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding-bottom: 0.65rem; border-bottom: 1px solid var(--gray-100);">
                        <span style="font-size: 0.78rem; color: var(--gray-500);">My Applications</span>
                        <span style="font-size: 0.88rem; font-weight: 700; color: var(--gray-700);">{{ $myApplications->count() }}</span>
                    </div>
                    @if($feeRange)
                    <div style="display: flex; justify-content: space-between; padding-bottom: 0.65rem; border-bottom: 1px solid var(--gray-100);">
                        <span style="font-size: 0.78rem; color: var(--gray-500);">Fee Range</span>
                        <span style="font-size: 0.78rem; font-weight: 600; color: var(--gray-700);">{{ $feeRange['currency'] }} {{ number_format($feeRange['min']) }} – {{ number_format($feeRange['max']) }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Program Levels Breakdown --}}
        @if($levelCounts->count() > 0)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🎓 Programs by Level</h3>
            </div>
            <div class="card-body">
                @php
                    $levelIcons = [
                        'certificate' => '📜', 'diploma' => '📄', 'bachelor' => '🎓', 'master' => '🎯', 'phd' => '🔬'
                    ];
                @endphp
                @foreach($levelCounts as $level => $count)
                <div style="display: flex; align-items: center; gap: 0.65rem; padding: 0.5rem 0; {{ !$loop->last ? 'border-bottom: 1px solid var(--gray-100);' : '' }}">
                    <span style="font-size: 1.1rem;">{{ $levelIcons[$level] ?? '📚' }}</span>
                    <span style="flex: 1; font-size: 0.82rem; font-weight: 500; color: var(--gray-700);">{{ ucfirst($level) }}</span>
                    <span style="font-weight: 700; font-size: 0.88rem; color: var(--primary);">{{ $count }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Commission Info Card --}}
        <div class="card" style="border-left: 3px solid #10b981;">
            <div class="card-header">
                <h3 class="card-title">💰 Commission Info</h3>
            </div>
            <div class="card-body">
                @if($defaultCommission)
                    <div style="padding: 0.75rem; background: linear-gradient(135deg, #ecfdf5, #d1fae5); border-radius: 8px; margin-bottom: 0.75rem;">
                        <div style="font-size: 0.72rem; color: #059669; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.15rem;">Default Rate</div>
                        <div style="font-size: 1.25rem; font-weight: 800; color: #047857;">{{ $defaultCommission->getDisplayLabel() }}</div>
                        <div style="font-size: 0.72rem; color: #6ee7b7;">{{ $defaultCommission->type === 'percentage' ? 'of tuition fee per enrollment' : 'flat per enrollment' }}</div>
                    </div>
                @else
                    <div style="padding: 0.75rem; background: var(--gray-50); border-radius: 8px; margin-bottom: 0.75rem;">
                        <div style="font-size: 0.82rem; color: var(--gray-400); text-align: center;">No default commission set</div>
                    </div>
                @endif

                @php
                    $coursesWithCommission = collect($courseCommissions)->count();
                    $totalPotential = collect($courseCommissions)->sum('amount');
                @endphp
                <div style="display: flex; flex-direction: column; gap: 0.5rem; font-size: 0.82rem;">
                    <div style="display: flex; justify-content: space-between; padding-bottom: 0.4rem; border-bottom: 1px solid var(--gray-100);">
                        <span style="color: var(--gray-500);">Courses with Commission</span>
                        <span style="font-weight: 700; color: var(--primary);">{{ $coursesWithCommission }} / {{ $courses->count() }}</span>
                    </div>
                    @if($coursesWithCommission > 0)
                    <div style="display: flex; justify-content: space-between;">
                        <span style="color: var(--gray-500);">Avg. Commission/Student</span>
                        <span style="font-weight: 700; color: #059669;">NPR {{ number_format($totalPotential / max($coursesWithCommission, 1)) }}</span>
                    </div>
                    @endif
                </div>

                <div style="margin-top: 0.75rem; padding: 0.5rem; background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; font-size: 0.72rem; color: #92400e; line-height: 1.5;">
                    💡 Commission is earned when a student you place reaches <strong>Fees Paid</strong> or <strong>Registered</strong> status.
                </div>
            </div>
        </div>

        {{-- Quick Apply --}}
        @if($acceptedStudents->count() > 0 && $courses->count() > 0)
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">🚀 Quick Apply</h3>
            </div>
            <div class="card-body">
                <p style="font-size: 0.78rem; color: var(--gray-400); margin: 0 0 0.75rem;">Submit an application to this college for one of your students.</p>
                @foreach($acceptedStudents->take(5) as $link)
                    @php
                        $student = $link->student;
                        $hasProfile = $student && $student->first_name && $student->phone && $student->address;
                    @endphp
                    @if($student && $hasProfile)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 0.5rem 0; {{ !$loop->last ? 'border-bottom: 1px solid var(--gray-100);' : '' }}">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <div style="width: 28px; height: 28px; border-radius: 50%; background: var(--primary-light); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 0.65rem; font-weight: 700;">
                                {{ strtoupper(substr($student->first_name ?? '', 0, 1)) }}{{ strtoupper(substr($student->last_name ?? '', 0, 1)) }}
                            </div>
                            <span style="font-size: 0.78rem; font-weight: 500; color: var(--gray-700);">{{ $student->first_name }} {{ $student->last_name }}</span>
                        </div>
                        <a href="{{ route('consultancy.application.create', $student->id) }}" class="btn btn-primary btn-sm" style="font-size: 0.68rem; padding: 0.2rem 0.5rem;">Apply →</a>
                    </div>
                    @endif
                @endforeach
            </div>
        </div>
        @endif

        {{-- Contact Card --}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">📞 Contact Information</h3>
            </div>
            <div class="card-body">
                <div style="display: flex; flex-direction: column; gap: 0.65rem;">
                    @if($college->email)
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 0.9rem;">✉️</span>
                        <a href="mailto:{{ $college->email }}" style="font-size: 0.82rem; color: var(--primary); text-decoration: none;">{{ $college->email }}</a>
                    </div>
                    @endif
                    @if($college->phone)
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 0.9rem;">📞</span>
                        <span style="font-size: 0.82rem; color: var(--gray-700);">{{ $college->phone }}</span>
                    </div>
                    @endif
                    @if($college->website)
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 0.9rem;">🌐</span>
                        <a href="{{ $college->website }}" target="_blank" style="font-size: 0.82rem; color: var(--primary); text-decoration: none;">{{ $college->website }} ↗</a>
                    </div>
                    @endif
                    @if($college->address)
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span style="font-size: 0.9rem;">📍</span>
                        <span style="font-size: 0.82rem; color: var(--gray-700);">{{ $college->address }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
function filterCourses(level, btn) {
    // Update tab
    document.querySelectorAll('#levelTabs .pill-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');

    // Filter rows
    document.querySelectorAll('.course-row').forEach(row => {
        if (level === 'all' || row.dataset.level === level) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endsection
