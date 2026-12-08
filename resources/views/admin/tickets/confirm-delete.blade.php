@extends('layouts.app')

@section('content')
  <h2>Admin: Confirm Delete Ticket</h2>
  @include('admin._nav')

  <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}">
    @csrf
    @method('DELETE')
    <div role="alert" style="border-color:#ef4444;color:#fca5a5;background:rgba(239,68,68,.12)">
      Are you sure you want to permanently delete ticket <strong>{{ $ticket->ticket_number }}</strong>
      ({{ optional(optional($ticket->device)->customer)->full_name }})?
      Its line items will also be deleted. This cannot be undone.
    </div>
    <button type="submit" class="btn-danger">Yes, delete this ticket</button>
    <a class="link-btn" href="{{ route('admin.tickets.index') }}">No, cancel</a>
  </form>
@endsection
