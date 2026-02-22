@extends('layouts.admin')

@section('title', 'Users')
@section('subtitle', 'Manage all platform users')

@section('content')

{{-- Role Tabs + Search --}}
<div class="card">
    <div class="card-body" style="padding: 0.75rem 1.25rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
            <div class="pill-tabs">
                <a href="{{ route('admin.users') }}" class="pill-tab {{ !request('role') ? 'active' : '' }}">All ({{ $roleCounts['all'] }})</a>
                <a href="{{ route('admin.users', ['role' => 'admin']) }}" class="pill-tab {{ request('role') == 'admin' ? 'active' : '' }}">🛡️ Admin ({{ $roleCounts['admin'] }})</a>
                <a href="{{ route('admin.users', ['role' => 'student']) }}" class="pill-tab {{ request('role') == 'student' ? 'active' : '' }}">🎓 Student ({{ $roleCounts['student'] }})</a>
                <a href="{{ route('admin.users', ['role' => 'consultancy']) }}" class="pill-tab {{ request('role') == 'consultancy' ? 'active' : '' }}">🏢 Consultancy ({{ $roleCounts['consultancy'] }})</a>
                <a href="{{ route('admin.users', ['role' => 'college']) }}" class="pill-tab {{ request('role') == 'college' ? 'active' : '' }}">🏛️ College ({{ $roleCounts['college'] }})</a>
            </div>
            <form method="GET" action="{{ route('admin.users') }}" style="display: flex; gap: 0.35rem;">
                @if(request('role'))<input type="hidden" name="role" value="{{ request('role') }}">@endif
                <input type="text" name="search" class="form-input" placeholder="Name or email..." value="{{ request('search') }}" style="width: 200px; padding: 0.35rem 0.75rem; font-size: 0.78rem;">
                <button type="submit" class="btn btn-primary btn-sm">🔍</button>
            </form>
        </div>
    </div>
</div>

{{-- Users Table --}}
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($users->count() > 0)
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Verified</th>
                    <th>Joined</th>
                    <th>Last Active</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                @php
                    $roleColors = ['admin' => '#6366f1', 'student' => '#8b5cf6', 'consultancy' => '#10b981', 'college' => '#14b8a6'];
                    $roleIcons = ['admin' => '🛡️', 'student' => '🎓', 'consultancy' => '🏢', 'college' => '🏛️'];
                @endphp
                <tr>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.65rem;">
                            <div class="entity-avatar" style="width: 34px; height: 34px; font-size: 0.7rem; background: {{ $roleColors[$user->role] ?? '#94a3b8' }};">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </div>
                            <span style="font-weight: 600;">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="font-size: 0.78rem; color: var(--gray-500);">{{ $user->email }}</td>
                    <td>
                        <span class="badge" style="background: {{ $roleColors[$user->role] ?? '#94a3b8' }}15; color: {{ $roleColors[$user->role] ?? '#94a3b8' }}; border: 1px solid {{ $roleColors[$user->role] ?? '#94a3b8' }}30;">
                            {{ $roleIcons[$user->role] ?? '' }} {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        @if($user->email_verified_at)
                            <span style="color: #10b981; font-size: 0.78rem;">✅ {{ $user->email_verified_at->format('M d, Y') }}</span>
                        @else
                            <span style="color: var(--gray-400); font-size: 0.78rem;">Not verified</span>
                        @endif
                    </td>
                    <td style="font-size: 0.78rem; color: var(--gray-400);">{{ $user->created_at->format('M d, Y') }}</td>
                    <td style="font-size: 0.78rem; color: var(--gray-400);">{{ $user->updated_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <div class="empty-state-icon">👥</div>
            <h4>No users found</h4>
        </div>
        @endif
    </div>
</div>

@endsection