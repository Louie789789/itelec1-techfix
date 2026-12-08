@extends('layouts.app')

@section('title', 'Request Repair')

@section('content')
<style>
    .error {
        color: var(--danger);
        font-size: 0.82rem;
        font-weight: 600;
        margin-top: 5px;
    }

    .form-grid-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 14px;
    }

    .visitor-banner {
        background: rgba(56, 189, 248, 0.1);
        border: 1px solid rgba(56, 189, 248, 0.35);
        color: var(--text-primary);
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 18px;
        font-size: 0.9rem;
    }

    .visitor-banner a {
        color: var(--accent-secondary);
        font-weight: 700;
        margin-left: 6px;
    }
</style>

<h2>Request a Repair</h2>
<p>Submit your cellphone, laptop, or tech gear details below for diagnostics and repair scheduling.</p>

@if (session('visitor_name'))
    <div class="visitor-banner">
        Welcome back, <strong>{{ session('visitor_name') }}</strong>.
        @if (session('last_ticket_id'))
            <a href="{{ route('request.status', session('last_ticket_id')) }}">View your last ticket (#{{ session('last_ticket_id') }}) &rarr;</a>
        @endif
    </div>
@endif

<form method="POST" action="{{ route('request.store') }}" novalidate>
    @csrf

    <div class="form-grid-row">
        <div>
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="e.g. Juan Dela Cruz">
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="contact_number">Contact Number</label>
            <input type="tel" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" placeholder="e.g. 09171234567">
            @error('contact_number') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div>
        <label for="email">Email (Optional)</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="e.g. juan@email.com">
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-grid-row">
        <div>
            <label for="device_type">Device Type</label>
            <select id="device_type" name="device_type">
                <option value="">Choose device type...</option>
                @foreach (['Cellphone / Smartphone', 'Tablet / iPad', 'Laptop', 'Desktop', 'All-in-One', 'Tech Gear / Accessory'] as $type)
                    <option value="{{ $type }}" @selected(old('device_type') === $type)>{{ $type }}</option>
                @endforeach
            </select>
            @error('device_type') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="brand_model">Brand &amp; Model</label>
            <input type="text" id="brand_model" name="brand_model" value="{{ old('brand_model') }}" placeholder="e.g. iPhone 14 Pro / Infinix Note 30 5G / ThinkPad T480">
            @error('brand_model') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div class="form-grid-row">
        <div>
            <label for="serial_number">Serial Number / IMEI</label>
            <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number') }}" placeholder="e.g. SN or IMEI">
            @error('serial_number') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div>
            <label for="accessories_included">Accessories Included (Optional)</label>
            <input type="text" id="accessories_included" name="accessories_included" value="{{ old('accessories_included') }}" placeholder="e.g. Charger, phone case, laptop bag">
            @error('accessories_included') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    <div>
        <label for="issue_description">Issue Description / Service Needed</label>
        <textarea id="issue_description" name="issue_description" rows="5" placeholder="Describe the issue (e.g. cracked screen, fast battery drain, charging port loose, slow boot, SSD upgrade)...">{{ old('issue_description') }}</textarea>
        @error('issue_description') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Submit Repair Request</button>
</form>
@endsection
