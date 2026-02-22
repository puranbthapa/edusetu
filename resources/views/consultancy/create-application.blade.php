@extends('layouts.consultancy')

@section('title', 'Submit Application')
@section('subtitle', 'Submit application for ' . $student->user->name)

@section('content')
    {{-- Back Link --}}
    <div style="margin-bottom:1rem;">
        <a href="{{ route('consultancy.students') }}" class="btn btn-sm btn-outline">← Back to Students</a>
    </div>

    <div class="grid-2-1">
        {{-- Left: Application Form --}}
        <div>
            <div class="card">
                <div class="card-header">
                    <h3>Application Details</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('consultancy.application.submit') }}" id="appForm">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">

                        <div class="form-group">
                            <label>College</label>
                            <select name="college_id" id="college_select" class="form-select" required>
                                <option value="">— Select College —</option>
                                @foreach($colleges as $col)
                                    <option value="{{ $col->id }}" {{ old('college_id') == $col->id ? 'selected' : '' }}>
                                        {{ $col->name }} ({{ $col->city }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-hint">Only verified colleges are shown</div>
                        </div>

                        <div class="form-group">
                            <label>Course</label>
                            <select name="course_id" id="course_select" class="form-select" required>
                                <option value="">— Select a college first —</option>
                            </select>
                            <div class="form-hint">Courses are filtered by selected college</div>
                        </div>

                        <div class="form-group">
                            <label>Cover Letter <span style="color:var(--danger);">*</span></label>
                            <textarea name="cover_letter" class="form-textarea" rows="5" required placeholder="Write a compelling cover letter for this application...">{{ old('cover_letter') }}</textarea>
                            <div class="form-hint">Explain why this student is a good fit for the program</div>
                        </div>

                        <div class="form-group">
                            <label>Consultancy Remarks <span class="text-muted">(Optional)</span></label>
                            <textarea name="consultancy_remarks" class="form-textarea" rows="3" placeholder="Internal notes or recommendations...">{{ old('consultancy_remarks') }}</textarea>
                            <div class="form-hint">These remarks will be visible to the college</div>
                        </div>

                        <hr class="divider">

                        <div style="display:flex;gap:0.75rem;">
                            <button type="submit" class="btn btn-primary btn-lg">Submit Application</button>
                            <a href="{{ route('consultancy.student.profile', $student->id) }}" class="btn btn-outline btn-lg">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right: Student Summary --}}
        <div>
            {{-- Student Card --}}
            <div class="card">
                <div class="card-header">
                    <h3>Student Info</h3>
                </div>
                <div class="card-body" style="text-align:center;">
                    <div style="width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,#059669,#10b981);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.2rem;font-weight:700;">
                        {{ strtoupper(substr($student->user->name ?? 'S', 0, 2)) }}
                    </div>
                    <div class="fw-700 mt-1" style="color:var(--gray-900);">{{ $student->user->name }}</div>
                    <div class="text-xs text-muted">{{ $student->user->email }}</div>
                    <span class="badge {{ $student->profile_status === 'complete' ? 'badge-success' : 'badge-warning' }} mt-1">
                        {{ ucfirst($student->profile_status ?? 'incomplete') }}
                    </span>
                </div>
                <hr class="divider" style="margin:0;">
                <div class="card-body">
                    <div style="display:flex;flex-direction:column;gap:0.5rem;">
                        @if($student->phone)
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Phone</span>
                            <span class="text-sm fw-600">{{ $student->phone }}</span>
                        </div>
                        @endif
                        @if($student->city)
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">City</span>
                            <span class="text-sm fw-600">{{ $student->city }}</span>
                        </div>
                        @endif
                        <div style="display:flex;justify-content:space-between;">
                            <span class="text-sm text-muted">Documents</span>
                            <span class="text-sm fw-600">{{ $student->documents->count() }} uploaded</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Document Checklist --}}
            <div class="card">
                <div class="card-header">
                    <h3>Document Check</h3>
                </div>
                <div class="card-body">
                    @php
                        $requiredDocs = ['passport','academic_certificate','transcript','ielts','personal_statement'];
                        $uploadedTypes = $student->documents->pluck('document_type')->toArray();
                    @endphp
                    @foreach($requiredDocs as $type)
                    <div class="checklist-item">
                        @if(in_array($type, $uploadedTypes))
                            <span class="check-pass">✓</span>
                            <span class="check-label pass">{{ ucfirst(str_replace('_', ' ', $type)) }}</span>
                        @else
                            <span class="check-fail">✗</span>
                            <span class="check-label fail">{{ ucfirst(str_replace('_', ' ', $type)) }}</span>
                        @endif
                    </div>
                    @endforeach
                    @php $passCount = collect($requiredDocs)->filter(fn($t) => in_array($t, $uploadedTypes))->count(); @endphp
                    <div style="margin-top:0.75rem;padding:0.5rem;border-radius:var(--radius-sm);background:{{ $passCount >= 4 ? 'var(--success-light)' : ($passCount >= 2 ? 'var(--warning-light)' : 'var(--danger-light)') }};text-align:center;">
                        <span class="text-xs fw-600" style="color:{{ $passCount >= 4 ? 'var(--success)' : ($passCount >= 2 ? 'var(--amber)' : 'var(--danger)') }};">
                            {{ $passCount }}/{{ count($requiredDocs) }} documents available
                        </span>
                    </div>
                </div>
            </div>

            {{-- View Full Profile --}}
            <div class="card">
                <div class="card-body" style="text-align:center;">
                    <a href="{{ route('consultancy.student.profile', $student->id) }}" class="btn btn-outline-primary" style="width:100%;">
                        👤 View Full Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // Dynamic college-course loading
    const courses = @json(\App\Models\Course::where('is_active', true)->get()->groupBy('college_id'));
    const oldCourse = '{{ old('course_id', '') }}';

    document.getElementById('college_select').addEventListener('change', function() {
        const courseSelect = document.getElementById('course_select');
        courseSelect.innerHTML = '<option value="">— Select Course —</option>';
        const collegeCourses = courses[this.value] || [];
        collegeCourses.forEach(c => {
            const selected = (oldCourse == c.id) ? ' selected' : '';
            courseSelect.innerHTML += `<option value="${c.id}"${selected}>${c.name} (${c.level} — ${c.duration})</option>`;
        });
    });

    // Trigger on load if college is pre-selected
    if (document.getElementById('college_select').value) {
        document.getElementById('college_select').dispatchEvent(new Event('change'));
    }
</script>
@endsection
