@extends('layouts.admin')

@section('title', 'Minimum Commission Setting')

@section('content')
<div class="card" style="max-width: 550px; margin: 0 auto;">
    <div class="card-header"><h3 class="card-title">Set Minimum Commission</h3></div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="margin-bottom:0;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <p class="text-muted mb-3">Set minimum commission values for both types. Colleges cannot set commission below these thresholds. Set a value to 0 to disable enforcement for that type.</p>
        <form method="POST" action="{{ route('admin.settings.commission.update') }}">
            @csrf

            <div class="form-group mb-3">
                <label for="percentage"><strong>Minimum Percentage (%)</strong></label>
                <input type="number" step="0.01" min="0" max="100" name="percentage" id="percentage" class="form-control" value="{{ $min['percentage'] ?? 0 }}" required>
                <small class="text-muted">Minimum percentage commission a college must offer (e.g. 10 for 10%)</small>
            </div>

            <hr>

            <div class="form-group mb-3">
                <label for="flat"><strong>Minimum Flat Amount</strong></label>
                <div class="input-group">
                    <input type="number" step="0.01" min="0" name="flat" id="flat" class="form-control" value="{{ $min['flat'] ?? 0 }}" required>
                    <input type="text" name="currency" id="currency" class="form-control" style="max-width: 80px;" value="{{ $min['currency'] ?? 'NPR' }}" placeholder="NPR">
                </div>
                <small class="text-muted">Minimum flat commission amount a college must offer</small>
            </div>

            <button type="submit" class="btn btn-primary">Save</button>
        </form>
    </div>
</div>
@endsection
