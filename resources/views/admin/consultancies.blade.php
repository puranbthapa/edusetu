@extends('layouts.admin')

@section('title', 'Consultancies')
@section('subtitle', 'Manage all registered education consultancies')

@section('content')

{{-- Status Tabs + Search --}}
<div class="card">
    <div class="card-body" style="padding: 0.75rem 1.25rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div class="pill-tabs">
                <a href="{{ route('admin.consultancies') }}" class="pill-tab {{ !request('status') ? 'active' : '' }}">All ({{ $statusCounts['all'] }})</a>
                <a href="{{ route('admin.consultancies', ['status' => 'verified']) }}" class="pill-tab {{ request('status') == 'verified' ? 'active' : '' }}">✅ Verified ({{ $statusCounts['verified'] }})</a>
                <a href="{{ route('admin.consultancies', ['status' => 'pending']) }}" class="pill-tab {{ request('status') == 'pending' ? 'active' : '' }}">⏳ Pending ({{ $statusCounts['pending'] }})</a>
                <a href="{{ route('admin.consultancies', ['status' => 'suspended']) }}" class="pill-tab {{ request('status') == 'suspended' ? 'active' : '' }}">🚫 Suspended ({{ $statusCounts['suspended'] }})</a>
                <a href="{{ route('admin.consultancies', ['status' => 'rejected']) }}" class="pill-tab {{ request('status') == 'rejected' ? 'active' : '' }}">❌ Rejected ({{ $statusCounts['rejected'] }})</a>
            </div>
            <form method="GET" action="{{ route('admin.consultancies') }}" style="display: flex; gap: 0.35rem;">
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
        @if($consultancies->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>Company</th>
                    <th>City</th>
                    <th>Contact</th>
                    <th>Students</th>
                    <th>Applications</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($consultancies as $cons)
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.65rem;">
                            <div class="entity-avatar" style="width: 36px; height: 36px; font-size: 0.75rem; background: linear-gradient(135deg, #10b981, #059669);">
                                {{ strtoupper(substr($cons->company_name, 0, 2)) }}
                            </div>
                            <div>
                                <a href="{{ route('admin.consultancy.detail', $cons->id) }}" style="font-weight: 600; color: var(--gray-800); text-decoration: none;">{{ $cons->company_name }}</a>
                                <div style="font-size: 0.7rem; color: var(--gray-400);">{{ $cons->registration_number }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $cons->city }}</td>
                    <td>
                        <div style="font-size: 0.78rem;">{{ $cons->user->name ?? 'N/A' }}</div>
                        <div style="font-size: 0.7rem; color: var(--gray-400);">{{ $cons->user->email ?? '' }}</div>
                    </td>
                    <td style="text-align: center;">
                        <span class="fw-700">{{ $cons->studentLinks->where('status', 'accepted')->count() }}</span>
                    </td>
                    <td style="text-align: center;">
                        <span class="fw-700">{{ $cons->applications->count() }}</span>
                    </td>
                    <td>
                        @php $vs = $cons->verification_status; @endphp
                        <span class="badge badge-{{ $vs === 'verified' ? 'success' : ($vs === 'pending' ? 'warning' : ($vs === 'suspended' ? 'secondary' : 'danger')) }} badge-dot">
                            {{ ucfirst($vs) }}
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.25rem; flex-wrap: wrap;">
                            <a href="{{ route('admin.consultancy.detail', $cons->id) }}" class="btn btn-ghost btn-xs">View</a>
                            @if($vs === 'pending')
                                <form method="POST" action="{{ route('admin.consultancy.verify', $cons->id) }}" style="display:inline;">@csrf
                                    <button type="submit" class="btn btn-success btn-xs">Verify</button>
                                </form>
                                <form method="POST" action="{{ route('admin.consultancy.reject', $cons->id) }}" style="display:inline;" onsubmit="return confirm('Reject?')">@csrf
                                    <input type="hidden" name="reason" value="Does not meet criteria">
                                    <button type="submit" class="btn btn-outline-danger btn-xs">Reject</button>
                                </form>
                            @elseif($vs === 'verified')
                                <form method="POST" action="{{ route('admin.account.suspend') }}" style="display:inline;" onsubmit="return confirm('Suspend this consultancy?')">@csrf
                                    <input type="hidden" name="entity_type" value="consultancy">
                                    <input type="hidden" name="entity_id" value="{{ $cons->id }}">
                                    <input type="hidden" name="reason" value="Administrative action">
                                    <button type="submit" class="btn btn-outline-danger btn-xs">Suspend</button>
                                </form>
                            @elseif($vs === 'suspended')
                                <form method="POST" action="{{ route('admin.account.activate') }}" style="display:inline;">@csrf
                                    <input type="hidden" name="entity_type" value="consultancy">
                                    <input type="hidden" name="entity_id" value="{{ $cons->id }}">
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
            <div class="empty-state-icon">🏢</div>
            <h4>No consultancies found</h4>
            <p>Try adjusting your filters or search.</p>
        </div>
        @endif
    </div>
</div>

@endsection
