@extends('layouts.college')

@section('title', 'Profile Settings')
@section('subtitle', 'Manage your college profile, photos, documents and videos')

@section('content')

{{-- Profile Header --}}
<div class="card mb-6">
    <div class="card-body" style="padding:0;">
        <div style="position:relative;">
            {{-- Thumbnail Banner --}}
            <div style="height:200px;background:linear-gradient(135deg,var(--primary),var(--primary-light));border-radius:var(--radius-lg) var(--radius-lg) 0 0;overflow:hidden;">
                @if($college->thumbnail)
                    <img src="{{ Storage::url($college->thumbnail) }}" alt="College thumbnail"
                         style="width:100%;height:100%;object-fit:cover;">
                @else
                    <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,0.5);">
                        <div style="text-align:center;">
                            <i class="bi bi-image" style="font-size:3rem;"></i>
                            <div style="font-size:0.85rem;margin-top:0.5rem;">No thumbnail photo uploaded</div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Logo Overlay --}}
            <div style="position:absolute;bottom:-40px;left:2rem;display:flex;align-items:end;gap:1.25rem;">
                <div style="width:88px;height:88px;border-radius:var(--radius-lg);background:white;box-shadow:var(--shadow-md);display:flex;align-items:center;justify-content:center;overflow:hidden;border:3px solid white;">
                    @if($college->logo)
                        <img src="{{ Storage::url($college->logo) }}" alt="Logo" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <div style="width:100%;height:100%;background:linear-gradient(135deg,var(--primary-light),var(--primary));display:flex;align-items:center;justify-content:center;color:white;font-size:1.5rem;font-weight:800;">
                            {{ strtoupper(substr($college->name, 0, 2)) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div style="padding:3.25rem 2rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div>
                <h2 style="font-size:1.25rem;font-weight:700;color:var(--gray-900);margin-bottom:0.15rem;">{{ $college->name }}</h2>
                <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
                    <span style="font-size:0.835rem;color:var(--gray-500);">
                        <i class="bi bi-geo-alt"></i> {{ $college->city }}, {{ $college->country }}
                    </span>
                    @if($college->isVerified())
                        <span class="badge badge-success badge-dot">Verified</span>
                    @else
                        <span class="badge badge-warning badge-dot">{{ ucfirst($college->verification_status) }}</span>
                    @endif
                </div>
            </div>
            <div style="display:flex;gap:0.5rem;">
                <button onclick="document.getElementById('thumbnailInput').click();" class="btn btn-outline btn-sm">
                    <i class="bi bi-camera"></i> Change Thumbnail
                </button>
                <button onclick="document.getElementById('logoInput').click();" class="btn btn-primary btn-sm">
                    <i class="bi bi-person-square"></i> Change Logo
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Hidden file upload forms --}}
<form method="POST" action="{{ route('college.profile.thumbnail') }}" enctype="multipart/form-data" id="thumbnailForm" style="display:none;">
    @csrf
    <input type="file" id="thumbnailInput" name="thumbnail" accept="image/*" onchange="document.getElementById('thumbnailForm').submit();">
</form>
<form method="POST" action="{{ route('college.profile.logo') }}" enctype="multipart/form-data" id="logoForm" style="display:none;">
    @csrf
    <input type="file" id="logoInput" name="logo" accept="image/*" onchange="document.getElementById('logoForm').submit();">
</form>

{{-- Main Content Grid --}}
<div class="grid-3-1">
    {{-- Left Column: Profile Form --}}
    <div>
        {{-- Basic Information --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-building" style="margin-right:0.5rem;color:var(--primary);"></i> Basic Information</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('college.profile.update') }}">
                    @csrf
                    @method('PUT')

                    {{-- Shareable Link --}}
                    <div style="background:var(--primary-50);border:1px solid var(--primary-100);border-radius:var(--radius);padding:0.85rem 1.15rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:0.68rem;font-weight:600;color:var(--primary);text-transform:uppercase;letter-spacing:0.05em;margin-bottom:0.2rem;">Your Shareable College Link</div>
                            <div style="font-size:0.85rem;font-weight:600;color:var(--gray-800);word-break:break-all;" id="shareableLink">{{ url('/college/' . $college->slug) }}</div>
                        </div>
                        <button type="button" onclick="copyLink()" class="btn btn-primary btn-sm" style="flex-shrink:0;">
                            <i class="bi bi-clipboard"></i> Copy Link
                        </button>
                    </div>

                    <div class="form-grid form-grid-2" style="margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">College Name *</label>
                            <input type="text" name="name" class="form-input" value="{{ old('name', $college->name) }}" required id="collegeName">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Slug (URL) * <span style="color:var(--gray-400);font-weight:400;">— lowercase, hyphens only</span></label>
                            <div style="display:flex;align-items:center;gap:0;">
                                <span style="background:var(--gray-100);border:1px solid var(--gray-300);border-right:none;border-radius:var(--radius) 0 0 var(--radius);padding:0.55rem 0.65rem;font-size:0.78rem;color:var(--gray-500);white-space:nowrap;">/college/</span>
                                <input type="text" name="slug" class="form-input" value="{{ old('slug', $college->slug) }}" required id="slugInput" style="border-radius:0 var(--radius) var(--radius) 0;" pattern="[a-z0-9]+(?:-[a-z0-9]+)*">
                            </div>
                        </div>
                    </div>

                    <div class="form-grid form-grid-2" style="margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-input" value="{{ old('email', $college->email) }}" required>
                        </div>

                    <div class="form-grid form-grid-3" style="margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Phone *</label>
                            <input type="text" name="phone" class="form-input" value="{{ old('phone', $college->phone) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">City *</label>
                            <input type="text" name="city" class="form-input" value="{{ old('city', $college->city) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Country *</label>
                            <input type="text" name="country" class="form-input" value="{{ old('country', $college->country) }}" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address *</label>
                        <input type="text" name="address" class="form-input" value="{{ old('address', $college->address) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Website</label>
                        <input type="url" name="website" class="form-input" value="{{ old('website', $college->website) }}" placeholder="https://example.com">
                    </div>

                    <div class="form-grid form-grid-3" style="margin-bottom:1rem;">
                        <div class="form-group">
                            <label class="form-label">Established Year</label>
                            <input type="text" name="established_year" class="form-input" value="{{ old('established_year', $college->established_year) }}" placeholder="e.g. 1990">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Affiliation</label>
                            <input type="text" name="affiliation" class="form-input" value="{{ old('affiliation', $college->affiliation) }}" placeholder="e.g. Tribhuvan University">
                        </div>
                        <div class="form-group">
                            <label class="form-label">College Type</label>
                            <select name="college_type" class="form-select">
                                <option value="">Select type</option>
                                <option value="Government" {{ old('college_type', $college->college_type) === 'Government' ? 'selected' : '' }}>Government</option>
                                <option value="Private" {{ old('college_type', $college->college_type) === 'Private' ? 'selected' : '' }}>Private</option>
                                <option value="Community" {{ old('college_type', $college->college_type) === 'Community' ? 'selected' : '' }}>Community</option>
                                <option value="Autonomous" {{ old('college_type', $college->college_type) === 'Autonomous' ? 'selected' : '' }}>Autonomous</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-textarea" rows="4" placeholder="Write about your college...">{{ old('description', $college->description) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Facilities <span style="color:var(--gray-400);font-weight:400;">(comma-separated)</span></label>
                        <input type="text" name="facilities" class="form-input" value="{{ old('facilities', is_array($college->facilities) ? implode(', ', $college->facilities) : '') }}" placeholder="Library, Lab, Hostel, Sports, Cafeteria">
                    </div>

                    <div style="display:flex;justify-content:flex-end;padding-top:0.5rem;">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Right Column: Media & Documents --}}
    <div>
        {{-- YouTube Videos --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-youtube" style="margin-right:0.5rem;color:#dc2626;"></i> YouTube Videos</h3>
            </div>
            <div class="card-body">
                {{-- Existing videos --}}
                @if(!empty($college->youtube_videos) && count($college->youtube_videos) > 0)
                    <div style="margin-bottom:1.25rem;">
                        @foreach($college->youtube_videos as $index => $video)
                            <div style="display:flex;align-items:center;gap:0.65rem;padding:0.65rem 0;border-bottom:1px solid var(--gray-100);{{ $loop->last ? 'border-bottom:none;' : '' }}">
                                @php
                                    $videoId = '';
                                    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $video['url'], $m)) {
                                        $videoId = $m[1];
                                    }
                                @endphp
                                <div style="width:56px;height:40px;border-radius:6px;overflow:hidden;flex-shrink:0;background:var(--gray-100);">
                                    @if($videoId)
                                        <img src="https://img.youtube.com/vi/{{ $videoId }}/default.jpg" alt="" style="width:100%;height:100%;object-fit:cover;">
                                    @else
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;"><i class="bi bi-play-btn" style="color:var(--gray-400);"></i></div>
                                    @endif
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:0.78rem;font-weight:600;color:var(--gray-800);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $video['title'] ?? 'Untitled' }}</div>
                                    <a href="{{ $video['url'] }}" target="_blank" style="font-size:0.68rem;color:var(--primary);text-decoration:none;">View &rarr;</a>
                                </div>
                                <form method="POST" action="{{ route('college.profile.youtube.remove', $index) }}" onsubmit="return confirm('Remove this video?');" style="flex-shrink:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger);"><i class="bi bi-x-lg"></i></button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state" style="padding:1.5rem 1rem;">
                        <div class="empty-state-icon"><i class="bi bi-youtube" style="color:#dc2626;"></i></div>
                        <p style="font-size:0.78rem;">No videos added yet</p>
                    </div>
                @endif

                {{-- Add new video --}}
                <form method="POST" action="{{ route('college.profile.youtube.add') }}" style="border-top:1px solid var(--gray-100);padding-top:1rem;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Video Title</label>
                        <input type="text" name="video_title" class="form-input" placeholder="Campus Tour 2026" style="font-size:0.8rem;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">YouTube URL *</label>
                        <input type="url" name="youtube_url" class="form-input" placeholder="https://youtube.com/watch?v=..." required style="font-size:0.8rem;">
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm" style="width:100%;">
                        <i class="bi bi-plus-lg"></i> Add Video
                    </button>
                </form>
            </div>
        </div>

        {{-- Documents --}}
        <div class="card">
            <div class="card-header">
                <h3><i class="bi bi-folder-fill" style="margin-right:0.5rem;color:var(--warning);"></i> Documents</h3>
            </div>
            <div class="card-body">
                {{-- Existing documents --}}
                @if(!empty($college->documents) && count($college->documents) > 0)
                    <div style="margin-bottom:1.25rem;">
                        @foreach($college->documents as $index => $doc)
                            <div style="display:flex;align-items:center;gap:0.65rem;padding:0.65rem 0;border-bottom:1px solid var(--gray-100);{{ $loop->last ? 'border-bottom:none;' : '' }}">
                                <div style="width:38px;height:38px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                    {{ Str::endsWith($doc['original_name'] ?? '', '.pdf') ? 'background:#fee2e2;color:#dc2626;' : 'background:#dbeafe;color:#2563eb;' }}">
                                    <i class="bi {{ Str::endsWith($doc['original_name'] ?? '', '.pdf') ? 'bi-file-earmark-pdf' : 'bi-file-earmark' }}" style="font-size:1rem;"></i>
                                </div>
                                <div style="flex:1;min-width:0;">
                                    <div style="font-size:0.78rem;font-weight:600;color:var(--gray-800);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $doc['title'] }}</div>
                                    <div style="font-size:0.65rem;color:var(--gray-400);">
                                        {{ $doc['type'] ?? 'General' }} &bull; {{ number_format(($doc['size'] ?? 0) / 1024, 0) }} KB
                                    </div>
                                </div>
                                <div style="display:flex;gap:0.25rem;flex-shrink:0;">
                                    <a href="{{ Storage::url($doc['path']) }}" target="_blank" class="btn btn-ghost btn-xs" style="color:var(--primary);"><i class="bi bi-download"></i></a>
                                    <form method="POST" action="{{ route('college.profile.document.remove', $index) }}" onsubmit="return confirm('Remove this document?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-xs" style="color:var(--danger);"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state" style="padding:1.5rem 1rem;">
                        <div class="empty-state-icon"><i class="bi bi-folder2-open" style="color:var(--warning);"></i></div>
                        <p style="font-size:0.78rem;">No documents uploaded yet</p>
                    </div>
                @endif

                {{-- Upload new document --}}
                <form method="POST" action="{{ route('college.profile.document.upload') }}" enctype="multipart/form-data" style="border-top:1px solid var(--gray-100);padding-top:1rem;">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Document Title *</label>
                        <input type="text" name="document_title" class="form-input" placeholder="Accreditation Certificate" required style="font-size:0.8rem;">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Type</label>
                        <select name="document_type" class="form-select" style="font-size:0.8rem;">
                            <option value="General">General</option>
                            <option value="Accreditation">Accreditation</option>
                            <option value="License">License</option>
                            <option value="Brochure">Brochure</option>
                            <option value="Prospectus">Prospectus</option>
                            <option value="Affiliation Letter">Affiliation Letter</option>
                            <option value="Registration">Registration</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">File * <span style="color:var(--gray-400);font-weight:400;">(PDF, DOC, JPG — max 10MB)</span></label>
                        <input type="file" name="document" class="form-input" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required style="font-size:0.8rem;">
                    </div>
                    <button type="submit" class="btn btn-outline btn-sm" style="width:100%;">
                        <i class="bi bi-upload"></i> Upload Document
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Auto-generate slug from name (only if slug matches old auto-generated value)
    const nameInput = document.getElementById('collegeName');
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
        var base = '{{ url("/college") }}/';
        document.getElementById('shareableLink').textContent = base + slugInput.value;
    }

    function copyLink() {
        var link = document.getElementById('shareableLink').textContent;
        navigator.clipboard.writeText(link).then(function() {
            var btn = event.target.closest('button');
            var orig = btn.innerHTML;
            btn.innerHTML = '<i class="bi bi-check-lg"></i> Copied!';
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
