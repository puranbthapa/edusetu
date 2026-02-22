@extends('layouts.student')

@section('title', 'My Documents')
@section('subtitle', 'Upload and manage your important documents')

@section('content')
    {{-- Flash Messages --}}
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

    {{-- Document Stats --}}
    <div class="stats-row" style="grid-template-columns:repeat(3,1fr);">
        <div class="stat-card">
            <div class="stat-icon blue">📄</div>
            <div class="stat-info">
                <div class="stat-value">{{ $documents->count() }}</div>
                <div class="stat-label">Total Documents</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green">✅</div>
            <div class="stat-info">
                <div class="stat-value">{{ $documents->where('is_verified', true)->count() }}</div>
                <div class="stat-label">Verified</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon amber">⏳</div>
            <div class="stat-info">
                <div class="stat-value">{{ $documents->where('is_verified', false)->count() }}</div>
                <div class="stat-label">Pending Verification</div>
            </div>
        </div>
    </div>

    <div class="grid-2-1">
        {{-- Left: Documents Table --}}
        <div>
            <div class="card">
                <div class="card-header">
                    <h3>Uploaded Documents</h3>
                    <span style="font-size:0.78rem;color:var(--gray-400);">{{ $documents->count() }} total</span>
                </div>
                @if($documents->count() > 0)
                <div class="card-body-flush">
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Document</th>
                                    <th>File Name</th>
                                    <th>Size</th>
                                    <th>Status</th>
                                    <th>Uploaded</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $doc)
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:0.5rem;">
                                            <span style="font-size:1.1rem;">
                                                @php
                                                    $typeIcons = [
                                                        'passport' => '🛂',
                                                        'citizenship' => '🪪',
                                                        'academic_certificate' => '🎓',
                                                        'transcript' => '📝',
                                                        'recommendation_letter' => '✉️',
                                                        'personal_statement' => '📖',
                                                        'ielts' => '🅰️',
                                                        'toefl' => '🅱️',
                                                        'other' => '📎',
                                                    ];
                                                @endphp
                                                {{ $typeIcons[$doc->document_type] ?? '📄' }}
                                            </span>
                                            <span style="font-weight:600;color:var(--gray-800);">{{ ucfirst(str_replace('_',' ',$doc->document_type)) }}</span>
                                        </div>
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--gray-500);max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        {{ $doc->file_name }}
                                    </td>
                                    <td style="font-size:0.82rem;color:var(--gray-500);">
                                        @if($doc->file_size)
                                            {{ round($doc->file_size / 1024, 1) }} KB
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>
                                        @if($doc->is_verified)
                                            <span class="badge badge-dot badge-success">Verified</span>
                                        @else
                                            <span class="badge badge-dot badge-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td style="font-size:0.78rem;color:var(--gray-400);">{{ $doc->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('student.documents.delete', $doc->id) }}" style="display:inline;" onsubmit="return confirm('Delete this document?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-xs" style="background:var(--danger-light);color:var(--danger);border:none;cursor:pointer;">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @else
                <div class="card-body">
                    <div class="empty-state">
                        <div class="empty-state-icon">📄</div>
                        <h4>No Documents Uploaded</h4>
                        <p>Upload your documents using the form on the right to get started.</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Right: Upload Form + Checklist --}}
        <div>
            <div class="card">
                <div class="card-header"><h3>Upload Document</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('student.documents.upload') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Document Type</label>
                            <select name="document_type" class="form-select" required>
                                <option value="">Select type...</option>
                                <option value="passport">Passport</option>
                                <option value="citizenship">Citizenship</option>
                                <option value="academic_certificate">Academic Certificate</option>
                                <option value="transcript">Transcript</option>
                                <option value="recommendation_letter">Recommendation Letter</option>
                                <option value="personal_statement">Personal Statement</option>
                                <option value="ielts">IELTS Score Report</option>
                                <option value="toefl">TOEFL Score Report</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Choose File</label>
                            <input type="file" name="document" class="form-input" accept=".pdf,.jpg,.jpeg,.png" required>
                            <div style="font-size:0.72rem;color:var(--gray-400);margin-top:0.3rem;">PDF, JPG or PNG — max 5 MB</div>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Upload Document</button>
                    </form>
                </div>
            </div>

            {{-- Document Checklist --}}
            <div class="card">
                <div class="card-header"><h3>Document Checklist</h3></div>
                <div class="card-body">
                    @php
                        $requiredDocs = [
                            'passport' => 'Passport',
                            'citizenship' => 'Citizenship',
                            'academic_certificate' => 'Academic Certificate',
                            'transcript' => 'Transcript',
                            'ielts' => 'IELTS / TOEFL Score',
                            'personal_statement' => 'Personal Statement',
                        ];
                        $uploadedTypes = $documents->pluck('document_type')->toArray();
                    @endphp
                    @foreach($requiredDocs as $type => $label)
                        @php $uploaded = in_array($type, $uploadedTypes); @endphp
                        <div style="display:flex;align-items:center;gap:0.5rem;padding:0.45rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-50);' : '' }}">
                            @if($uploaded)
                                <span style="color:var(--success);font-size:1rem;">✓</span>
                            @else
                                <span style="color:var(--gray-300);font-size:1rem;">○</span>
                            @endif
                            <span style="font-size:0.82rem;color:{{ $uploaded ? 'var(--gray-800)' : 'var(--gray-400)' }};{{ $uploaded ? 'font-weight:500;' : '' }}">
                                {{ $label }}
                            </span>
                            @if($uploaded)
                                <span class="badge badge-success" style="margin-left:auto;font-size:0.65rem;">Uploaded</span>
                            @else
                                <span style="margin-left:auto;font-size:0.68rem;color:var(--gray-300);">Missing</span>
                            @endif
                        </div>
                    @endforeach
                    <div style="margin-top:0.75rem;padding:0.5rem;background:var(--info-light);border-radius:var(--radius-sm);font-size:0.78rem;color:#1e40af;">
                        💡 Having all documents ready speeds up your application process.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
