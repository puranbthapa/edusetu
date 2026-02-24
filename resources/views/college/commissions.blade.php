@extends('layouts.college')

@section('title', 'Commission Management')
@section('subtitle', 'Set commission structures for consultancy partners')

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0;padding-left:1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Stats --}}
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue">📋</div>
            <div class="stat-info">
                <div class="stat-value">{{ $structures->count() }}</div>
                <div class="stat-label">Commission Rules</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">⏳</div>
            <div class="stat-info">
                <div class="stat-value">{{ $stats['pending_count'] }}</div>
                <div class="stat-label">Pending Payments</div>
                @if($stats['total_owed'] > 0)
                    <div class="stat-change up">NPR {{ number_format($stats['total_owed']) }} owed</div>
                @endif
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">💰</div>
            <div class="stat-info">
                <div class="stat-value">NPR {{ number_format($stats['total_paid']) }}</div>
                <div class="stat-label">Total Paid</div>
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

    {{-- Quick Link to Payments --}}
    @if($stats['total_count'] > 0)
    <div style="margin-bottom:1.5rem;">
        <a href="{{ route('college.commissions.payments') }}" class="btn btn-outline" style="font-size:0.85rem;">
            💰 View Commission Payments ({{ $stats['total_count'] }}) →
        </a>
    </div>
    @endif

    {{-- Add / Edit Commission Structure --}}
    <div class="card" id="add-commission">
        <div class="card-header" style="cursor:pointer;" onclick="document.getElementById('commission-form').style.display = document.getElementById('commission-form').style.display === 'none' ? 'block' : 'none'">
            <h3>➕ Set Commission Structure</h3>
            <span style="font-size:1.2rem;color:var(--gray-400);">▼</span>
        </div>
        <div class="card-body" id="commission-form">
            <form method="POST" action="{{ route('college.commissions.structure.save') }}">
                @csrf
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;">
                    <div class="form-group">
                        <label for="course_id">Apply To</label>
                        <select name="course_id" id="course_id" class="form-select">
                            <option value="">All Courses (Default)</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                    {{ $course->name }} ({{ ucfirst($course->level) }})
                                </option>
                            @endforeach
                        </select>
                        <small style="color:var(--gray-400);font-size:0.75rem;">Leave blank for default rate</small>
                    </div>

                    <div class="form-group">
                        <label for="type">Commission Type <span style="color:var(--danger);">*</span></label>
                        <select name="type" id="type" required class="form-select" onchange="toggleCurrencyField()">
                            <option value="percentage" {{ old('type') === 'percentage' ? 'selected' : '' }}>Percentage of Tuition</option>
                            <option value="flat" {{ old('type') === 'flat' ? 'selected' : '' }}>Flat Amount</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="value">Value <span style="color:var(--danger);">*</span></label>
                        <input type="number" name="value" id="value" required class="form-input" step="0.01" min="0" max="100000" placeholder="e.g. 10" value="{{ old('value') }}">
                        <small id="value-hint" style="color:var(--gray-400);font-size:0.75rem;">Percentage (0-100)</small>
                    </div>

                    <div class="form-group" id="currency-field">
                        <label for="currency">Currency</label>
                        <select name="currency" id="currency" class="form-select">
                            @foreach(['NPR','USD','GBP','AUD','EUR','CAD'] as $cur)
                                <option value="{{ $cur }}" {{ old('currency', 'NPR') === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group" style="grid-column:1/-1;">
                        <label for="description">Description / Notes</label>
                        <input type="text" name="description" id="description" class="form-input" placeholder="e.g. Standard commission for bachelor programs" value="{{ old('description') }}">
                    </div>
                </div>
                <div style="margin-top:1rem;display:flex;gap:0.5rem;">
                    <button type="submit" class="btn btn-primary">Save Commission Structure</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Existing Commission Structures --}}
    <div class="card">
        <div class="card-header">
            <h3>Commission Structures</h3>
            <span style="font-size:0.85rem;color:var(--gray-400);">{{ $structures->count() }} rule(s)</span>
        </div>
        <div class="card-body" style="padding:0;">
            @if($structures->isEmpty())
                <div style="padding:2rem;text-align:center;color:var(--gray-400);">
                    <div style="font-size:2rem;margin-bottom:0.5rem;">📊</div>
                    <p>No commission structures defined yet.</p>
                    <p style="font-size:0.85rem;">Set up a default commission rate to start rewarding consultancy partners.</p>
                </div>
            @else
                <table class="data-table" style="width:100%;">
                    <thead>
                        <tr>
                            <th>Applies To</th>
                            <th>Type</th>
                            <th>Rate / Amount</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th style="width:80px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($structures as $structure)
                            <tr>
                                <td>
                                    @if($structure->course)
                                        <div style="font-weight:600;">{{ $structure->course->name }}</div>
                                        <div style="font-size:0.75rem;color:var(--gray-400);">{{ ucfirst($structure->course->level) }}</div>
                                    @else
                                        <div style="font-weight:600;color:var(--primary);">🌍 All Courses (Default)</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $structure->type === 'percentage' ? 'badge-info' : 'badge-warning' }}">
                                        {{ ucfirst($structure->type) }}
                                    </span>
                                </td>
                                <td style="font-weight:600;font-size:1.05rem;">
                                    @if($structure->type === 'percentage')
                                        {{ $structure->value }}%
                                        <div style="font-size:0.72rem;color:var(--gray-400);">of tuition fee</div>
                                    @else
                                        {{ $structure->currency }} {{ number_format($structure->value) }}
                                        <div style="font-size:0.72rem;color:var(--gray-400);">flat per enrollment</div>
                                    @endif
                                </td>
                                <td style="font-size:0.85rem;color:var(--gray-500);">{{ $structure->description ?? '—' }}</td>
                                <td>
                                    <span class="badge {{ $structure->is_active ? 'badge-success' : 'badge-secondary' }}">
                                        {{ $structure->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('college.commissions.structure.delete', $structure->id) }}" 
                                          onsubmit="return confirm('Delete this commission structure?');" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-ghost" style="color:var(--danger);" title="Delete">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- How It Works --}}
    <div class="card" style="border-left:3px solid var(--info);">
        <div class="card-header">
            <h3>ℹ️ How Commission Works</h3>
        </div>
        <div class="card-body" style="font-size:0.9rem;color:var(--gray-600);line-height:1.7;">
            <ol style="padding-left:1.5rem;margin:0;">
                <li><strong>Set Commission Structures</strong> — Define a default rate for all courses, or override per specific course.</li>
                <li><strong>Automatic Calculation</strong> — When a student's application reaches <strong>"Fees Paid"</strong> or <strong>"Registered"</strong> status, the system automatically calculates the commission.</li>
                <li><strong>Review & Approve</strong> — View pending commission payments and approve them.</li>
                <li><strong>Mark as Paid</strong> — After transferring funds, record the payment details (reference number, method).</li>
            </ol>
            <div style="margin-top:1rem;padding:0.75rem;background:var(--info-light);border-radius:8px;font-size:0.82rem;">
                <strong>Example:</strong> If default commission is 10% and a course tuition is NPR 500,000 → the consultancy earns NPR 50,000 per enrolled student.
            </div>
        </div>
    </div>

    <script>
        function toggleCurrencyField() {
            const type = document.getElementById('type').value;
            const hint = document.getElementById('value-hint');
            if (type === 'percentage') {
                hint.textContent = 'Percentage (0-100)';
                document.getElementById('value').max = 100;
            } else {
                hint.textContent = 'Flat amount in selected currency';
                document.getElementById('value').max = 100000;
            }
        }
        toggleCurrencyField();
    </script>
@endsection
