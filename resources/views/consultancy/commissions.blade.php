@extends('layouts.consultancy')

@section('title', 'Commission Earnings')
@section('subtitle', 'Track your commission earnings from college partners')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Earnings Summary --}}
    <div class="stats-row">
        <div class="stat-card emerald">
            <div class="stat-icon emerald">💰</div>
            <div class="stat-info">
                <div class="stat-value">NPR {{ number_format($stats['total_earned']) }}</div>
                <div class="stat-label">Total Earned</div>
                <div class="stat-sub" style="color:var(--success);">{{ $stats['paid_count'] }} payment(s) received</div>
            </div>
        </div>
        <div class="stat-card amber">
            <div class="stat-icon amber">⏳</div>
            <div class="stat-info">
                <div class="stat-value">NPR {{ number_format($stats['total_pending']) }}</div>
                <div class="stat-label">Pending</div>
                <div class="stat-sub">{{ $stats['pending_count'] + $stats['approved_count'] }} awaiting payment</div>
            </div>
        </div>
        <div class="stat-card blue">
            <div class="stat-icon blue">📊</div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['total_count'] }}</div>
                <div class="stat-label">Total Commissions</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">⚠️</div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['disputed_count'] }}</div>
                <div class="stat-label">Disputed</div>
            </div>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div style="display:flex;gap:0.5rem;margin-bottom:1.5rem;flex-wrap:wrap;">
        <a href="{{ route('consultancy.commissions') }}" 
           class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline' }}">
            All ({{ $stats['total_count'] }})
        </a>
        <a href="{{ route('consultancy.commissions', ['status' => 'pending']) }}" 
           class="btn btn-sm {{ $status === 'pending' ? 'btn-primary' : 'btn-outline' }}">
            ⏳ Pending ({{ $stats['pending_count'] }})
        </a>
        <a href="{{ route('consultancy.commissions', ['status' => 'approved']) }}" 
           class="btn btn-sm {{ $status === 'approved' ? 'btn-primary' : 'btn-outline' }}">
            ✓ Approved ({{ $stats['approved_count'] }})
        </a>
        <a href="{{ route('consultancy.commissions', ['status' => 'paid']) }}" 
           class="btn btn-sm {{ $status === 'paid' ? 'btn-primary' : 'btn-outline' }}">
            💰 Paid ({{ $stats['paid_count'] }})
        </a>
        <a href="{{ route('consultancy.commissions', ['status' => 'disputed']) }}" 
           class="btn btn-sm {{ $status === 'disputed' ? 'btn-primary' : 'btn-outline' }}">
            ⚠️ Disputed ({{ $stats['disputed_count'] }})
        </a>
    </div>

    {{-- Payments Table --}}
    <div class="card">
        <div class="card-header">
            <h3>Commission Payments</h3>
        </div>
        <div class="card-body" style="padding:0;">
            @if($payments->isEmpty())
                <div style="padding:2rem;text-align:center;color:var(--gray-400);">
                    <div style="font-size:2rem;margin-bottom:0.5rem;">💰</div>
                    <p>No commission payments {{ $status ? 'with status "' . $status . '"' : '' }} yet.</p>
                    <p style="font-size:0.85rem;">Commissions are generated when your student applications reach "Fees Paid" or "Registered" status.</p>
                </div>
            @else
                <div style="overflow-x:auto;">
                    <table class="data-table" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Application</th>
                                <th>College</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Tuition Fee</th>
                                <th>Your Commission</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                @php $badge = $payment->getStatusBadge(); @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('consultancy.application.view', $payment->application_id) }}" style="font-weight:600;font-size:0.85rem;color:var(--primary);">
                                            {{ $payment->application->application_number ?? '—' }}
                                        </a>
                                        <div style="font-size:0.72rem;color:var(--gray-400);">{{ $payment->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td>
                                        <div style="font-weight:500;">{{ $payment->college->name ?? '—' }}</div>
                                    </td>
                                    <td>
                                        <div style="font-weight:500;">{{ $payment->application->student->user->name ?? '—' }}</div>
                                    </td>
                                    <td>
                                        <div style="font-size:0.85rem;">{{ $payment->application->course->name ?? '—' }}</div>
                                        <div style="font-size:0.72rem;color:var(--gray-400);">{{ ucfirst($payment->application->course->level ?? '') }}</div>
                                    </td>
                                    <td style="font-size:0.85rem;">
                                        {{ $payment->currency }} {{ number_format($payment->tuition_fee) }}
                                    </td>
                                    <td>
                                        <div style="font-weight:700;font-size:1.05rem;color:var(--success);">
                                            {{ $payment->currency }} {{ number_format($payment->commission_amount) }}
                                        </div>
                                        <div style="font-size:0.72rem;color:var(--gray-400);">
                                            {{ $payment->commission_type === 'percentage' ? $payment->commission_rate . '% of tuition' : 'Flat rate' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $badge['class'] }}">{{ $badge['icon'] }} {{ $badge['label'] }}</span>
                                        @if($payment->isPaid())
                                            <div style="font-size:0.72rem;color:var(--gray-400);margin-top:2px;">
                                                {{ $payment->paid_at ? $payment->paid_at->format('M d, Y') : '' }}
                                                @if($payment->payment_method)
                                                    · {{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}
                                                @endif
                                            </div>
                                            @if($payment->payment_reference)
                                                <div style="font-size:0.72rem;color:var(--gray-400);">Ref: {{ $payment->payment_reference }}</div>
                                            @endif
                                        @endif
                                        @if($payment->college_notes)
                                            <div style="font-size:0.72rem;color:var(--gray-500);margin-top:2px;font-style:italic;">
                                                "{{ Str::limit($payment->college_notes, 50) }}"
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payment->isPending() || $payment->isApproved())
                                            <button type="button" class="btn btn-sm btn-ghost" style="color:var(--danger);"
                                                    onclick="showDisputeModal({{ $payment->id }})" title="Raise a dispute">
                                                ⚠️ Dispute
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- How Commission Works (informational) --}}
    <div class="card" style="border-left:3px solid var(--info);">
        <div class="card-header">
            <h3>ℹ️ How Commission Earnings Work</h3>
        </div>
        <div class="card-body" style="font-size:0.9rem;color:var(--gray-600);line-height:1.7;">
            <ol style="padding-left:1.5rem;margin:0;">
                <li><strong>Submit Applications</strong> — Apply to colleges on behalf of your students.</li>
                <li><strong>Student Gets Enrolled</strong> — When the application reaches "Fees Paid" or "Registered", a commission is auto-calculated.</li>
                <li><strong>College Reviews</strong> — The college approves the commission amount.</li>
                <li><strong>Payment</strong> — The college marks the commission as paid and you receive the payment.</li>
            </ol>
            <div style="margin-top:1rem;padding:0.75rem;background:var(--info-light);border-radius:8px;font-size:0.82rem;">
                <strong>Note:</strong> Commission rates are set by each college. If you believe a commission is incorrect, use the "Dispute" button to raise it for review.
            </div>
        </div>
    </div>

    {{-- Dispute Modal --}}
    <div id="dispute-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:12px;padding:2rem;max-width:480px;width:90%;margin:auto;position:relative;top:50%;transform:translateY(-50%);">
            <h3 style="margin-bottom:1rem;">⚠️ Dispute Commission</h3>
            <form id="dispute-form" method="POST">
                @csrf
                <div class="form-group">
                    <label>Reason for Dispute <span style="color:var(--danger);">*</span></label>
                    <textarea name="reason" required class="form-input" rows="3" placeholder="Describe why you believe this commission is incorrect..."></textarea>
                </div>
                <div style="display:flex;gap:0.5rem;margin-top:1rem;">
                    <button type="submit" class="btn btn-primary" style="background:var(--danger);">Submit Dispute</button>
                    <button type="button" class="btn btn-ghost" onclick="closeDisputeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showDisputeModal(paymentId) {
            document.getElementById('dispute-form').action = '{{ url("consultancy/commissions") }}/' + paymentId + '/dispute';
            document.getElementById('dispute-modal').style.display = 'block';
        }
        function closeDisputeModal() {
            document.getElementById('dispute-modal').style.display = 'none';
        }
        document.getElementById('dispute-modal').addEventListener('click', function(e) {
            if (e.target === this) closeDisputeModal();
        });
    </script>
@endsection
