@extends('layouts.admin')

@section('title', 'All Applications')
@section('subtitle', 'Monitor all applications across the platform')

@section('content')

{{-- Status Tabs + Search --}}
<div class="card">
    <div class="card-body" style="padding: 0.75rem 1.25rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div class="pill-tabs">
                <a href="{{ route('admin.applications') }}" class="pill-tab {{ !request('status') ? 'active' : '' }}">All ({{ $statusCounts['all'] }})</a>
                <a href="{{ route('admin.applications', ['status' => 'submitted']) }}" class="pill-tab {{ request('status') == 'submitted' ? 'active' : '' }}">📋 Submitted ({{ $statusCounts['submitted'] }})</a>
                <a href="{{ route('admin.applications', ['status' => 'under_review']) }}" class="pill-tab {{ request('status') == 'under_review' ? 'active' : '' }}">🔍 Review ({{ $statusCounts['under_review'] }})</a>
                <a href="{{ route('admin.applications', ['status' => 'offer_issued']) }}" class="pill-tab {{ request('status') == 'offer_issued' ? 'active' : '' }}">🎉 Offers ({{ $statusCounts['offer_issued'] }})</a>
                <a href="{{ route('admin.applications', ['status' => 'rejected']) }}" class="pill-tab {{ request('status') == 'rejected' ? 'active' : '' }}">❌ Rejected ({{ $statusCounts['rejected'] }})</a>
                <a href="{{ route('admin.applications', ['status' => 'registered']) }}" class="pill-tab {{ request('status') == 'registered' ? 'active' : '' }}">✅ Registered ({{ $statusCounts['registered'] }})</a>
            </div>
            <form method="GET" action="{{ route('admin.applications') }}" style="display: flex; gap: 0.35rem;">
                @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <input type="text" name="search" class="form-input" placeholder="App#, student, college..." value="{{ request('search') }}" style="width: 220px; padding: 0.35rem 0.75rem; font-size: 0.78rem;">
                <button type="submit" class="btn btn-primary btn-sm">🔍</button>
            </form>
        </div>
    </div>
</div>

{{-- Applications Table --}}
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($applications->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Application</th>
                    <th>Student</th>
                    <th>Consultancy</th>
                    <th>College</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($applications as $app)
                <tr>
                    <td>
                        <a href="{{ route('admin.application.view', $app->id) }}" style="font-weight: 700; color: var(--primary); text-decoration: none; font-size: 0.78rem;">
                            {{ $app->application_number }}
                        </a>
                    </td>
                    <td>
                        <div style="font-weight: 600; font-size: 0.82rem;">{{ $app->student->user->name ?? 'N/A' }}</div>
                        <div style="font-size: 0.68rem; color: var(--gray-400);">{{ $app->student->user->email ?? '' }}</div>
                    </td>
                    <td>
                        @if($app->consultancy)
                            <a href="{{ route('admin.consultancy.detail', $app->consultancy->id) }}" style="font-size: 0.82rem; color: var(--gray-700); text-decoration: none;">
                                {{ Str::limit($app->consultancy->company_name, 20) }}
                            </a>
                        @else
                            <span style="color: var(--gray-400);">—</span>
                        @endif
                    </td>
                    <td>
                        @if($app->college)
                            <a href="{{ route('admin.college.detail', $app->college->id) }}" style="font-size: 0.82rem; color: var(--gray-700); text-decoration: none;">
                                {{ Str::limit($app->college->name, 20) }}
                            </a>
                        @else
                            <span style="color: var(--gray-400);">—</span>
                        @endif
                    </td>
                    <td style="font-size: 0.78rem;">{{ Str::limit($app->course->name ?? 'N/A', 22) }}</td>
                    <td>
                        @php
                            $sc = [
                                'submitted' => 'warning', 'under_review' => 'info', 'documents_requested' => 'warning',
                                'interview_scheduled' => 'info', 'offer_issued' => 'success', 'accepted_by_student' => 'success',
                                'fees_paid' => 'success', 'registered' => 'success', 'rejected' => 'danger', 'waitlisted' => 'secondary',
                            ];
                        @endphp
                        <span class="badge badge-{{ $sc[$app->status] ?? 'secondary' }} badge-dot">
                            {{ str_replace('_', ' ', ucfirst($app->status)) }}
                        </span>
                    </td>
                    <td style="font-size: 0.75rem; color: var(--gray-400); white-space: nowrap;">{{ $app->created_at->format('M d, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.application.view', $app->id) }}" class="btn btn-ghost btn-xs">View →</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-state-icon">📋</div>
            <h4>No applications found</h4>
            <p>No applications match your current filters.</p>
        </div>
        @endif
    </div>
</div>

@endsection