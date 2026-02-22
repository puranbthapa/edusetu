@extends('layouts.student')

@section('title', 'My Profile')
@section('subtitle', 'Manage your personal information')

@section('content')
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

    {{-- Profile Completion Bar --}}
    <div class="card" style="margin-bottom:1.5rem;">
        <div class="card-body" style="display:flex;align-items:center;gap:1.25rem;">
            <div style="width:60px;height:60px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:800;color:var(--primary);flex-shrink:0;">
                {{ $statistics['profile_completion'] }}%
            </div>
            <div style="flex:1;">
                <div style="font-weight:700;font-size:0.95rem;color:var(--gray-800);margin-bottom:0.35rem;">Profile Completion</div>
                <div class="progress-bar" style="height:10px;">
                    <div class="progress-bar-fill" style="width:{{ $statistics['profile_completion'] }}%;background:{{ $statistics['profile_completion'] >= 80 ? 'var(--success)' : ($statistics['profile_completion'] >= 50 ? 'var(--warning)' : 'var(--danger)') }};"></div>
                </div>
                <div style="font-size:0.78rem;color:var(--gray-400);margin-top:0.3rem;">
                    @if($statistics['profile_completion'] < 100)
                        Fill in all fields below to complete your profile.
                    @else
                        Your profile is complete! ✓
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="grid-2-1">
        {{-- Left: Edit Form --}}
        <div>
            <div class="card">
                <div class="card-header"><h3>Personal Information</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('student.profile.update') }}">
                        @csrf

                        {{-- Read-only fields --}}
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" class="form-input" value="{{ $student->user->name }}" disabled style="background:var(--gray-50);">
                            </div>
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" class="form-input" value="{{ $student->user->email }}" disabled style="background:var(--gray-50);">
                            </div>
                        </div>

                        <hr style="border:0;border-top:1px solid var(--gray-100);margin:0.75rem 0 1rem;">

                        {{-- Editable fields --}}
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label>Phone Number <span style="color:var(--danger);">*</span></label>
                                <input type="text" name="phone" class="form-input" value="{{ old('phone', $student->phone) }}" placeholder="+977 9812345678">
                            </div>
                            <div class="form-group">
                                <label>Date of Birth <span style="color:var(--danger);">*</span></label>
                                <input type="date" name="date_of_birth" class="form-input" value="{{ old('date_of_birth', $student->date_of_birth) }}">
                            </div>
                            <div class="form-group">
                                <label>Gender <span style="color:var(--danger);">*</span></label>
                                <select name="gender" class="form-select">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $student->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $student->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $student->gender) === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Passport Number</label>
                                <input type="text" name="passport_number" class="form-input" value="{{ old('passport_number', $student->passport_number) }}" placeholder="e.g. PA1234567">
                            </div>
                            <div class="form-group">
                                <label>Address <span style="color:var(--danger);">*</span></label>
                                <input type="text" name="address" class="form-input" value="{{ old('address', $student->address) }}" placeholder="Street address">
                            </div>
                            <div class="form-group">
                                <label>City <span style="color:var(--danger);">*</span></label>
                                <input type="text" name="city" class="form-input" value="{{ old('city', $student->city) }}" placeholder="e.g. Kathmandu">
                            </div>
                        </div>

                        <div style="display:flex;gap:0.75rem;margin-top:0.5rem;">
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                            <a href="{{ route('student.dashboard') }}" class="btn btn-outline">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Right: Profile Summary --}}
        <div>
            <div class="card">
                <div class="card-header"><h3>Profile Summary</h3></div>
                <div class="card-body">
                    <div style="text-align:center;margin-bottom:1rem;">
                        <div style="width:64px;height:64px;border-radius:50%;background:var(--primary);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:700;">
                            {{ strtoupper(substr($student->user->name, 0, 2)) }}
                        </div>
                        <div style="font-weight:700;font-size:1rem;color:var(--gray-800);margin-top:0.5rem;">{{ $student->user->name }}</div>
                        <div style="font-size:0.8rem;color:var(--gray-400);">{{ $student->user->email }}</div>
                        <div style="margin-top:0.5rem;">
                            @if($student->isProfileComplete())
                                <span class="badge badge-success">Profile Complete</span>
                            @else
                                <span class="badge badge-warning">Profile Incomplete</span>
                            @endif
                        </div>
                    </div>

                    <div style="border-top:1px solid var(--gray-100);padding-top:0.75rem;">
                        @php
                            $fields = [
                                ['label' => 'Phone', 'value' => $student->phone, 'icon' => '📱'],
                                ['label' => 'Date of Birth', 'value' => $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('M d, Y') : null, 'icon' => '🎂'],
                                ['label' => 'Gender', 'value' => $student->gender ? ucfirst($student->gender) : null, 'icon' => '👤'],
                                ['label' => 'City', 'value' => $student->city, 'icon' => '🏙️'],
                                ['label' => 'Address', 'value' => $student->address, 'icon' => '📍'],
                                ['label' => 'Passport', 'value' => $student->passport_number, 'icon' => '🛂'],
                                ['label' => 'Country', 'value' => $student->country, 'icon' => '🌍'],
                            ];
                        @endphp
                        @foreach($fields as $field)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:0.45rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-50);' : '' }}">
                            <div style="display:flex;align-items:center;gap:0.4rem;">
                                <span style="font-size:0.85rem;">{{ $field['icon'] }}</span>
                                <span style="font-size:0.8rem;color:var(--gray-500);">{{ $field['label'] }}</span>
                            </div>
                            @if($field['value'])
                                <span style="font-size:0.82rem;font-weight:500;color:var(--gray-800);">{{ $field['value'] }}</span>
                            @else
                                <span style="font-size:0.78rem;color:var(--gray-300);font-style:italic;">Not set</span>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Account Stats --}}
            <div class="card">
                <div class="card-header"><h3>Account Stats</h3></div>
                <div class="card-body">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--gray-50);">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Applications</span>
                        <span style="font-weight:700;color:var(--gray-800);">{{ $statistics['total_applications'] }}</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--gray-50);">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Documents</span>
                        <span style="font-weight:700;color:var(--gray-800);">{{ $statistics['documents_uploaded'] }}</span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--gray-50);">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Consultancy</span>
                        <span class="badge {{ $statistics['has_consultancy'] ? 'badge-success' : 'badge-secondary' }}">
                            {{ $statistics['has_consultancy'] ? 'Connected' : 'Not Connected' }}
                        </span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.4rem 0;">
                        <span style="font-size:0.82rem;color:var(--gray-500);">Member Since</span>
                        <span style="font-weight:500;font-size:0.82rem;color:var(--gray-800);">{{ $student->user->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
