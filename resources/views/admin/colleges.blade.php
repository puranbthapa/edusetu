@extends('layouts.admin')

@section('title', 'Colleges')
@section('subtitle', 'Manage all registered colleges and universities')

@section('content')

{{-- Status Tabs + Search --}}
<div class="card">
    <div class="card-body" style="padding: 0.75rem 1.25rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div class="pill-tabs">
                <a href="{{ route('admin.colleges') }}" class="pill-tab {{ !request('status') ? 'active' : '' }}">All ({{ $statusCounts['all'] }})</a>
                <a href="{{ route('admin.colleges', ['status' => 'verified']) }}" class="pill-tab {{ request('status') == 'verified' ? 'active' : '' }}">✅ Verified ({{ $statusCounts['verified'] }})</a>
                <a href="{{ route('admin.colleges', ['status' => 'pending']) }}" class="pill-tab {{ request('status') == 'pending' ? 'active' : '' }}">⏳ Pending ({{ $statusCounts['pending'] }})</a>
                <a href="{{ route('admin.colleges', ['status' => 'suspended']) }}" class="pill-tab {{ request('status') == 'suspended' ? 'active' : '' }}">🚫 Suspended ({{ $statusCounts['suspended'] }})</a>
            </div>
            <form method="GET" action="{{ route('admin.colleges') }}" style="display: flex; gap: 0.35rem;">
                @if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
                <input type="text" name="search" class="form-input" placeholder="Search..." value="{{ request('search') }}" style="width: 200px; padding: 0.35rem 0.75rem; font-size: 0.78rem;">
                <button type="submit" class="btn btn-primary btn-sm">🔍</button>
            </form>
        </div>
    </div>
</div>

{{-- List --}}
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($colleges->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>College</th>
                    <th>Location</th>
                    <th>Contact</th>
                    <th>Courses</th>
                    <th>Applications</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($colleges as $col)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.65rem;">
                            <div class="entity-avatar" style="width: 36px; height: 36px; font-size: 0.75rem; background: linear-gradient(135deg, #14b8a6, #0d9488);">
                                {{ strtoupper(substr($col->name, 0, 2)) }}
                            </div>
                            <div>
                                <a href="{{ route('admin.college.detail', $col->id) }}" style="font-weight: 600; color: var(--gray-800); text-decoration: none;">{{ Str::limit($col->name, 30) }}</a>
                                @if($col->website)
                                    <div style="font-size: 0.68rem; color: var(--gray-400);">{{ Str::limit($col->website, 25) }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>{{ $col->city }}, {{ $col->country }}</td>
                    <td>
                        <div style="font-size: 0.78rem;">{{ $col->user->name ?? 'N/A' }}</div>
                        <div style="font-size: 0.7rem; color: var(--gray-400);">{{ $col->user->email ?? '' }}</div>
                    </td>
                    <td style="text-align: center;">
                        <span class="fw-700">{{ $col->courses_count }}</span>
                    </td>
                    <td style="text-align: center;">
                        <span class="fw-700">{{ $col->applications_count }}</span>
                    </td>
                    <td>
                        @php $vs = $col->verification_status; @endphp
                        <span class="badge badge-{{ $vs === 'verified' ? 'success' : ($vs === 'pending' ? 'warning' : 'danger') }} badge-dot">
                            {{ ucfirst($vs) }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.25rem; flex-wrap: wrap;">
                            <a href="{{ route('admin.college.detail', $col->id) }}" class="btn btn-ghost btn-xs">View</a>
                            @if($vs === 'pending')
                                <form method="POST" action="{{ route('admin.college.verify', $col->id) }}" style="display:inline;">@csrf
                                    <button type="submit" class="btn btn-success btn-xs">Verify</button>
                                </form>
                            @elseif($vs === 'verified')
                                <form method="POST" action="{{ route('admin.account.suspend') }}" style="display:inline;" onsubmit="return confirm('Suspend?')">@csrf
                                    <input type="hidden" name="entity_type" value="college">
                                    <input type="hidden" name="entity_id" value="{{ $col->id }}">
                                    <input type="hidden" name="reason" value="Administrative action">
                                    <button type="submit" class="btn btn-outline-danger btn-xs">Suspend</button>
                                </form>
                            @elseif($vs === 'suspended')
                                <form method="POST" action="{{ route('admin.account.activate') }}" style="display:inline;">@csrf
                                    <input type="hidden" name="entity_type" value="college">
                                    <input type="hidden" name="entity_id" value="{{ $col->id }}">
                                    <input type="hidden" name="reason" value="Reactivated">
                                    <button type="submit" class="btn btn-success btn-xs">Activate</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-state-icon">🏛️</div>
            <h4>No colleges found</h4>
        </div>
        @endif
    </div>
</div>

@endsection
