@extends('layouts.app')

@section('title', 'Track Repair Status')

@section('content')
<h2>Track Repair Status</h2>
<p>Enter your repair ticket number below to check real-time diagnostics and repair progress.</p>

<form method="GET" action="{{ route('request.track') }}">
    <div>
        <label for="ticket_id">Repair Ticket ID</label>
        <input type="number" id="ticket_id" name="ticket_id" min="1" placeholder="e.g. 1" required>
    </div>
    <button type="submit">Check Status</button>
</form>
@endsection
