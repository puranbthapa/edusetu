@extends('layouts.college')

@section('title', 'Dashboard')
@section('subtitle', 'Welcome back, ' . ($college->name ?? 'College'))

@section('content')
    {{-- KPI Row --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['total'] ?? 0 }}</div>
                <div class="stat-label">Total Applications</div>
                <div class="stat-change {{ $weeklyApps > 0 ? 'up' : 'neutral' }}">
                    {{ $weeklyApps > 0 ? '+' . $weeklyApps . ' this week' : 'No new this week' }}
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">🆕</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['submitted'] ?? 0 }}</div>
                <div class="stat-label">Pending Review</div>
                @if(($statistics['submitted'] ?? 0) > 0)
                    <div class="stat-change up">Requires attention</div>
                @endif
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="stat-value">{{ $statistics['offer_issued'] ?? 0 }}</div>
                <div class="stat-label">Offers Issued</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">📚</div>
            <div class="stat-info">
                <div class="stat-value">{{ $activeCourses }}<span style="font-size:0.9rem;color:var(--gray-400);font-weight:400;">/{{ $totalCourses }}</span></div>
                <div class="stat-label">Active Courses</div>
                <div class="stat-change neutral">{{ number_format($totalSeats) }} total seats</div>
            </div>
        </div>
    </div>

    <div class="grid-3-1 mb-6">
        {{-- Application Pipeline --}}
        <div class="card">
            <div class="card-header">
                <h3>Application Pipeline</h3>
                <a href="{{ route('college.applications') }}" class="btn btn-ghost btn-sm">View All →</a>
            </div>
            <div class="card-body">
                @php
                    $pipeline = [
                        ['key' => 'submitted', 'label' => 'Submitted', 'color' => 'var(--info)', 'bg' => 'var(--info-light)'],
                        ['key' => 'under_review', 'label' => 'Under Review', 'color' => 'var(--warning)', 'bg' => 'var(--warning-light)'],
                        ['key' => 'offer_issued', 'label' => 'Offer Issued', 'color' => 'var(--success)', 'bg' => 'var(--success-light)'],
                        ['key' => 'rejected', 'label' => 'Rejected', 'color' => 'var(--danger)', 'bg' => 'var(--danger-light)'],
                    ];
                    $total = max(array_sum($statusBreakdown), 1);
                @endphp

                {{-- Visual bar --}}
                <div style="display:flex;height:12px;border-radius:6px;overflow:hidden;margin-bottom:1.5rem;background:var(--gray-100);">
                    @foreach($pipeline as $stage)
                        @php $count = $statusBreakdown[$stage['key']] ?? 0; $pct = round(($count / $total) * 100); @endphp
                        @if($pct > 0)
                            <div style="width:{{ $pct }}%;background:{{ $stage['color'] }};transition:width 0.5s;" title="{{ $stage['label'] }}: {{ $count }}"></div>
                        @endif
                    @endforeach
                    @php
                        $otherStatuses = array_diff_key($statusBreakdown, array_flip(array_column($pipeline, 'key')));
                        $otherCount = array_sum($otherStatuses);
                        $otherPct = round(($otherCount / $total) * 100);
                    @endphp
                    @if($otherPct > 0)
                        <div style="width:{{ $otherPct }}%;background:var(--gray-400);" title="Other: {{ $otherCount }}"></div>
                    @endif
                </div>

                {{-- Status breakdown cards --}}
                <div style="display:grid;grid-template-columns:repeat(2, 1fr);gap:0.75rem;">
                    @foreach($pipeline as $stage)
                        @php $count = $statusBreakdown[$stage['key']] ?? 0; @endphp
                        <a href="{{ route('college.applications', ['status' => $stage['key']]) }}" style="text-decoration:none;display:flex;align-items:center;gap:0.75rem;padding:0.75rem 1rem;border-radius:var(--radius);border:1px solid var(--gray-200);transition:all 0.15s;">
                            <div style="width:40px;height:40px;border-radius:var(--radius);background:{{ $stage['bg'] }};display:flex;align-items:center;justify-content:center;font-weight:700;color:{{ $stage['color'] }};font-size:1rem;">{{ $count }}</div>
                            <div>
                                <div style="font-size:0.8rem;font-weight:600;color:var(--gray-800);">{{ $stage['label'] }}</div>
                                <div style="font-size:0.7rem;color:var(--gray-400);">{{ $total > 0 ? round(($count / $total) * 100) : 0 }}% of total</div>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if($otherCount > 0)
                    <div style="margin-top:0.75rem;padding:0.5rem 0.75rem;font-size:0.78rem;color:var(--gray-500);background:var(--gray-50);border-radius:var(--radius);">
                        + {{ $otherCount }} in other statuses
                        @foreach($otherStatuses as $s => $c)
                            <span class="badge badge-secondary" style="margin-left:0.3rem;">{{ ucwords(str_replace('_', ' ', $s)) }}: {{ $c }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        {{-- Top Courses --}}
        <div class="card">
            <div class="card-header">
                <h3>Top Courses</h3>
                <a href="{{ route('college.courses') }}" class="btn btn-ghost btn-sm">Manage →</a>
            </div>
            <div class="card-body" style="padding:0.75rem 1rem;">
                @if($topCourses->isEmpty())
                    <div class="empty-state" style="padding:2rem 1rem;">
                        <div class="empty-state-icon">📚</div>
                        <p>No courses yet</p>
                    </div>
                @else
                    @foreach($topCourses as $course)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.7rem 0.5rem;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-100);' : '' }}">
                            <div>
                                <div style="font-size:0.85rem;font-weight:600;color:var(--gray-800);">{{ $course->name }}</div>
                                <div style="font-size:0.7rem;color:var(--gray-400);">{{ ucfirst($course->level) }} · {{ $course->code ?? 'N/A' }}</div>
                            </div>
                            <div style="text-align:right;">
                                <span style="font-size:1rem;font-weight:700;color:var(--primary);">{{ $course->applications_count }}</span>
                                <div style="font-size:0.65rem;color:var(--gray-400);">apps</div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- Recent Applications Table --}}
    <div class="card">
        <div class="card-header">
            <h3>Recent Applications</h3>
            <div style="display:flex;gap:0.5rem;">
                <a href="{{ route('college.applications', ['status' => 'submitted']) }}" class="btn btn-sm btn-primary">Review New</a>
                <a href="{{ route('college.applications') }}" class="btn btn-sm btn-outline">View All</a>
            </div>
        </div>
        <div class="card-body-flush">
            @if($recentApplications->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">📭</div>
                    <h4>No applications yet</h4>
                    <p>Applications submitted by consultancies will appear here for your review.</p>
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
                                <th>Date</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentApplications as $app)
                                <tr>
                                    <td>
                                        <span style="font-weight:600;color:var(--gray-900);">{{ $app->application_number }}</span>
                                    </td>
                                    <td>
                                        <div style="font-weight:500;">{{ $app->student->user->name ?? 'N/A' }}</div>
                                        <div style="font-size:0.7rem;color:var(--gray-400);">{{ $app->student->user->email ?? '' }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $app->course->name ?? 'N/A' }}</div>
                                        <div style="font-size:0.7rem;color:var(--gray-400);">{{ ucfirst($app->course->level ?? '') }}</div>
                                    </td>
                                    <td style="font-size:0.8rem;">{{ $app->consultancy->company_name ?? 'N/A' }}</td>
                                    <td>
                                        @php
                                            $statusMap = [
                                                'submitted' => ['badge-info badge-dot', 'Submitted'],
                                                'under_review' => ['badge-warning badge-dot', 'Under Review'],
                                                'documents_requested' => ['badge-warning', 'Docs Requested'],
                                                'interview_scheduled' => ['badge-primary', 'Interview'],
                                                'offer_issued' => ['badge-success badge-dot', 'Offer Issued'],
                                                'accepted_by_student' => ['badge-success', 'Accepted'],
                                                'fees_paid' => ['badge-success', 'Fees Paid'],
                                                'registered' => ['badge-success', 'Registered'],
                                                'rejected' => ['badge-danger badge-dot', 'Rejected'],
                                                'waitlisted' => ['badge-secondary', 'Waitlisted'],
                                            ];
                                            $s = $statusMap[$app->status] ?? ['badge-secondary', ucfirst($app->status)];
                                        @endphp
                                        <span class="badge {{ $s[0] }}">{{ $s[1] }}</span>
                                    </td>
                                    <td style="font-size:0.8rem;color:var(--gray-500);">{{ $app->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('college.application.view', $app->id) }}" class="btn btn-xs btn-outline">Review</a>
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
