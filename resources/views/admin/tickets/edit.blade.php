@extends('layouts.app')

@section('content')
  <h2>Admin: Ticket {{ $ticket->ticket_number }}</h2>
  @include('admin._nav')

  @if ($errors->any())
    <div role="alert" style="border-color:#ef4444;color:#fca5a5;background:rgba(239,68,68,.12)">
      Please fix the errors below.
    </div>
  @endif

  <p>
    <strong>Customer:</strong> {{ optional(optional($ticket->device)->customer)->full_name }} &nbsp;|&nbsp;
    <strong>Device:</strong> {{ optional($ticket->device)->brand }} {{ optional($ticket->device)->model }}
    ({{ optional($ticket->device)->serial_number }})
  </p>
  <p><strong>Reported issue:</strong> {{ $ticket->issue_description }}</p>

  <h2 style="font-size:1.15rem">Diagnosis &amp; Status</h2>
  <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" novalidate>
    @csrf
    @method('PUT')

    <div>
      <label for="technician_id">Assigned Technician</label>
      <select id="technician_id" name="technician_id">
        <option value="">-- Unassigned --</option>
        @foreach ($technicians as $tech)
          <option value="{{ $tech->id }}" @selected((string) old('technician_id', $ticket->technician_id) === (string) $tech->id)>{{ $tech->name }}</option>
        @endforeach
      </select>
      @error('technician_id') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div>
      <label for="status">Status</label>
      <select id="status" name="status">
        @foreach ($statuses as $status)
          <option value="{{ $status }}" @selected(old('status', $ticket->status) === $status)>{{ $status }}</option>
        @endforeach
      </select>
      @error('status') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div>
      <label for="diagnosis_notes">Diagnosis Notes</label>
      <textarea id="diagnosis_notes" name="diagnosis_notes">{{ old('diagnosis_notes', $ticket->diagnosis_notes) }}</textarea>
      @error('diagnosis_notes') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div>
      <label for="estimated_cost">Estimated / Total Cost (₱)</label>
      @if ($items->count())
        <input type="text" id="estimated_cost" value="{{ number_format((float) $ticket->estimated_cost, 2) }}" disabled>
        <span class="field-error" style="color:#94a3b8">Calculated automatically from the line items below.</span>
      @else
        <input type="number" step="0.01" id="estimated_cost" name="estimated_cost" value="{{ old('estimated_cost', $ticket->estimated_cost) }}">
        @error('estimated_cost') <span class="field-error">{{ $message }}</span> @enderror
      @endif
    </div>

    <button type="submit">Save Diagnosis</button>
    <a class="link-btn" href="{{ route('admin.tickets.index') }}">Back to tickets</a>
  </form>

  <h2 style="font-size:1.15rem;margin-top:28px">Parts &amp; Service Line Items</h2>
  <table>
    <thead>
      <tr><th>Type</th><th>Description</th><th>Qty</th><th>Unit Price</th><th>Line Total</th><th></th></tr>
    </thead>
    <tbody>
      @forelse ($items as $item)
        <tr>
          <td>{{ $item->item_type }}</td>
          <td>{{ $item->description }}</td>
          <td>{{ $item->quantity }}</td>
          <td>₱{{ number_format((float) $item->unit_price, 2) }}</td>
          <td>₱{{ number_format($item->quantity * $item->unit_price, 2) }}</td>
          <td>
            <form method="POST" action="{{ route('admin.tickets.items.destroy', [$ticket, $item]) }}" class="inline-form">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-danger">Remove</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="6">No line items yet.</td></tr>
      @endforelse
      <tr>
        <th colspan="4">Total</th>
        <th colspan="2">₱{{ number_format((float) $ticket->estimated_cost, 2) }}</th>
      </tr>
    </tbody>
  </table>

  <form method="POST" action="{{ route('admin.tickets.items.store', $ticket) }}" novalidate>
    @csrf
    <div>
      <label for="item_type">Type</label>
      <select id="item_type" name="item_type">
        <option value="Service" @selected(old('item_type') === 'Service')>Service</option>
        <option value="Part" @selected(old('item_type') === 'Part')>Part</option>
      </select>
      @error('item_type') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div>
      <label for="description">Description</label>
      <input type="text" id="description" name="description" value="{{ old('description') }}" placeholder="e.g. OS Reformat or 512GB NVMe SSD">
      @error('description') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div>
      <label for="quantity">Quantity</label>
      <input type="number" id="quantity" name="quantity" value="{{ old('quantity', 1) }}">
      @error('quantity') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <div>
      <label for="unit_price">Unit Price (₱)</label>
      <input type="number" step="0.01" id="unit_price" name="unit_price" value="{{ old('unit_price') }}">
      @error('unit_price') <span class="field-error">{{ $message }}</span> @enderror
    </div>
    <button type="submit">Add Line Item</button>
  </form>
@endsection
