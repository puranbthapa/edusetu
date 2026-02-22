@extends('layouts.admin')

@section('title', 'Consultancy Detail')
@section('subtitle')
<a href="{{ route('admin.consultancies') }}" style="color: var(--gray-400); text-decoration: none;">Consultancies</a> → {{ $consultancy->company_name }}
@endsection

@section('content')

{{-- Header Card --}}
<div class="card">
    <div class="card-body">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 1rem;">
            <div style="display: flex; gap: 1rem; align-items: center;">
                <div class="entity-avatar" style="width: 56px; height: 56px; font-size: 1.1rem; background: linear-gradient(135deg, #10b981, #059669);">
                    {{ strtoupper(substr($consultancy->company_name, 0, 2)) }}
                </div>
                <div>
                    <h3 style="margin: 0; font-size: 1.15rem; color: var(--gray-800);">{{ $consultancy->company_name }}</h3>
                    <div style="font-size: 0.78rem; color: var(--gray-400); margin-top: 0.15rem;">
                        {{ $consultancy->city }}, {{ $consultancy->country }} &bull; Reg: {{ $consultancy->registration_number ?? 'N/A' }}
                    </div>
                    <div style="margin-top: 0.35rem;">
                        @php $vs = $consultancy->verification_status; @endphp
                        <span class="badge badge-{{ $vs === 'verified' ? 'success' : ($vs === 'pending' ? 'warning' : 'danger') }} badge-dot">{{ ucfirst($vs) }}</span>
                    </div>
                </div>
            </div>
            <div style="display: flex; gap: 0.35rem;">
                @if($vs === 'pending')
                    <form method="POST" action="{{ route('admin.consultancy.verify', $consultancy->id) }}">@csrf
                        <button type="submit" class="btn btn-success btn-sm">✅ Verify</button>
                    </form>
                    <form method="POST" action="{{ route('admin.consultancy.reject', $consultancy->id) }}">@csrf
                        <input type="hidden" name="reason" value="Does not meet requirements">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Reject</button>
                    </form>
                @elseif($vs === 'verified')
                    <form method="POST" action="{{ route('admin.account.suspend') }}" onsubmit="return confirm('Suspend this consultancy?')">@csrf
                        <input type="hidden" name="entity_type" value="consultancy">
                        <input type="hidden" name="entity_id" value="{{ $consultancy->id }}">
                        <input type="hidden" name="reason" value="Administrative action">
                        <button type="submit" class="btn btn-outline-danger btn-sm">🚫 Suspend</button>
                    </form>
                @elseif($vs === 'suspended')
                    <form method="POST" action="{{ route('admin.account.activate') }}">@csrf
                        <input type="hidden" name="entity_type" value="consultancy">
                        <input type="hidden" name="entity_id" value="{{ $consultancy->id }}">
                        <input type="hidden" name="reason" value="Reactivated">
                        <button type="submit" class="btn btn-success btn-sm">Activate</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-3">
    <div class="stat-card" style="border-left: 3px solid #6366f1;">
        <div class="stat-value">{{ $consultancy->accepted_students_count }}</div>
        <div class="stat-label">Accepted Students</div>
    </div>
    <div class="stat-card" style="border-left: 3px solid #f59e0b;">
        <div class="stat-value">{{ $consultancy->pending_requests_count }}</div>
        <div class="stat-label">Pending Requests</div>
    </div>
    <div class="stat-card" style="border-left: 3px solid #10b981;">
        <div class="stat-value">{{ $consultancy->applications_count }}</div>
        <div class="stat-label">Total Applications</div>
    </div>
</div>

{{-- Info Grid --}}
<div class="grid grid-2">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Company Information</h3>
        </div>
        <div class="card-body">
            <div class="info-grid">
                <div class="info-item"><span class="info-label">Company Name</span><span class="info-value">{{ $consultancy->company_name }}</span></div>
                <div class="info-item"><span class="info-label">Owner</span><span class="info-value">{{ $consultancy->user->name ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Email</span><span class="info-value">{{ $consultancy->user->email ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Phone</span><span class="info-value">{{ $consultancy->phone ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">City</span><span class="info-value">{{ $consultancy->city }}</span></div>
                <div class="info-item"><span class="info-label">Country</span><span class="info-value">{{ $consultancy->country }}</span></div>
                <div class="info-item"><span class="info-label">Registration #</span><span class="info-value">{{ $consultancy->registration_number ?? 'N/A' }}</span></div>
                <div class="info-item"><span class="info-label">Established</span><span class="info-value">{{ $consultancy->established_year ?? 'N/A' }}</span></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Services & Specialization</h3>
        </div>
        <div class="card-body">
            @if($consultancy->description)
                <p style="font-size: 0.82rem; color: var(--gray-600); margin-bottom: 1rem;">{{ $consultancy->description }}</p>
            @endif
            @if($consultancy->destination_countries)
                <div style="margin-bottom: 0.75rem;">
                    <span style="font-size: 0.72rem; font-weight: 600; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.03em;">Destination Countries</span>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 0.35rem;">
                        @foreach((is_array($consultancy->destination_countries) ? $consultancy->destination_countries : explode(',', $consultancy->destination_countries)) as $c)
                            <span class="badge badge-info">{{ trim($c) }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
            @if($consultancy->services_offered)
                <div>
                    <span style="font-size: 0.72rem; font-weight: 600; color: var(--gray-500); text-transform: uppercase; letter-spacing: 0.03em;">Services</span>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.35rem; margin-top: 0.35rem;">
                        @foreach((is_array($consultancy->services_offered) ? $consultancy->services_offered : explode(',', $consultancy->services_offered)) as $sv)
                            <span class="badge badge-secondary">{{ trim($sv) }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Student Links --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Linked Students ({{ $consultancy->studentLinks->count() }})</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($consultancy->studentLinks->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Email</th>
                    <th>Link Status</th>
                    <th>Linked Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consultancy->studentLinks as $link)
                <tr>
                    <td style="font-weight: 600;">{{ $link->student->user->name ?? 'N/A' }}</td>
                    <td style="font-size: 0.78rem; color: var(--gray-400);">{{ $link->student->user->email ?? '' }}</td>
                    <td>
                        <span class="badge badge-{{ $link->status === 'accepted' ? 'success' : ($link->status === 'pending' ? 'warning' : 'danger') }} badge-dot">{{ ucfirst($link->status) }}</span>
                    </td>
                    <td style="font-size: 0.78rem; color: var(--gray-400);">{{ $link->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state" style="padding: 1.5rem;"><h4>No linked students</h4></div>
        @endif
    </div>
</div>

{{-- Applications --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Applications ({{ $consultancy->applications->count() }})</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($consultancy->applications->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>App #</th>
                    <th>Student</th>
                    <th>College</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($consultancy->applications as $app)
                <tr>
                    <td><span style="font-weight: 600; font-size: 0.78rem;">{{ $app->application_number }}</span></td>
                    <td>{{ $app->student->user->name ?? 'N/A' }}</td>
                    <td>{{ $app->college->name ?? 'N/A' }}</td>
                    <td>{{ Str::limit($app->course->name ?? 'N/A', 25) }}</td>
                    <td>
                        @php
                            $sc = ['submitted'=>'warning','under_review'=>'info','offer_issued'=>'success','rejected'=>'danger','registered'=>'success'];
                        @endphp
                        <span class="badge badge-{{ $sc[$app->status] ?? 'secondary' }} badge-dot">{{ str_replace('_', ' ', ucfirst($app->status)) }}</span>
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