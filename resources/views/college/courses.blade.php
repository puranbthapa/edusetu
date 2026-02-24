@extends('layouts.college')

@section('title', 'Courses')
@section('subtitle', 'Manage your academic programs and courses')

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
            <div class="stat-icon blue">📚</div>
            <div class="stat-info">
                <div class="stat-value">{{ $courses->count() }}</div>
                <div class="stat-label">Total Courses</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="stat-value">{{ $courses->where('is_active', true)->count() }}</div>
                <div class="stat-label">Active Courses</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">🪑</div>
            <div class="stat-info">
                <div class="stat-value">{{ number_format($courses->sum('available_seats')) }}</div>
                <div class="stat-label">Total Seats</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple">💰</div>
            <div class="stat-info">
                <div class="stat-value">{{ $courses->count() > 0 ? ($courses->first()->currency ?? 'NPR') . ' ' . number_format($courses->avg('tuition_fee')) : '—' }}</div>
                <div class="stat-label">Avg. Tuition Fee</div>
            </div>
        </div>
    </div>

    {{-- Commission Alert --}}
    @if(!$defaultStructure && $courses->count() > 0)
    <div class="alert" style="background:#fffbeb;border:1px solid #fde68a;color:#92400e;padding:0.75rem 1rem;border-radius:8px;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.75rem;">
        <span style="font-size:1.2rem;">💡</span>
        <div style="flex:1;">
            <strong>No commission structure set.</strong> Consultancy partners won't see earning potential for your courses.
            <a href="{{ route('college.commissions') }}" style="color:#b45309;font-weight:600;text-decoration:underline;margin-left:0.25rem;">Set up commissions →</a>
        </div>
    </div>
    @endif

    {{-- Add New Course --}}
    <div class="card" id="add-course">
        <div class="card-header" style="cursor:pointer;" onclick="toggleForm()">
            <h3>➕ Add New Course</h3>
            <span id="toggle-icon" style="font-size:1.2rem;color:var(--gray-400);transition:transform 0.2s;">▼</span>
        </div>
        <div class="card-body" id="course-form">
            <form method="POST" action="{{ route('college.courses.create') }}">
                @csrf
                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="name">Course Name <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="name" name="name" required class="form-input" placeholder="e.g. Bachelor of Computer Science" value="{{ old('name') }}">
                    </div>
                    <div class="form-group">
                        <label for="code">Course Code</label>
                        <input type="text" id="code" name="code" class="form-input" placeholder="e.g. BCS-001" value="{{ old('code') }}">
                    </div>
                    <div class="form-group">
                        <label for="level">Level <span style="color:var(--danger);">*</span></label>
                        <select id="level" name="level" required class="form-select">
                            <option value="">Select Level</option>
                            @foreach(['certificate','diploma','bachelor','master','phd'] as $level)
                                <option value="{{ $level }}" {{ old('level') === $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="duration">Duration <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="duration" name="duration" required class="form-input" placeholder="e.g. 4 years" value="{{ old('duration') }}">
                    </div>
                    <div class="form-group">
                        <label for="tuition_fee">Tuition Fee <span style="color:var(--danger);">*</span></label>
                        <input type="number" id="tuition_fee" name="tuition_fee" required class="form-input" step="0.01" placeholder="0.00" value="{{ old('tuition_fee') }}">
                    </div>
                    <div class="form-group">
                        <label for="currency">Currency</label>
                        <select id="currency" name="currency" class="form-select">
                            @foreach(['NPR','USD','GBP','AUD','EUR','CAD'] as $cur)
                                <option value="{{ $cur }}" {{ old('currency', 'NPR') === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="available_seats">Available Seats <span style="color:var(--danger);">*</span></label>
                        <input type="number" id="available_seats" name="available_seats" required class="form-input" min="1" placeholder="40" value="{{ old('available_seats') }}">
                    </div>
                </div>
                <div class="form-group" style="margin-top:0.25rem;">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3" class="form-textarea" placeholder="Brief description of the course, curriculum highlights, career outcomes…">{{ old('description') }}</textarea>
                </div>
                <div style="display:flex;gap:0.75rem;margin-top:1rem;">
                    <button type="submit" class="btn btn-primary">
                        <span style="margin-right:0.25rem;">+</span> Add Course
                    </button>
                    <button type="reset" class="btn btn-outline">Clear</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Course Listing --}}
    <div class="card">
        <div class="card-header">
            <h3>Your Courses <span class="badge badge-primary" style="font-size:0.7rem;margin-left:0.5rem;">{{ $courses->count() }}</span></h3>
            <div class="pill-tabs" style="border:none;padding:0;margin:0;">
                <button class="pill-tab active" onclick="filterCourses('all', this)">All</button>
                <button class="pill-tab" onclick="filterCourses('active', this)">Active</button>
                <button class="pill-tab" onclick="filterCourses('inactive', this)">Inactive</button>
            </div>
        </div>
        <div class="card-body-flush">
            @if($courses->isEmpty())
                <div class="empty-state">
                    <div class="empty-state-icon">📚</div>
                    <h4>No courses yet</h4>
                    <p>Add your first course using the form above to start receiving applications.</p>
                    <a href="#add-course" class="btn btn-primary" style="margin-top:0.75rem;">+ Add First Course</a>
                </div>
            @else
                <div class="table-wrapper">
                    <table id="courses-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Code</th>
                                <th>Level</th>
                                <th>Duration</th>
                                <th>Tuition Fee</th>
                                <th>Commission</th>
                                <th>Seats</th>
                                <th>Status</th>
                                <th style="text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courses as $course)
                                <tr data-status="{{ $course->is_active ? 'active' : 'inactive' }}">
                                    <td>
                                        <div style="font-weight:600;color:var(--gray-900);">{{ $course->name }}</div>
                                        @if($course->description)
                                            <div style="font-size:0.7rem;color:var(--gray-400);max-width:280px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $course->description }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if($course->code)
                                            <code style="background:var(--gray-100);padding:0.15rem 0.4rem;border-radius:4px;font-size:0.78rem;color:var(--gray-600);">{{ $course->code }}</code>
                                        @else
                                            <span style="color:var(--gray-300);">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $levelColors = ['certificate' => 'badge-secondary', 'diploma' => 'badge-info', 'bachelor' => 'badge-primary', 'master' => 'badge-warning', 'phd' => 'badge-success'];
                                        @endphp
                                        <span class="badge {{ $levelColors[$course->level] ?? 'badge-secondary' }}">{{ ucfirst($course->level) }}</span>
                                    </td>
                                    <td style="font-size:0.85rem;">{{ $course->duration }}</td>
                                    <td>
                                        <span style="font-weight:600;color:var(--gray-800);">{{ $course->currency ?? 'NPR' }} {{ number_format($course->tuition_fee, 2) }}</span>
                                    </td>
                                    <td>
                                        @if(isset($courseCommissions[$course->id]))
                                            @php $comm = $courseCommissions[$course->id]; @endphp
                                            <div style="font-weight:600;color:#059669;">{{ $course->currency ?? 'NPR' }} {{ number_format($comm['amount']) }}</div>
                                            <div style="font-size:0.68rem;color:var(--gray-400);">{{ $comm['display'] }} {{ $comm['is_default'] ? '(default)' : '(custom)' }}</div>
                                        @else
                                            <span style="color:var(--gray-300);font-size:0.82rem;">Not set</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="font-weight:600;font-size:1rem;color:{{ $course->available_seats > 10 ? 'var(--success)' : ($course->available_seats > 0 ? 'var(--warning)' : 'var(--danger)') }};">{{ $course->available_seats }}</span>
                                    </td>
                                    <td>
                                        <span class="badge {{ $course->is_active ? 'badge-success badge-dot' : 'badge-danger badge-dot' }}">
                                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:0.4rem;justify-content:flex-end;align-items:center;">
                                            {{-- Toggle active/inactive --}}
                                            <form method="POST" action="{{ route('college.courses.toggle', $course->id) }}" style="margin:0;">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-xs {{ $course->is_active ? 'btn-outline' : 'btn-success' }}" title="{{ $course->is_active ? 'Deactivate' : 'Activate' }}" style="min-width:auto;padding:0.25rem 0.5rem;">
                                                    {{ $course->is_active ? '⏸' : '▶' }}
                                                </button>
                                            </form>
                                            {{-- Edit --}}
                                            <a href="{{ route('college.courses.edit', $course->id) }}" class="btn btn-xs btn-outline" title="Edit">✏️</a>
                                            {{-- Delete --}}
                                            <form method="POST" action="{{ route('college.courses.delete', $course->id) }}" style="margin:0;" onsubmit="return confirm('Delete &quot;{{ $course->name }}&quot;? This cannot be undone from this interface.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger" title="Delete" style="min-width:auto;padding:0.25rem 0.5rem;">🗑️</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
<script>
    function filterCourses(status, btn) {
        document.querySelectorAll('.pill-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('#courses-table tbody tr').forEach(row => {
            if (status === 'all' || row.dataset.status === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function toggleForm() {
        const form = document.getElementById('course-form');
        const icon = document.getElementById('toggle-icon');
        if (form.style.display === 'none') {
            form.style.display = '';
            icon.textContent = '▼';
        } else {
            form.style.display = 'none';
            icon.textContent = '▶';
        }
    }
</script>
@endsection
