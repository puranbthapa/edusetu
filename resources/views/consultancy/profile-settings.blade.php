@extends('layouts.consultancy')

@section('title', 'Profile Settings')
@section('subtitle', 'Manage your consultancy profile, photos, documents and videos')

@section('content')

{{-- Profile Header --}}
<div class="card" style="margin-bottom:1.5rem;">
    <div class="card-body" style="padding:0;">
        <div style="position:relative;">
            {{-- Thumbnail Banner --}}
            <div style="height:200px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:var(--radius) var(--radius) 0 0;overflow:hidden;">
                @if($consultancy->thumbnail)
                    <img src="{{ Storage::url($consultancy->thumbnail) }}" alt="Consultancy thumbnail"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.5);">
                        <div style="text-align:center;">
                            <span style="font-size:3rem;">🏢</span>
                            <div style="font-size:0.85rem;margin-top:0.5rem;">No thumbnail photo uploaded</div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Logo Overlay --}}
            <div style="position:absolute;bottom:-40px;left:2rem;display:flex;align-items:end;gap:1.25rem;">
                <div style="width:88px;height:88px;border-radius:var(--radius);background:white;box-shadow:var(--shadow-md);display:flex;align-items:center;justify-content:center;overflow:hidden;border:3px solid white;">
                    @if($consultancy->logo)
                        <img src="{{ Storage::url($consultancy->logo) }}" alt="Logo" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--accent),var(--primary));display:flex;align-items:center;justify-content:center;color:white;font-size:1.5rem;font-weight:800;">
                            {{ strtoupper(substr($consultancy->company_name, 0, 2)) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div style="padding:3.25rem 2rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div>
                <h2 style="font-size:1.25rem;font-weight:700;color:var(--gray-900);margin-bottom:0.15rem;">{{ $consultancy->company_name }}</h2>
                <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
                    <span style="font-size:0.835rem;color:var(--gray-500);">📍 {{ $consultancy->city }}</span>
                    @if($consultancy->isVerified())
                        <span class="badge badge-success">✓ Verified</span>
                    @else
                        <span class="badge badge-warning">● {{ ucfirst($consultancy->verification_status) }}</span>
                    @endif
                </div>
            </div>
            <div style="display:flex;gap:0.5rem;">
                <button onclick="document.getElementById('thumbnailInput').click();" class="btn btn-outline btn-sm">
                    📷 Change Thumbnail
                </button>
                <button onclick="document.getElementById('logoInput').click();" class="btn btn-primary btn-sm">
                    🖼️ Change Logo
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Hidden file upload forms --}}
<form method="POST" action="{{ route('consultancy.profile.thumbnail') }}" enctype="multipart/form-data" id="thumbnailForm" style="display:none;">
    @csrf
    <input type="file" id="thumbnailInput" name="thumbnail" accept="image/*" onchange="document.getElementById('thumbnailForm').submit();">
</form>
<form method="POST" action="{{ route('consultancy.profile.logo') }}" enctype="multipart/form-data" id="logoForm" style="display:none;">
    @csrf
    <input type="file" id="logoInput" name="logo" accept="image/*" onchange="document.getElementById('logoForm').submit();">
</form>

{{-- Main Content Grid --}}
<div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;">
    {{-- Left Column: Profile Form --}}
    <div>
        <div class="card">
            <div class="card-header">
                <h3>🏢 Basic Information</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('consultancy.profile.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Shareable Link --}}
                    <div style="background:var(--primary-light);border:1px solid var(--accent-light);border-radius:var(--radius-sm);padding:0.85rem 1.15rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:0.68rem;font-weight:600;color:var(--primary);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.2rem;">Your Shareable Consultancy Link</div>
                            <div style="font-size:0.85rem;font-weight:600;color:var(--gray-800);word-break:break-all;" id="shareableLink">{{ url('/consultancy/' . $consultancy->slug) }}</div>
                        </div>
                        <button type="button" onclick="copyLink()" class="btn btn-primary btn-sm" style="flex-shrink:0;">
                            📋 Copy Link
                        </button>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Company Name *</label>
                            <input type="text" name="company_name" class="form-input" value="{{ old('company_name', $consultancy->company_name) }}" required id="companyName">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Slug (URL) * <span style="color:var(--gray-400);font-weight:400;">— lowercase, hyphens only</span></label>
                            <div style="display:flex;align-items:center;gap:0;">
                                <span style="background:var(--gray-100);border:1px solid var(--gray-300);border-right:none;border-radius:var(--radius-sm) 0 0 var(--radius-sm);padding:0.55rem 0.65rem;font-size:0.78rem;color:var(--gray-500);white-space:nowrap;">/consultancy/</span>
                                <input type="text" name="slug" class="form-input" value="{{ old('slug', $consultancy->slug) }}" required id="slugInput" style="border-radius:0 var(--radius-sm) var(--radius-sm) 0;" pattern="[a-z0-9]+(?:-[a-z0-9]+)*">
                            </div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-input" value="{{ old('email', $consultancy->email) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-input" value="{{ old('phone', $consultancy->phone) }}" required>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem;margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Registration Number *</label>
                            <input type="text" name="registration_number" class="form-input" value="{{ old('registration_number', $consultancy->registration_number) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-input" value="{{ old('city', $consultancy->city) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Established Year</label>
                            <input type="text" name="established_year" class="form-input" value="{{ old('established_year', $consultancy->established_year) }}" placeholder="e.g. 2015">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address *</label>
                        <input type="text" name="address" class="form-input" value="{{ old('address', $consultancy->address) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Website</label>
                        <input type="url" name="website" class="form-input" value="{{ old('website', $consultancy->website) }}" placeholder="https://example.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-textarea" rows="4" placeholder="Describe your consultancy services...">{{ old('description', $consultancy->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Services Offered</label>
                        <textarea name="services_offered" class="form-textarea" rows="3" placeholder="Visa processing, University admission, IELTS prep...">{{ old('services_offered', $consultancy->services_offered) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Destination Countries <span style="color:var(--gray-400);font-weight:400;">(comma-separated)</span></label>
                        <input type="text" name="destination_countries" class="form-input" value="{{ old('destination_countries', is_array($consultancy->destination_countries) ? implode(', ', $consultancy->destination_countries) : '') }}" placeholder="USA, UK, Australia, Canada">
                    </div>

                    <div style="display:flex;justify-content:flex-end;padding-top:0.5rem;">
                        <button type="submit" class="btn btn-primary">
                            ✅ Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Right Column: Media & Documents --}}
    <div>
        {{-- YouTube Videos --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div class="card-header">
                <h3>🎬 YouTube Videos</h3>
            </div>
            <div class="card-body">
                @if(!empty($consultancy->youtube_videos) && count($consultancy->youtube_videos) > 0)
                    <div style="margin-bottom:1.25rem;">
                        @foreach($consultancy->youtube_videos as $index => $video)
                            <div style="display:flex;align-items:center;gap:0.65rem;padding:0.65rem 0;border-bottom:1px solid var(--gray-200);{{ $loop->last ? 'border-bottom:none;' : '' }}">
                                @php
                                    $videoId = '';
                                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $video['url'], $m)) {
                                        $videoId = $m[1];
                                    }
                                @endphp
                                <div style="width:56px;height:40px;border-radius:var(--radius-sm);overflow:hidden;flex-shrink:0;background:var(--gray-100);">
                                    @if($videoId)
                                        <img src="https://img.youtube.com/vi/{{ $videoId }}/default.jpg" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">🎥</div>
                                    @endif
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:0.78rem;font-weight:600;color:var(--gray-800);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $video['title'] ?? 'Untitled' }}</div>
                                    <a href="{{ $video['url'] }}" target="_blank" style="font-size:0.68rem;color:var(--primary);">View →</a>
                                </div>
                                <form method="POST" action="{{ route('consultancy.profile.youtube.remove', $index) }}" onsubmit="return confirm('Remove this video?');" style="flex-shrink:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs" style="color:var(--danger);background:none;border:none;cursor:pointer;">✕</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:1.5rem 1rem;color:var(--gray-400);">
                        <div style="font-size:2rem;margin-bottom:0.5rem;">🎬</div>
                        <p style="font-size:0.78rem;">No videos added yet</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('consultancy.profile.youtube.add') }}" style="border-top:1px solid var(--gray-200);padding-top:1rem;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Video Title</label>
                        <input type="text" name="video_title" class="form-input" placeholder="Office Tour 2026" style="font-size:0.8rem;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">YouTube URL *</label>
                        <input type="url" name="youtube_url" class="form-input" placeholder="https://youtube.com/watch?v=..." required style="font-size:0.8rem;">
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm" style="width:100%;">
                        ➕ Add Video
                    </button>
                </form>
            </div>
        </div>

        {{-- Documents --}}
        <div class="card">
            <div class="card-header">
                <h3>📁 Documents</h3>
            </div>
            <div class="card-body">
                @if(!empty($consultancy->documents) && count($consultancy->documents) > 0)
                    <div style="margin-bottom:1.25rem;">
                        @foreach($consultancy->documents as $index => $doc)
                            <div style="display:flex;align-items:center;gap:0.65rem;padding:0.65rem 0;border-bottom:1px solid var(--gray-200);{{ $loop->last ? 'border-bottom:none;' : '' }}">
                                <div style="width:38px;height:38px;border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.2rem;
                                    {{ Str::endsWith($doc['original_name'] ?? '', '.pdf') ? 'background:#fee2e2;' : 'background:#dbeafe;' }}">
                                    {{ Str::endsWith($doc['original_name'] ?? '', '.pdf') ? '📕' : '📄' }}
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:0.78rem;font-weight:600;color:var(--gray-800);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $doc['title'] }}</div>
                                    <div style="font-size:0.65rem;color:var(--gray-400);">
                                        {{ $doc['type'] ?? 'General' }} • {{ number_format(($doc['size'] ?? 0) / 1024, 0) }} KB
                                    </div>
                                </div>
                                <div style="display:flex;gap:0.25rem;flex-shrink:0;">
                                    <a href="{{ Storage::url($doc['path']) }}" target="_blank" style="font-size:0.78rem;color:var(--primary);padding:0.2rem 0.4rem;">⬇</a>
                                    <form method="POST" action="{{ route('consultancy.profile.document.remove', $index) }}" onsubmit="return confirm('Remove this document?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs" style="color:var(--danger);background:none;border:none;cursor:pointer;">✕</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:1.5rem 1rem;color:var(--gray-400);">
                        <div style="font-size:2rem;margin-bottom:0.5rem;">📂</div>
                        <p style="font-size:0.78rem;">No documents uploaded yet</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('consultancy.profile.document.upload') }}" enctype="multipart/form-data" style="border-top:1px solid var(--gray-200);padding-top:1rem;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Document Title *</label>
                        <input type="text" name="document_title" class="form-input" placeholder="Business Registration Certificate" required style="font-size:0.8rem;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="document_type" class="form-select" style="font-size:0.8rem;">
                            <option value="General">General</option>
                            <option value="Registration">Registration</option>
                            <option value="License">License</option>
                            <option value="Certification">Certification</option>
                            <option value="Agreement">Agreement</option>
                            <option value="Brochure">Brochure</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">File * <span style="color:var(--gray-400);font-weight:400;">(PDF, DOC, JPG — max 10MB)</span></label>
                        <input type="file" name="document" class="form-input" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required style="font-size:0.8rem;">
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm" style="width:100%;">
                        ⬆️ Upload Document
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    const nameInput = document.getElementById('companyName');
    const slugInput = document.getElementById('slugInput');
    let lastAutoSlug = slugify(nameInput.value);

    nameInput.addEventListener('input', function() {
        if (slugInput.value === lastAutoSlug || slugInput.value === '') {
            lastAutoSlug = slugify(this.value);
            slugInput.value = lastAutoSlug;
            updatePreview();
        }
    });

    slugInput.addEventListener('input', function() {
        this.value = this.value.toLowerCase().replace(/[^a-z0-9-]/g, '').replace(/-+/g, '-');
        updatePreview();
    });

    function slugify(text) {
        return text.toString().toLowerCase().trim()
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '')
            .replace(/-+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    function updatePreview() {
        var base = '{{ url("/consultancy") }}/';
        document.getElementById('shareableLink').textContent = base + slugInput.value;
    }

    function copyLink() {
        var link = document.getElementById('shareableLink').textContent;
        navigator.clipboard.writeText(link).then(function() {
            var btn = event.target.closest('button');
            var orig = btn.innerHTML;
            btn.innerHTML = '✅ Copied!';
            btn.style.background = 'var(--success)';
            btn.style.borderColor = 'var(--success)';
            setTimeout(function() {
                btn.innerHTML = orig;
                btn.style.background = '';
                btn.style.borderColor = '';
            }, 2000);
        });
    }
</script>
@endsection
