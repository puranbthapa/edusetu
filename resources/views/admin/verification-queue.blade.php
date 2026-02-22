@extends('layouts.admin')

@section('title', 'Verification Queue')
@section('subtitle', 'Review and verify pending institutions')

@section('content')

{{-- Filter Tabs --}}
<div class="card">
    <div class="card-body" style="padding: 0.75rem 1.25rem;">
        <div class="pill-tabs">
            <a href="{{ route('admin.verification-queue', ['type' => 'all']) }}" class="pill-tab {{ $type === 'all' ? 'active' : '' }}">
                All ({{ (isset($queue['consultancies']) ? $queue['consultancies']->count() : 0) + (isset($queue['colleges']) ? $queue['colleges']->count() : 0) }})
            </a>
            <a href="{{ route('admin.verification-queue', ['type' => 'consultancy']) }}" class="pill-tab {{ $type === 'consultancy' ? 'active' : '' }}">
                🏢 Consultancies ({{ isset($queue['consultancies']) ? $queue['consultancies']->count() : 0 }})
            </a>
            <a href="{{ route('admin.verification-queue', ['type' => 'college']) }}" class="pill-tab {{ $type === 'college' ? 'active' : '' }}">
                🏛️ Colleges ({{ isset($queue['colleges']) ? $queue['colleges']->count() : 0 }})
            </a>
        </div>
    </div>
</div>

{{-- Pending Consultancies --}}
@if(isset($queue['consultancies']))
<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏢 Pending Consultancies ({{ $queue['consultancies']->count() }})</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($queue['consultancies']->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">✅</div>
                <h4>All clear</h4>
                <p>No pending consultancy verifications.</p>
            </div>
        @else
            @foreach($queue['consultancies'] as $cons)
            <div class="entity-row" style="flex-wrap: wrap;">
                <div class="entity-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">
                    {{ strtoupper(substr($cons->company_name, 0, 2)) }}
                </div>
                <div style="flex: 1; min-width: 250px;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                        <span style="font-weight: 700; font-size: 0.95rem; color: var(--gray-800);">{{ $cons->company_name }}</span>
                        <span class="badge badge-warning">Pending</span>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.78rem; color: var(--gray-500); margin-bottom: 0.35rem;">
                        <span>📋 Reg: {{ $cons->registration_number }}</span>
                        <span>📍 {{ $cons->city }}</span>
                        <span>📞 {{ $cons->phone }}</span>
                    </div>
                    <div style="font-size: 0.78rem; color: var(--gray-500);">
                        👤 {{ $cons->user->name ?? 'N/A' }} ({{ $cons->user->email ?? '' }})
                    </div>
                    @if($cons->destination_countries && is_array($cons->destination_countries) && count($cons->destination_countries) > 0)
                    <div style="display: flex; gap: 0.25rem; flex-wrap: wrap; margin-top: 0.35rem;">
                        @foreach($cons->destination_countries as $c)
                            <span class="badge badge-info" style="font-size: 0.6rem;">{{ $c }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
                <div style="display: flex; gap: 0.35rem; align-items: flex-start;">
                    <form method="POST" action="{{ route('admin.consultancy.verify', $cons->id) }}">@csrf
                        <button type="submit" class="btn btn-success btn-sm">✅ Verify</button>
                    </form>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="document.getElementById('reject-cons-{{ $cons->id }}').style.display='block'">❌ Reject</button>
                </div>
                {{-- Reject form (hidden by default) --}}
                <div id="reject-cons-{{ $cons->id }}" style="display: none; width: 100%; margin-top: 0.5rem; padding-left: 56px;">
                    <form method="POST" action="{{ route('admin.consultancy.reject', $cons->id) }}" style="display: flex; gap: 0.35rem; align-items: flex-end;">
                        @csrf
                        <div style="flex: 1;">
                            <input type="text" name="reason" class="form-input" placeholder="Reason for rejection..." required style="padding: 0.4rem 0.75rem; font-size: 0.78rem;">
                        </div>
                        <button type="submit" class="btn btn-danger btn-sm">Confirm Reject</button>
                        <button type="button" class="btn btn-outline btn-sm" onclick="this.closest('[id^=reject-cons]').style.display='none'">Cancel</button>
                    </form>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endif

{{-- Pending Colleges --}}
@if(isset($queue['colleges']))
<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏛️ Pending Colleges ({{ $queue['colleges']->count() }})</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($queue['colleges']->isEmpty())
            <div class="empty-state">
                <div class="empty-state-icon">✅</div>
                <h4>All clear</h4>
                <p>No pending college verifications.</p>
            </div>
        @else
            @foreach($queue['colleges'] as $col)
            <div class="entity-row">
                <div class="entity-avatar" style="background: linear-gradient(135deg, #14b8a6, #0d9488);">
                    {{ strtoupper(substr($col->name, 0, 2)) }}
                </div>
                <div style="flex: 1; min-width: 250px;">
                    <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                        <span style="font-weight: 700; font-size: 0.95rem; color: var(--gray-800);">{{ $col->name }}</span>
                        <span class="badge badge-warning">Pending</span>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.78rem; color: var(--gray-500);">
                        <span>📍 {{ $col->city }}, {{ $col->country }}</span>
                        <span>📞 {{ $col->phone }}</span>
                        <span>👤 {{ $col->user->name ?? '' }} ({{ $col->user->email ?? '' }})</span>
                    </div>
                </div>
                <div>
                    <form method="POST" action="{{ route('admin.college.verify', $col->id) }}">@csrf
                        <button type="submit" class="btn btn-success btn-sm">✅ Verify</button>
                    </form>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endif

@endsection
