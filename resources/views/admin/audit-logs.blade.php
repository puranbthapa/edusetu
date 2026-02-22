@extends('layouts.admin')

@section('title', 'Audit Logs')
@section('subtitle', 'Track all system activities and changes')

@section('content')

{{-- Filters --}}
<div class="card">
    <div class="card-body" style="padding: 0.75rem 1.25rem;">
        <form method="GET" action="{{ route('admin.audit-logs') }}" style="display: flex; gap: 0.5rem; flex-wrap: wrap; align-items: end;">
            <div>
                <label class="form-label" style="font-size: 0.72rem; margin-bottom: 0.15rem;">Action</label>
                <input type="text" name="action" class="form-input" value="{{ $filters['action'] ?? '' }}" placeholder="e.g. verified" style="width: 150px; padding: 0.35rem 0.75rem; font-size: 0.78rem;">
            </div>
            <div>
                <label class="form-label" style="font-size: 0.72rem; margin-bottom: 0.15rem;">Entity Type</label>
                <input type="text" name="entity_type" class="form-input" value="{{ $filters['entity_type'] ?? '' }}" placeholder="e.g. Consultancy" style="width: 140px; padding: 0.35rem 0.75rem; font-size: 0.78rem;">
            </div>
            <div>
                <label class="form-label" style="font-size: 0.72rem; margin-bottom: 0.15rem;">From</label>
                <input type="date" name="date_from" class="form-input" value="{{ $filters['date_from'] ?? '' }}" style="padding: 0.35rem 0.75rem; font-size: 0.78rem;">
            </div>
            <div>
                <label class="form-label" style="font-size: 0.72rem; margin-bottom: 0.15rem;">To</label>
                <input type="date" name="date_to" class="form-input" value="{{ $filters['date_to'] ?? '' }}" style="padding: 0.35rem 0.75rem; font-size: 0.78rem;">
            </div>
            <button type="submit" class="btn btn-primary btn-sm">🔍 Filter</button>
            <a href="{{ route('admin.audit-logs') }}" class="btn btn-ghost btn-sm">Clear</a>
        </form>
    </div>
</div>

{{-- Logs Table --}}
<div class="card">
    <div class="card-body" style="padding: 0;">
        @if($logs->isEmpty())
        <div class="empty-state">
            <div class="empty-state-icon">📜</div>
            <h4>No audit logs found</h4>
            <p>Try adjusting your filters or check back later.</p>
        </div>
        @else
        <table class="table">
            <thead>
                <tr>
                    <th>Timestamp</th>
                    <th>Action</th>
                    <th>User</th>
                    <th>Entity</th>
                    <th>IP Address</th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                @php
                    $actionColors = [
                        'verified' => 'success', 'rejected' => 'danger', 'suspended' => 'danger',
                        'activated' => 'success', 'created' => 'info', 'updated' => 'warning', 'deleted' => 'danger',
                    ];
                    $color = 'secondary';
                    foreach ($actionColors as $key => $val) {
                        if (str_contains(strtolower($log->action), $key)) { $color = $val; break; }
                    }
                @endphp
                <tr>
                    <td style="font-size: 0.75rem; color: var(--gray-500); white-space: nowrap;">
                        {{ $log->created_at->format('M d, Y') }}<br>
                        <span style="color: var(--gray-400);">{{ $log->created_at->format('H:i:s') }}</span>
                    </td>
                    <td><span class="badge badge-{{ $color }}">{{ $log->action }}</span></td>
                    <td>
                        <div style="font-weight: 600; font-size: 0.82rem;">{{ $log->user->name ?? 'System' }}</div>
                        <div style="font-size: 0.68rem; color: var(--gray-400);">{{ $log->user->email ?? '' }}</div>
                    </td>
                    <td style="font-size: 0.78rem;">
                        @if($log->entity_type)
                            <span style="color: var(--gray-600);">{{ class_basename($log->entity_type) }}</span>
                            <span style="color: var(--gray-400);">#{{ $log->entity_id }}</span>
                        @else
                            <span style="color: var(--gray-400);">—</span>
                        @endif
                    </td>
                    <td style="font-size: 0.72rem; color: var(--gray-400); font-family: monospace;">{{ $log->ip_address ?? '—' }}</td>
                    <td>
                        @if($log->old_values || $log->new_values)
                            <button onclick="this.nextElementSibling.style.display = this.nextElementSibling.style.display === 'none' ? 'block' : 'none'" class="btn btn-ghost btn-xs">Details</button>
                            <div style="display: none; margin-top: 0.35rem; padding: 0.5rem; background: var(--gray-50); border-radius: 4px; font-size: 0.7rem; max-width: 250px; word-break: break-all;">
                                @if($log->old_values)<strong>Old:</strong> {{ is_array($log->old_values) ? json_encode($log->old_values) : $log->old_values }}<br>@endif
                                @if($log->new_values)<strong>New:</strong> {{ is_array($log->new_values) ? json_encode($log->new_values) : $log->new_values }}@endif
                            </div>
                        @else
                            <span style="color: var(--gray-300);">—</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding: 0.75rem 1.25rem;">{{ $logs->links() }}</div>
        @endif
    </div>
</div>

@endsection
