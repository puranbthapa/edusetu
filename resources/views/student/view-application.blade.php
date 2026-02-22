@extends('layouts.student')

@section('title', 'Application Details')
@section('subtitle', 'Application ' . ($application->application_number ?? '#' . $application->id))

@section('content')
    @php
        $statusConfig = [
            'submitted' => ['label' => 'Submitted', 'class' => 'badge-info', 'icon' => '📨', 'color' => 'var(--info)'],
            'under_review' => ['label' => 'Under Review', 'class' => 'badge-warning', 'icon' => '🔍', 'color' => 'var(--warning)'],
            'documents_requested' => ['label' => 'Docs Requested', 'class' => 'badge-purple', 'icon' => '📎', 'color' => 'var(--purple)'],
            'interview_scheduled' => ['label' => 'Interview Scheduled', 'class' => 'badge-primary', 'icon' => '🗓️', 'color' => 'var(--primary)'],
            'offer_issued' => ['label' => 'Offer Issued', 'class' => 'badge-success', 'icon' => '🎉', 'color' => 'var(--success)'],
            'accepted_by_student' => ['label' => 'Accepted', 'class' => 'badge-success', 'icon' => '✅', 'color' => 'var(--success)'],
            'rejected' => ['label' => 'Rejected', 'class' => 'badge-danger', 'icon' => '✗', 'color' => 'var(--danger)'],
            'waitlisted' => ['label' => 'Waitlisted', 'class' => 'badge-secondary', 'icon' => '⏳', 'color' => 'var(--gray-400)'],
            'fees_paid' => ['label' => 'Fees Paid', 'class' => 'badge-success', 'icon' => '💰', 'color' => 'var(--success)'],
            'registered' => ['label' => 'Registered', 'class' => 'badge-success', 'icon' => '🎓', 'color' => 'var(--success)'],
        ];
        $currentStatus = $statusConfig[$application->status] ?? ['label' => ucfirst(str_replace('_',' ',$application->status)), 'class' => 'badge-secondary', 'icon' => '•', 'color' => 'var(--gray-400)'];
    @endphp

    {{-- Back Link --}}
    <div style="margin-bottom:1rem;">
        <a href="{{ route('student.applications') }}" class="btn btn-ghost btn-sm">← Back to Applications</a>
    </div>

    {{-- Status Banner --}}
    <div class="card" style="border-left:4px solid {{ $currentStatus['color'] }};margin-bottom:1.5rem;">
        <div class="card-body" style="display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:1rem;">
                <span style="font-size:2rem;">{{ $currentStatus['icon'] }}</span>
                <div>
                    <div style="font-size:0.78rem;color:var(--gray-400);text-transform:uppercase;letter-spacing:0.5px;font-weight:600;">Current Status</div>
                    <div style="font-size:1.2rem;font-weight:800;color:var(--gray-900);">{{ $currentStatus['label'] }}</div>
                </div>
            </div>
            <div style="text-align:right;">
                <div style="font-size:0.78rem;color:var(--gray-400);">Application Number</div>
                <div style="font-weight:700;color:var(--primary);">{{ $application->application_number ?? '#' . $application->id }}</div>
            </div>
        </div>
    </div>

    <div class="grid-2-1">
        {{-- Left Column --}}
        <div>
            {{-- Course & College Details --}}
            <div class="card">
                <div class="card-header"><h3>Course & College Information</h3></div>
                <div class="card-body">
                    <div class="form-grid-2">
                        <div>
                            <div style="font-size:0.72rem;text-transform:uppercase;color:var(--gray-400);font-weight:600;letter-spacing:0.5px;margin-bottom:0.25rem;">Course</div>
                            <div style="font-weight:700;font-size:1rem;color:var(--gray-900);">{{ $application->course->name ?? 'N/A' }}</div>
                        </div>
                        <div>
                            <div style="font-size:0.72rem;text-transform:uppercase;color:var(--gray-400);font-weight:600;letter-spacing:0.5px;margin-bottom:0.25rem;">College</div>
                            <div style="font-weight:700;font-size:1rem;color:var(--gray-900);">{{ $application->college->name ?? 'N/A' }}</div>
                        </div>
                    </div>

                    @if($application->course)
                    <hr style="border:0;border-top:1px solid var(--gray-100);margin:1rem 0;">
                    <div class="form-grid-3">
                        @if($application->course->level)
                        <div>
                            <div style="font-size:0.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Level</div>
                            <div style="font-size:0.85rem;font-weight:500;color:var(--gray-700);">{{ ucfirst($application->course->level) }}</div>
                        </div>
                        @endif
                        @if($application->course->duration)
                        <div>
                            <div style="font-size:0.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Duration</div>
                            <div style="font-size:0.85rem;font-weight:500;color:var(--gray-700);">{{ $application->course->duration }}</div>
                        </div>
                        @endif
                        @if($application->course->tuition_fee)
                        <div>
                            <div style="font-size:0.72rem;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:0.2rem;">Tuition Fee</div>
                            <div style="font-size:0.85rem;font-weight:500;color:var(--gray-700);">${{ number_format($application->course->tuition_fee) }}</div>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            {{-- Consultancy --}}
            <div class="card">
                <div class="card-header"><h3>Consultancy</h3></div>
                <div class="card-body">
                    <div style="display:flex;align-items:center;gap:1rem;">
                        <div style="width:48px;height:48px;border-radius:var(--radius);background:var(--primary-light);display:flex;align-items:center;justify-content:center;font-size:1.3rem;flex-shrink:0;">
                            🏢
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:0.95rem;color:var(--gray-900);">{{ $application->consultancy->company_name ?? 'N/A' }}</div>
                            @if($application->consultancy)
                                <div style="font-size:0.82rem;color:var(--gray-500);">{{ $application->consultancy->address ?? '' }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Cover Letter --}}
            @if($application->cover_letter)
            <div class="card">
                <div class="card-header"><h3>Cover Letter</h3></div>
                <div class="card-body">
                    <div style="font-size:0.85rem;color:var(--gray-600);line-height:1.7;white-space:pre-wrap;">{{ $application->cover_letter }}</div>
                </div>
            </div>
            @endif

            {{-- Application Documents --}}
            @if($application->documents && $application->documents->count() > 0)
            <div class="card">
                <div class="card-header"><h3>Application Documents</h3></div>
                <div class="card-body-flush">
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Document</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($application->documents as $doc)
                                <tr>
                                    <td style="font-weight:500;">{{ ucfirst(str_replace('_',' ',$doc->document_type ?? $doc->type ?? 'Document')) }}</td>
                                    <td>
                                        @if($doc->is_verified ?? false)
                                            <span class="badge badge-success">Verified</span>
                                        @else
                                            <span class="badge badge-warning">Pending</span>
                                        @endif
                                    </td>
                                    <td style="font-size:0.78rem;color:var(--gray-400);">{{ $doc->created_at->format('M d, Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif
        </div>

        {{-- Right Column --}}
        <div>
            {{-- Application Info --}}
            <div class="card">
                <div class="card-header"><h3>Application Info</h3></div>
                <div class="card-body">
                    @php
                        $infoItems = [
                            ['label' => 'Application Number', 'value' => $application->application_number ?? '#' . $application->id],
                            ['label' => 'Status', 'value' => $currentStatus['label'], 'badge' => $currentStatus['class']],
                            ['label' => 'Submitted On', 'value' => $application->created_at->format('M d, Y h:i A')],
                            ['label' => 'Last Updated', 'value' => $application->updated_at->format('M d, Y h:i A')],
                        ];
                    @endphp
                    @foreach($infoItems as $item)
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.5rem 0;{{ !$loop->last ? 'border-bottom:1px solid var(--gray-50);' : '' }}">
                        <span style="font-size:0.82rem;color:var(--gray-500);">{{ $item['label'] }}</span>
                        @if(isset($item['badge']))
                            <span class="badge badge-dot {{ $item['badge'] }}">{{ $item['value'] }}</span>
                        @else
                            <span style="font-size:0.82rem;font-weight:600;color:var(--gray-800);">{{ $item['value'] }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Status Timeline --}}
            <div class="card">
                <div class="card-header"><h3>Status History</h3></div>
                <div class="card-body">
                    @if($application->statusLogs && $application->statusLogs->count() > 0)
                        <div class="timeline">
                            @foreach($application->statusLogs->sortByDesc('created_at') as $log)
                            <div class="timeline-item">
                                <div class="timeline-dot" style="background:{{ ($statusConfig[$log->new_status ?? ''] ?? [])['color'] ?? 'var(--gray-400)' }};"></div>
                                <div class="timeline-content">
                                    <div class="timeline-title">
                                        {{ ($statusConfig[$log->new_status ?? ''] ?? [])['label'] ?? ucfirst(str_replace('_',' ',$log->new_status ?? 'Updated')) }}
                                    </div>
                                    @if($log->notes)
                                        <div style="font-size:0.78rem;color:var(--gray-600);margin-top:0.15rem;">{{ $log->notes }}</div>
                                    @endif
                                    <div class="timeline-meta">
                                        {{ $log->created_at->format('M d, Y h:i A') }}
                                        @if($log->changedBy)
                                            · by {{ $log->changedBy->name }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="timeline">
                            <div class="timeline-item">
                                <div class="timeline-dot"></div>
                                <div class="timeline-content">
                                    <div class="timeline-title">Application {{ ucfirst(str_replace('_',' ',$application->status)) }}</div>
                                    <div class="timeline-meta">{{ $application->created_at->format('M d, Y h:i A') }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Admin Notes --}}
            @if($application->admin_notes)
            <div class="card" style="border-left:3px solid var(--warning);">
                <div class="card-header"><h3>Notes from College</h3></div>
                <div class="card-body">
                    <div style="font-size:0.85rem;color:var(--gray-600);line-height:1.6;">{{ $application->admin_notes }}</div>
                </div>
            </div>
            @endif

            {{-- Help --}}
            <div class="card" style="border-left:3px solid var(--info);">
                <div class="card-body">
                    <div style="font-weight:700;font-size:0.85rem;color:var(--gray-800);margin-bottom:0.35rem;">ℹ️ Need Help?</div>
                    <div style="font-size:0.8rem;color:var(--gray-500);line-height:1.5;">
                        Contact your consultancy if you have questions about this application. They can provide updates and help with any required documents.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
