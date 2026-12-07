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

<form method="POST" action="{{ route('request.store') }}" novalidate>
    @csrf

    <div>
        <label for="name">Your name</label><br>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="contact_number">Contact number</label><br>
        <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number') }}">
        @error('contact_number') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="email">Email (optional)</label><br>
        <input type="email" id="email" name="email" value="{{ old('email') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="device_type">Device type</label><br>
        <select id="device_type" name="device_type">
            <option value="">Choose...</option>
            @foreach (['Laptop', 'Desktop', 'All-in-One'] as $type)
                <option value="{{ $type }}" @selected(old('device_type') === $type)>{{ $type }}</option>
            @endforeach
        </select>
        @error('device_type') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="brand_model">Brand and model</label><br>
        <input type="text" id="brand_model" name="brand_model" value="{{ old('brand_model') }}">
        @error('brand_model') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="serial_number">Serial number</label><br>
        <input type="text" id="serial_number" name="serial_number" value="{{ old('serial_number') }}">
        @error('serial_number') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="accessories_included">Accessories left (optional)</label><br>
        <input type="text" id="accessories_included" name="accessories_included" value="{{ old('accessories_included') }}">
        @error('accessories_included') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div>
        <label for="issue_description">What is the problem?</label><br>
        <textarea id="issue_description" name="issue_description" rows="5" cols="40">{{ old('issue_description') }}</textarea>
        @error('issue_description') <div class="error">{{ $message }}</div> @enderror
    </div>

    <br>
    <button type="submit">Submit request</button>
</form>
@endsection