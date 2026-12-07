@extends('layouts.app')

@section('title', 'Repair Status')

@section('content')
<h1>Repair Status</h1>

@if (session('success'))
    <div class="alert success">{{ session('success') }}</div>
@endif

<h2>Ticket #{{ $ticket->getKey() }}</h2>
<p><strong>Status:</strong> {{ $ticket->repair_status }}</p>
<p><strong>Date received:</strong> {{ $ticket->date_received }}</p>
<p><strong>Problem:</strong> {{ $ticket->issue_description }}</p>

<h3>Customer</h3>
<p>{{ $ticket->device->customer->name }} ({{ $ticket->device->customer->contact_number }})</p>

<h3>Device</h3>
<p>{{ $ticket->device->device_type }}: {{ $ticket->device->brand_model }}</p>
<p>Serial number: {{ $ticket->device->serial_number }}</p>

<a href="{{ route('request.create') }}">Submit another request</a>
@endsection