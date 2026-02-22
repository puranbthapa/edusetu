@extends('layouts.consultancy')

@section('title', 'College Directory')
@section('subtitle', 'Browse verified colleges and their programs')

@section('content')

{{-- Summary Stats --}}
<div class="stats-row" style="grid-template-columns: repeat(3, 1fr);">
    <div class="stat-card">
        <div class="stat-icon" style="background: var(--primary-light); color: var(--primary);">🏛️</div>
        <div>
            <div class="stat-value">{{ $totalColleges }}</div>
            <div class="stat-label">Verified Colleges</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #ede9fe; color: #7c3aed;">📚</div>
        <div>
            <div class="stat-value">{{ $totalCourses }}</div>
            <div class="stat-label">Active Courses</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: #fef3c7; color: #d97706;">📍</div>
        <div>
            <div class="stat-value">{{ $totalCities }}</div>
            <div class="stat-label">Cities Covered</div>
        </div>
    </div>
</div>

{{-- Search & Filters --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">🔍 Search & Filter</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('consultancy.colleges') }}">
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-input" placeholder="College name, city..." value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">City</label>
                    <select name="city" class="form-select">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Country</label>
                    <select name="country" class="form-select">
                        <option value="">All Countries</option>
                        @foreach($countries as $country)
                            <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>{{ $country }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display: flex; gap: 0.5rem; margin-top: 0.75rem;">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="{{ route('consultancy.colleges') }}" class="btn btn-outline">Clear Filters</a>
            </div>
        </form>
    </div>
</div>

{{-- Results --}}
<div class="card">
    <div class="card-header">
        <h3 class="card-title">🏛️ Colleges ({{ $colleges->count() }})</h3>
    </div>
    <div class="card-body" style="padding: 0;">
        @if($colleges->count() > 0)
            <div style="display: grid; gap: 0;">
                @foreach($colleges as $college)
                <div style="padding: 1.25rem 1.5rem; border-bottom: 1px solid var(--gray-100); display: flex; align-items: flex-start; gap: 1rem; transition: background 0.15s;" onmouseover="this.style.background='var(--gray-50)'" onmouseout="this.style.background='transparent'">
                    {{-- College Avatar --}}
                    <div style="width: 52px; height: 52px; border-radius: var(--radius-md); background: linear-gradient(135deg, #059669, #047857); color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.1rem; flex-shrink: 0;">
                        {{ strtoupper(substr($college->name, 0, 2)) }}
                    </div>

                    {{-- Info --}}
                    <div style="flex: 1; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                            <a href="{{ route('consultancy.college.view', $college->id) }}" style="font-weight: 700; font-size: 0.95rem; color: var(--gray-800); text-decoration: none;">
                                {{ $college->name }}
                            </a>
                            <span class="badge badge-success" style="font-size: 0.65rem;">✓ Verified</span>
                        </div>
                        <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.78rem; color: var(--gray-500); margin-bottom: 0.5rem;">
                            <span>📍 {{ $college->city }}, {{ $college->country }}</span>
                            @if($college->email)
                                <span>✉️ {{ $college->email }}</span>
                            @endif
                            @if($college->website)
                                <span>🌐 {{ Str::limit($college->website, 30) }}</span>
                            @endif
                        </div>
                        @if($college->description)
                            <p style="font-size: 0.78rem; color: var(--gray-400); margin: 0; line-height: 1.5;">{{ Str::limit($college->description, 120) }}</p>
                        @endif
                        @if($college->facilities && is_array($college->facilities) && count($college->facilities) > 0)
                            <div style="display: flex; gap: 0.35rem; flex-wrap: wrap; margin-top: 0.4rem;">
                                @foreach(array_slice($college->facilities, 0, 4) as $facility)
                                    <span style="padding: 0.15rem 0.5rem; background: var(--gray-100); border-radius: 12px; font-size: 0.68rem; color: var(--gray-500);">{{ $facility }}</span>
                                @endforeach
                                @if(count($college->facilities) > 4)
                                    <span style="padding: 0.15rem 0.5rem; font-size: 0.68rem; color: var(--gray-400);">+{{ count($college->facilities) - 4 }} more</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    {{-- Stats & Action --}}
                    <div style="display: flex; flex-direction: column; align-items: flex-end; gap: 0.5rem; flex-shrink: 0;">
                        <div style="display: flex; gap: 1rem; text-align: center;">
                            <div>
                                <div style="font-weight: 800; font-size: 1.1rem; color: var(--primary);">{{ $college->courses_count }}</div>
                                <div style="font-size: 0.68rem; color: var(--gray-400);">Courses</div>
                            </div>
                            <div>
                                <div style="font-weight: 800; font-size: 1.1rem; color: var(--gray-600);">{{ $college->applications_count }}</div>
                                <div style="font-size: 0.68rem; color: var(--gray-400);">Applications</div>
                            </div>
                        </div>
                        <a href="{{ route('consultancy.college.view', $college->id) }}" class="btn btn-primary btn-sm">View Details →</a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">🏛️</div>
                <h4>No colleges found</h4>
                <p>Try adjusting your search or filter criteria.</p>
            </div>
        @endif
    </div>
</div>

@endsection
