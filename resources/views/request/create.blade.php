@extends('layouts.app')

@section('title', 'Request Repair')

@section('content')
<h1>Request a Repair</h1>

@if (session('visitor_name'))
    <p>Welcome back, {{ session('visitor_name') }}.
        @if (session('last_ticket_id'))
            <a href="{{ route('request.status', session('last_ticket_id')) }}">View your last ticket (#{{ session('last_ticket_id') }})</a>
        @endif
    </p>
@endif

<form method="POST" action="{{ route('request.store') }}" class="request-form" novalidate>
    <label for="name">Your name</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}">
    @error('name') <span class="error">{{ $message }}</span> @enderror

    <label for="contact_number">Contact number</label>
    <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}">
    @error('contact_number') <span class="error">{{ $message }}</span> @enderror

    <label for="email">Email (optional)</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}">
    @error('email') <span class="error">{{ $message }}</span> @enderror

    <label for="device_type">Device type</label>
    <select id="device_type" name="device_type">
        <option value="">Choose...</option>
        @foreach (['Laptop', 'Desktop', 'All-in-One'] as $type)
            <option value="{{ $type }}" @selected(old('device_type') === $type)>{{ $type }}</option>
        @endforeach
    </select>
    @error('device_type') <span class="error">{{ $message }}</span> @enderror

    <label for="brand_model">Brand and model</label>
    <input type="text" id="brand_model" name="brand_model" value="{{ old('brand_model') }}">
    @error('brand_model') <span class="error">{{ $message }}</span> @enderror

    <label for="serial_number">Serial number</label>
    <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number') }}">
    @error('serial_number') <span class="error">{{ $message }}</span> @enderror

    <label for="accessories_included">Accessories left (optional)</label>
    <input type="text" id="accessories_included" name="accessories_included" value="{{ old('accessories_included') }}">
    @error('accessories_included') <span class="error">{{ $message }}</span> @enderror

    <label for="issue_description">What is the problem?</label>
    <textarea id="issue_description" name="issue_description" rows="5">{{ old('issue_description') }}</textarea>
    @error('issue_description') <span class="error">{{ $message }}</span> @enderror

    <button type="submit">Submit request</button>
</form>
@endsection