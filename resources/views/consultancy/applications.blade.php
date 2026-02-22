@extends('layouts.consultancy')

@section('title', 'All Applications')
@section('subtitle', 'Applications submitted by your consultancy')

@section('content')
    @if($applications->isEmpty())
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <div class="empty-state-icon">📋</div>
                    <h4>No Applications Submitted</h4>
                    <p>Start submitting applications for your linked students.</p>
                    <a href="{{ route('consultancy.students') }}" class="btn btn-primary mt-2">View Students to Apply</a>
                </div>
            </div>
        </div>
    @else
        {{-- Quick Stats --}}
        @php
            $statusGroups = [
                'active' => $applications->whereIn('status', ['submitted','under_review','documents_requested','interview_scheduled'])->count(),
                'successful' => $applications->whereIn('status', ['offer_issued','accepted_by_student','fees_paid','registered'])->count(),
                'rejected' => $applications->where('status', 'rejected')->count(),
            ];
        @endphp
        <div class="stats-row" style="grid-template-columns:repeat(4,1fr);">
            <div class="stat-card blue">
                <div class="stat-icon blue">📋</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $applications->count() }}</div>
                    <div class="stat-label">Total Applications</div>
                </div>
            </div>
            <div class="stat-card amber">
                <div class="stat-icon amber">⏳</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $statusGroups['active'] }}</div>
                    <div class="stat-label">In Progress</div>
                </div>
            </div>
            <div class="stat-card emerald">
                <div class="stat-icon emerald">🎓</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $statusGroups['successful'] }}</div>
                    <div class="stat-label">Successful</div>
                </div>
            </div>
            <div class="stat-card red">
                <div class="stat-icon red">✗</div>
                <div class="stat-info">
                    <div class="stat-value">{{ $statusGroups['rejected'] }}</div>
                    <div class="stat-label">Rejected</div>
                </div>
            </div>
        </div>

        {{-- Filter Tabs --}}
        <div class="card">
            <div class="card-header">
                <h3>Applications</h3>
                <div class="pill-tabs" id="filterTabs">
                    <button class="pill-tab active" data-filter="all" onclick="filterApps('all', this)">All ({{ $applications->count() }})</button>
                    <button class="pill-tab" data-filter="active" onclick="filterApps('active', this)">In Progress ({{ $statusGroups['active'] }})</button>
                    <button class="pill-tab" data-filter="successful" onclick="filterApps('successful', this)">Successful ({{ $statusGroups['successful'] }})</button>
                    <button class="pill-tab" data-filter="rejected" onclick="filterApps('rejected', this)">Rejected ({{ $statusGroups['rejected'] }})</button>
                </div>
            </div>
            <div class="card-body-flush">
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>App #</th>
                                <th>Student</th>
                                <th>College</th>
                                <th>Course</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="appTableBody">
                            @foreach($applications as $app)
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
                                $isActive = in_array($app->status, ['submitted','under_review','documents_requested','interview_scheduled']);
                                $isSuccess = in_array($app->status, ['offer_issued','accepted_by_student','fees_paid','registered']);
                                $isRejected = $app->status === 'rejected';
                                $group = $isActive ? 'active' : ($isSuccess ? 'successful' : ($isRejected ? 'rejected' : 'other'));
                            @endphp
                            <tr data-group="{{ $group }}">
                                <td class="fw-600" style="color:var(--primary);">{{ $app->application_number ?? '#' . $app->id }}</td>
                                <td>
                                    <div class="fw-600">{{ $app->student->user->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-muted">{{ $app->student->user->email ?? '' }}</div>
                                </td>
                                <td>
                                    <div class="text-sm fw-600">{{ $app->college->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-muted">{{ $app->college->city ?? '' }}</div>
                                </td>
                                <td>
                                    <div class="text-sm fw-600">{{ $app->course->name ?? 'N/A' }}</div>
                                    <div class="text-xs text-muted">{{ ucfirst($app->course->level ?? '') }}</div>
                                </td>
                                <td>
                                    <span class="badge badge-dot {{ $statusMap[$app->status] ?? 'badge-secondary' }}">
                                        {{ ucwords(str_replace('_', ' ', $app->status)) }}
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
@endsection

@section('scripts')
<script>
function filterApps(filter, btn) {
    // Update active tab
    document.querySelectorAll('#filterTabs .pill-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');

    // Show/hide rows
    document.querySelectorAll('#appTableBody tr').forEach(row => {
        if (filter === 'all' || row.dataset.group === filter) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}
</script>
@endsection
