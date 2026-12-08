@extends('layouts.app')

@section('content')
  <h2>Admin: Repair Tickets</h2>
  @include('admin._nav')

  @if ($errors->any())
    <div role="alert" style="border-color:#ef4444;color:#fca5a5;background:rgba(239,68,68,.12)">
      {{ $errors->first() }}
    </div>
  @endif

  <form method="GET" action="{{ route('admin.tickets.index') }}" class="filter-form">
    <input type="text" name="search" value="{{ request('search') }}"
           placeholder="Search customer name, ticket number, or serial number">
    <select name="status">
      <option value="">All Statuses</option>
      @foreach ($statuses as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
      @endforeach
    </select>
    <button type="submit">Filter</button>
    <a href="{{ route('admin.tickets.index') }}">Reset</a>
  </form>

  <table>
    <thead>
      <tr>
        <th>Ticket</th><th>Customer</th><th>Device</th><th>Technician</th>
        <th>Received</th><th>Status</th><th>Total</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($tickets as $ticket)
        <tr>
          <td>{{ $ticket->ticket_number }}</td>
          <td>{{ optional(optional($ticket->device)->customer)->full_name }}</td>
          <td>{{ optional($ticket->device)->brand }} {{ optional($ticket->device)->model }}</td>
          <td>{{ optional($ticket->technician)->name ?? 'Unassigned' }}</td>
          <td>{{ $ticket->received_date }}</td>
          <td>
            <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="inline-form">
              @csrf
              @method('PATCH')
              <select name="status">
                @foreach ($statuses as $status)
                  <option value="{{ $status }}" @selected($ticket->status === $status)>{{ $status }}</option>
                @endforeach
              </select>
              <button type="submit">Update</button>
            </form>
          </td>
          <td>₱{{ number_format((float) $ticket->estimated_cost, 2) }}</td>
          <td>
            <div style="display:flex;gap:12px;align-items:center">
              <a class="link-btn" href="{{ route('admin.tickets.edit', $ticket) }}">Edit</a>
              <form method="GET" action="{{ route('admin.tickets.confirm-delete', $ticket) }}" class="inline-form">
                <button type="submit" class="btn-danger">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="8">No tickets match your search.</td></tr>
      @endforelse
    </tbody>
  </table>
@endsection
