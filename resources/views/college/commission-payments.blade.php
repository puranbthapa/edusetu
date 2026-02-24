@extends('layouts.college')

@section('title', 'Commission Payments')
@section('subtitle', 'Track and manage commission payments to consultancies')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon amber">⏳</div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['pending_count'] + $stats['approved_count'] }}</div>
                <div class="stat-label">Outstanding</div>
                <div class="stat-change up">NPR {{ number_format($stats['total_owed']) }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">💰</div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['paid_count'] }}</div>
                <div class="stat-label">Paid</div>
                <div class="stat-change neutral">NPR {{ number_format($stats['total_paid']) }}</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red">⚠️</div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['disputed_count'] }}</div>
                <div class="stat-label">Disputed</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon blue">📊</div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['total_count'] }}</div>
                <div class="stat-label">Total Records</div>
            </div>
        </div>
    </div>

    {{-- Filter Tabs --}}
    <div style="display:flex;gap:0.5rem;margin-bottom:1.5rem;flex-wrap:wrap;">
        <a href="{{ route('college.commissions.payments') }}" 
           class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline' }}">
            All ({{ $stats['total_count'] }})
        </a>
        <a href="{{ route('college.commissions.payments', ['status' => 'pending']) }}" 
           class="btn btn-sm {{ $status === 'pending' ? 'btn-primary' : 'btn-outline' }}">
            ⏳ Pending ({{ $stats['pending_count'] }})
        </a>
        <a href="{{ route('college.commissions.payments', ['status' => 'approved']) }}" 
           class="btn btn-sm {{ $status === 'approved' ? 'btn-primary' : 'btn-outline' }}">
            ✓ Approved ({{ $stats['approved_count'] }})
        </a>
        <a href="{{ route('college.commissions.payments', ['status' => 'paid']) }}" 
           class="btn btn-sm {{ $status === 'paid' ? 'btn-primary' : 'btn-outline' }}">
            💰 Paid ({{ $stats['paid_count'] }})
        </a>
        <a href="{{ route('college.commissions.payments', ['status' => 'disputed']) }}" 
           class="btn btn-sm {{ $status === 'disputed' ? 'btn-primary' : 'btn-outline' }}">
            ⚠️ Disputed ({{ $stats['disputed_count'] }})
        </a>
    </div>

    {{-- Back to Structures --}}
    <div style="margin-bottom:1rem;">
        <a href="{{ route('college.commissions') }}" class="btn btn-ghost btn-sm">← Back to Commission Structures</a>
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
                    <p>No commission payments {{ $status ? 'with status "' . $status . '"' : '' }} found.</p>
                    <p style="font-size:0.85rem;">Commission payments are auto-generated when applications reach "Fees Paid" or "Registered" status.</p>
                </div>
            @else
                <div style="overflow-x:auto;">
                    <table class="data-table" style="width:100%;">
                        <thead>
                            <tr>
                                <th>Application</th>
                                <th>Consultancy</th>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Tuition Fee</th>
                                <th>Commission</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                @php $badge = $payment->getStatusBadge(); @endphp
                                <tr>
                                    <td>
                                        <div style="font-weight:600;font-size:0.85rem;">{{ $payment->application->application_number ?? '—' }}</div>
                                        <div style="font-size:0.72rem;color:var(--gray-400);">{{ $payment->created_at->format('M d, Y') }}</div>
                                    </td>
                                    <td>
                                        <div style="font-weight:500;">{{ $payment->consultancy->company_name ?? '—' }}</div>
                                    </td>
                                    <td>
                                        <div style="font-weight:500;">{{ $payment->application->student->user->name ?? '—' }}</div>
                                    </td>
                                    <td>
                                        <div style="font-size:0.85rem;">{{ $payment->application->course->name ?? '—' }}</div>
                                    </td>
                                    <td style="font-size:0.85rem;">
                                        {{ $payment->currency }} {{ number_format($payment->tuition_fee) }}
                                    </td>
                                    <td>
                                        <div style="font-weight:700;color:var(--success);">
                                            {{ $payment->currency }} {{ number_format($payment->commission_amount) }}
                                        </div>
                                        <div style="font-size:0.72rem;color:var(--gray-400);">
                                            {{ $payment->commission_type === 'percentage' ? $payment->commission_rate . '%' : 'Flat' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $badge['class'] }}">{{ $badge['icon'] }} {{ $badge['label'] }}</span>
                                        @if($payment->isPaid() && $payment->paid_at)
                                            <div style="font-size:0.72rem;color:var(--gray-400);margin-top:2px;">
                                                Paid {{ $payment->paid_at->format('M d, Y') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($payment->isPending())
                                            {{-- Approve Button --}}
                                            <form method="POST" action="{{ route('college.commissions.payments.approve', $payment->id) }}" style="display:inline;">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline" title="Approve" onclick="return confirm('Approve this commission payment?')">
                                                    ✓ Approve
                                                </button>
                                            </form>
                                        @endif

                                        @if($payment->isPending() || $payment->isApproved())
                                            {{-- Mark as Paid --}}
                                            <button type="button" class="btn btn-sm btn-primary" title="Mark as Paid"
                                                    onclick="showPayModal({{ $payment->id }})">
                                                💰 Pay
                                            </button>
                                        @endif

                                        @if($payment->isPaid() && $payment->payment_reference)
                                            <div style="font-size:0.72rem;color:var(--gray-500);margin-top:4px;">
                                                Ref: {{ $payment->payment_reference }}
                                            </div>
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

    {{-- Pay Modal --}}
    <div id="pay-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
        <div style="background:#fff;border-radius:12px;padding:2rem;max-width:480px;width:90%;margin:auto;position:relative;top:50%;transform:translateY(-50%);">
            <h3 style="margin-bottom:1rem;">💰 Mark Commission as Paid</h3>
            <form id="pay-form" method="POST">
                @csrf
                <div class="form-group">
                    <label>Payment Method <span style="color:var(--danger);">*</span></label>
                    <select name="payment_method" required class="form-select">
                        <option value="bank_transfer">Bank Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="cash">Cash</option>
                        <option value="online">Online Payment</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Payment Reference</label>
                    <input type="text" name="payment_reference" class="form-input" placeholder="e.g. TXN-2024-12345">
                </div>
                <div class="form-group">
                    <label>Payment Date</label>
                    <input type="date" name="paid_at" class="form-input" value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="college_notes" class="form-input" rows="2" placeholder="Optional notes..."></textarea>
                </div>
                <div style="display:flex;gap:0.5rem;margin-top:1rem;">
                    <button type="submit" class="btn btn-primary">Confirm Payment</button>
                    <button type="button" class="btn btn-ghost" onclick="closePayModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showPayModal(paymentId) {
            document.getElementById('pay-form').action = '{{ url("college/commissions/payments") }}/' + paymentId + '/pay';
            document.getElementById('pay-modal').style.display = 'block';
        }
        function closePayModal() {
            document.getElementById('pay-modal').style.display = 'none';
        }
        document.getElementById('pay-modal').addEventListener('click', function(e) {
            if (e.target === this) closePayModal();
        });
    </script>
@endsection
