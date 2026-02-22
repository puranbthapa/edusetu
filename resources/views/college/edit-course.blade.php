@extends('layouts.college')

@section('title', 'Edit Course')
@section('subtitle', 'Update course details for ' . $course->name)

@section('content')
    @if($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0;padding-left:1.2rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Back link --}}
    <div style="margin-bottom:1rem;">
        <a href="{{ route('college.courses') }}" style="color:var(--gray-500);font-size:0.85rem;text-decoration:none;display:inline-flex;align-items:center;gap:0.3rem;">
            ← Back to Courses
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Edit Course</h3>
            <span class="badge {{ $course->is_active ? 'badge-success badge-dot' : 'badge-danger badge-dot' }}">
                {{ $course->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('college.courses.update', $course->id) }}">
                @csrf
                @method('PUT')

                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="name">Course Name <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="name" name="name" required class="form-input" value="{{ old('name', $course->name) }}">
                    </div>
                    <div class="form-group">
                        <label for="code">Course Code</label>
                        <input type="text" id="code" name="code" class="form-input" value="{{ old('code', $course->code) }}">
                    </div>
                    <div class="form-group">
                        <label for="level">Level <span style="color:var(--danger);">*</span></label>
                        <select id="level" name="level" required class="form-select">
                            <option value="">Select Level</option>
                            @foreach(['certificate','diploma','bachelor','master','phd'] as $level)
                                <option value="{{ $level }}" {{ old('level', $course->level) === $level ? 'selected' : '' }}>{{ ucfirst($level) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="duration">Duration <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="duration" name="duration" required class="form-input" value="{{ old('duration', $course->duration) }}">
                    </div>
                    <div class="form-group">
                        <label for="tuition_fee">Tuition Fee</label>
                        <input type="number" id="tuition_fee" name="tuition_fee" class="form-input" step="0.01" value="{{ old('tuition_fee', $course->tuition_fee) }}">
                    </div>
                    <div class="form-group">
                        <label for="currency">Currency</label>
                        <select id="currency" name="currency" class="form-select">
                            @foreach(['NPR','USD','GBP','AUD','EUR','CAD'] as $cur)
                                <option value="{{ $cur }}" {{ old('currency', $course->currency ?? 'NPR') === $cur ? 'selected' : '' }}>{{ $cur }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="available_seats">Available Seats</label>
                        <input type="number" id="available_seats" name="available_seats" class="form-input" min="0" value="{{ old('available_seats', $course->available_seats) }}">
                    </div>
                    <div class="form-group">
                        <label for="intake_start">Intake Start</label>
                        <input type="date" id="intake_start" name="intake_start" class="form-input" value="{{ old('intake_start', $course->intake_start ? $course->intake_start->format('Y-m-d') : '') }}">
                    </div>
                    <div class="form-group">
                        <label for="intake_end">Intake End</label>
                        <input type="date" id="intake_end" name="intake_end" class="form-input" value="{{ old('intake_end', $course->intake_end ? $course->intake_end->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div class="form-group" style="margin-top:0.5rem;">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4" class="form-textarea" placeholder="Course description, curriculum highlights, career outcomes…">{{ old('description', $course->description) }}</textarea>
                </div>

                <div class="form-group" style="margin-top:0.75rem;">
                    <label style="display:flex;align-items:center;gap:0.5rem;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                            style="width:18px;height:18px;accent-color:var(--primary);cursor:pointer;">
                        <span>Course is active and accepting applications</span>
                    </label>
                </div>

                <div style="display:flex;align-items:center;gap:0.75rem;margin-top:1.25rem;padding-top:1.25rem;border-top:1px solid var(--gray-200);">
                    <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                    <a href="{{ route('college.courses') }}" class="btn btn-outline">Cancel</a>

                    <div style="margin-left:auto;">
                        <span style="font-size:0.75rem;color:var(--gray-400);">
                            Created {{ $course->created_at->format('M d, Y') }}
                            · Updated {{ $course->updated_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Danger Zone --}}
    <div class="card" style="border:1px solid var(--danger);margin-top:1.5rem;">
        <div class="card-header" style="border-bottom-color:rgba(239,68,68,0.2);">
            <h3 style="color:var(--danger);">⚠️ Danger Zone</h3>
        </div>
        <div class="card-body">
            <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div>
                    <div style="font-weight:600;color:var(--gray-800);margin-bottom:0.25rem;">Delete this course</div>
                    <div style="font-size:0.82rem;color:var(--gray-500);">Once deleted, this course will be removed. This action uses soft-delete and can be recovered by an admin.</div>
                </div>
                <form method="POST" action="{{ route('college.courses.delete', $course->id) }}" onsubmit="return confirm('Are you sure you want to delete this course? This action cannot be undone from this interface.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">🗑️ Delete Course</button>
                </form>
            </div>
        </div>
    </div>
@endsection
