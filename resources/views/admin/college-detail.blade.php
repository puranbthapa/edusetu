@extends('layouts.admin')

@section('title', 'College Detail')
@section('subtitle')
<a href="{{ route('admin.colleges') }}" style="color: var(--gray-400); text-decoration: none;">Colleges</a> → {{ $college->name }}
@endsection

@section('content')

{{-- Header Card --}}
<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div class="entity-avatar" style="width: 56px; height: 56px; font-size: 1.1rem; background: linear-gradient(135deg, #14b8a6, #0d9488);">
                    {{ strtoupper(substr($college->name, 0, 2)) }}
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.15rem; color: var(--gray-800);">{{ $college->name }}</h3>
                    <div style="font-size: 0.78rem; color: var(--gray-400); margin-top: 0.15rem;">
                        {{ $college->city }}, {{ $college->country }}
                        @if($college->website) &bull; <a href="{{ $college->website }}" target="_blank" style="color: var(--primary);">{{ $college->website }}</a>@endif
                    </div>
                    <div style="margin-top: 0.35rem;">
                        @php $vs = $college->verification_status; @endphp
                        <span class="badge badge-{{ $vs === 'verified' ? 'success' : ($vs === 'pending' ? 'warning' : 'danger') }} badge-dot">{{ ucfirst($vs) }}</span>
                    </div>
                </div>
            </div>
            <div style="display: flex; gap: 0.35rem;">
                @if($vs === 'pending')
                    <form method="POST" action="{{ route('admin.college.verify', $college->id) }}">@csrf
                        <button type="submit" class="btn btn-success btn-sm">✅ Verify</button>
                    </form>
                @elseif($vs === 'verified')
                    <form method="POST" action="{{ route('admin.account.suspend') }}" onsubmit="return confirm('Suspend?')">@csrf
                        <input type="hidden" name="entity_type" value="college">
                        <input type="hidden" name="entity_id" value="{{ $college->id }}">
                        <input type="hidden" name="reason" value="Administrative action">
                        <button type="submit" class="btn btn-outline-danger btn-sm">🚫 Suspend</button>
                    </form>
                @elseif($vs === 'suspended')
                    <form method="POST" action="{{ route('admin.account.activate') }}">@csrf
                        <input type="hidden" name="entity_type" value="college">
                        <input type="hidden" name="entity_id" value="{{ $college->id }}">
                        <input type="hidden" name="reason" value="Reactivated">
                        <button type="submit" class="btn btn-success btn-sm">Activate</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Stats & Commission --}}
<div class="grid grid-3">
    <div class="stat-card" style="border-left: 3px solid #14b8a6;">
        <div class="stat-value">{{ $college->courses_count }}</div>
        <div class="stat-label">Active Courses</div>
    </div>
    <div class="stat-card" style="border-left: 3px solid #6366f1;">
        <div class="stat-value">{{ $college->applications_count }}</div>
        <div class="stat-label">Total Applications</div>
    </div>
    <div class="stat-card" style="border-left: 3px solid #f59e0b;">
        <div class="stat-value">{{ $college->courses->count() }}</div>
        <div class="stat-label">All Courses (inc. inactive)</div>
    </div>
</div>

{{-- Commission Summary --}}
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header"><h3 class="card-title">Default Commission Rate</h3></div>
    <div class="card-body">
        @php $defaultCommission = $college->defaultCommission; @endphp
        @if($defaultCommission)
            <span style="font-weight: 600; color: #14b8a6;">{{ $defaultCommission->getDisplayLabel() }}</span>
            <span style="color: var(--gray-500);">({{ $defaultCommission->type === 'percentage' ? 'of tuition fee' : 'flat per application' }})</span>
        @else
            <span style="color: var(--gray-400);">No default commission set for this college.</span>
        @endif
    </div>
</div>

{{-- Info --}}
<div class="grid grid-2">
    <div class="card">
        <div class="card-header"><h3 class="card-title">College Information</h3></div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item"><span class="info-label">Name</span><span class="info-value">{{ $college->name }}</span></div>
                <div class="info-item"><span class="info-label">Contact</span><span class="info-value">{{ $college->user->name ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Email</span><span class="info-value">{{ $college->user->email ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Phone</span><span class="info-value">{{ $college->phone ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">City</span><span class="info-value">{{ $college->city }}</span></div>
                <div class="info-item"><span class="info-label">Country</span><span class="info-value">{{ $college->country }}</span></div>
                <div class="info-item"><span class="info-label">Website</span><span class="info-value">{{ $college->website ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Registered</span><span class="info-value">{{ $college->created_at->format('M d, Y') }}</span></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3 class="card-title">Description</h3></div>
        <div class="card-body">
            <p style="font-size: 0.82rem; color: var(--gray-600);">{{ $college->description ?? 'No description provided.' }}</p>
        </div>
    </div>
</div>

{{-- Courses --}}
<div class="card">
    <div class="card-header"><h3 class="card-title">Courses ({{ $college->courses->count() }})</h3></div>
    <div class="card-body" style="padding: 0;">
        @if($college->courses->count() > 0)
        <table class="table">
            <thead>
                <tr><th>Course</th><th>Level</th><th>Duration</th><th>Fee</th><th>Commission</th><th>Status</th></tr>
            </thead>
            <tbody>
                @foreach($college->courses as $course)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $course->name }}</div>
                        @if($course->department)<div style="font-size: 0.7rem; color: var(--gray-400);">{{ $course->department }}</div>@endif
                    </td>
                    <td>{{ ucfirst($course->level ?? 'N/A') }}</td>
                    <td>{{ $course->duration ?? 'N/A' }}</td>
                    <td>{{ $course->tuition_fee ? number_format($course->tuition_fee) : 'N/A' }}</td>
                    <td>
                        @php
                            $commission = $course->commissionStructure ?: $college->defaultCommission;
                        @endphp
                        @if($commission)
                            <span style="font-weight: 500; color: #0d9488;">{{ $commission->getDisplayLabel() }}</span>
                            <span style="color: var(--gray-400); font-size: 0.8em;">{{ $commission->type === 'percentage' ? 'of fee' : 'flat' }}</span>
                        @else
                            <span style="color: var(--gray-400);">N/A</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $course->is_active ? 'success' : 'secondary' }} badge-dot">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state" style="padding: 1.5rem;"><h4>No courses added</h4></div>
        @endif
    </div>
</div>

{{-- Applications --}}
<div class="card">
    <div class="card-header"><h3 class="card-title">Applications ({{ $college->applications->count() }})</h3></div>
    <div class="card-body" style="padding: 0;">
        @if($college->applications->count() > 0)
        <table class="table">
            <thead>
                <tr><th>App #</th><th>Student</th><th>Consultancy</th><th>Course</th><th>Status</th><th>Date</th><th></th></tr>
            </thead>
            <tbody>
                @foreach($college->applications as $app)
                <tr>
                    <td><span style="font-weight: 600; font-size: 0.78rem;">{{ $app->application_number }}</span></td>
                    <td>{{ $app->student->user->name ?? 'N/A' }}</td>
                    <td>{{ $app->consultancy->company_name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($app->course->name ?? 'N/A', 25) }}</td>
                    <td>
                        @php $sc = ['submitted'=>'warning','under_review'=>'info','offer_issued'=>'success','rejected'=>'danger','registered'=>'success']; @endphp
                        <span class="badge badge-{{ $sc[$app->status] ?? 'secondary' }} badge-dot">{{ str_replace('_',' ',ucfirst($app->status)) }}</span>
                    </td>
                    <td style="font-size: 0.78rem; color: var(--gray-400);">{{ $app->created_at->format('M d, Y') }}</td>
                    <td><a href="{{ route('admin.application.view', $app->id) }}" class="btn btn-ghost btn-xs">View</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state" style="padding: 1.5rem;"><h4>No applications yet</h4></div>
        @endif
    </div>
</div>

@endsection