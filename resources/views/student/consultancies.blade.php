@extends('layouts.student')

@section('title', 'Consultancies')
@section('subtitle', 'Find and connect with verified consultancies')

@section('content')
    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Stats --}}
    <div class="stats-row" style="grid-template-columns:repeat(3,1fr);">
        <div class="stat-card">
            <div class="stat-icon blue">🏢</div>
            <div class="stat-info">
                <div class="stat-value">{{ $consultancies->count() }}</div>
                <div class="stat-label">Verified Consultancies</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                @php
                    $myActive = $student->consultancyLinks()->where('status','accepted')->count();
                @endphp
                <div class="stat-value">{{ $myActive }}</div>
                <div class="stat-label">My Active Links</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">⏳</div>
            <div class="stat-info">
                @php
                    $myPending = $student->consultancyLinks()->where('status','pending')->count();
                @endphp
                <div class="stat-value">{{ $myPending }}</div>
                <div class="stat-label">Pending Requests</div>
            </div>
        </div>
    </div>

    {{-- How It Works --}}
    <div class="card" style="border-left:3px solid var(--info);margin-bottom:1.25rem;">
        <div class="card-body" style="display:flex;align-items:center;gap:0.75rem;">
            <span style="font-size:1.3rem;">ℹ️</span>
            <div>
                <div style="font-weight:600;font-size:0.85rem;color:var(--gray-800);">How It Works</div>
                <div style="font-size:0.8rem;color:var(--gray-500);">
                    Request a link with a consultancy. Once accepted, they can submit college applications on your behalf. Students cannot apply directly — all applications go through verified consultancies.
                </div>
            </div>
        </div>
    </div>

    {{-- Consultancy Cards --}}
    @if($consultancies->count() > 0)
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(380px,1fr));gap:1.25rem;">
            @foreach($consultancies as $consultancy)
            <div class="card" style="margin-bottom:0;{{ in_array($consultancy->id, $existingLinks) ? 'opacity:0.8;' : '' }}">
                <div class="card-body">
                    {{-- Header --}}
                    <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1rem;">
                        <div style="width:48px;height:48px;border-radius:var(--radius);background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">
                            🏢
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:700;font-size:0.95rem;color:var(--gray-900);">{{ $consultancy->company_name }}</div>
                            <div style="font-size:0.78rem;color:var(--gray-400);">{{ $consultancy->city ?? 'N/A' }}</div>
                        </div>
                        <span class="badge badge-success">Verified</span>
                    </div>

                    {{-- Details --}}
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.5rem 1rem;margin-bottom:1rem;">
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;font-weight:600;">Phone</div>
                            <div style="font-size:0.82rem;color:var(--gray-700);">{{ $consultancy->phone ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;font-weight:600;">Email</div>
                            <div style="font-size:0.82rem;color:var(--gray-700);">{{ $consultancy->email ?? 'N/A' }}</div>
                        </div>
                        <div style="grid-column:span 2;">
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;font-weight:600;">Address</div>
                            <div style="font-size:0.82rem;color:var(--gray-700);">{{ $consultancy->address ?? 'N/A' }}</div>
                        </div>
                    </div>

                    {{-- Destination Countries --}}
                    @if($consultancy->destination_countries)
                        @php
                            $countries = is_array($consultancy->destination_countries) ? $consultancy->destination_countries : (json_decode($consultancy->destination_countries, true) ?? []);
                        @endphp
                        @if(count($countries) > 0)
                        <div style="margin-bottom:1rem;">
                            <div style="font-size:0.7rem;color:var(--gray-400);text-transform:uppercase;font-weight:600;margin-bottom:0.3rem;">Destinations</div>
                            <div style="display:flex;gap:0.3rem;flex-wrap:wrap;">
                                @foreach($countries as $country)
                                    <span class="badge badge-info">{{ $country }}</span>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endif

                    {{-- Action --}}
                    <div style="border-top:1px solid var(--gray-100);padding-top:0.75rem;">
                        @if(in_array($consultancy->id, $existingLinks))
                            <div style="display:flex;align-items:center;gap:0.5rem;">
                                <span class="badge badge-dot badge-warning">Request Already Sent</span>
                            </div>
                        @else
                            <form method="POST" action="{{ route('student.consultancy.request') }}" style="display:flex;gap:0.5rem;align-items:center;">
                                @csrf
                                <input type="hidden" name="consultancy_id" value="{{ $consultancy->id }}">
                                <input type="text" name="message" placeholder="Optional message..." class="form-input" style="flex:1;padding:0.4rem 0.65rem;font-size:0.82rem;">
                                <button type="submit" class="btn btn-primary btn-sm">Request Link</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="empty-state">
                    <div class="empty-state-icon">🏢</div>
                    <h4>No Consultancies Available</h4>
                    <p>There are no verified consultancies at the moment. Please check back later.</p>
                </div>
            </div>
        </div>
    @endif
@endsection
