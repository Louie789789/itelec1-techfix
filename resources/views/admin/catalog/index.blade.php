@extends('layouts.app')

@section('content')
  <h2>Admin: Catalog</h2>
  @include('admin._nav')

  <p><a class="btn-primary" href="{{ route('admin.catalog.create') }}">+ Add Catalog Item</a></p>

  <table>
    <thead>
      <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Actions</th></tr>
    </thead>
    <tbody>
      @forelse ($products as $product)
        <tr>
          <td>{{ $product->id }}</td>
          <td>{{ $product->name }}</td>
          <td>{{ $product->category }}</td>
          <td>₱{{ number_format($product->price, 2) }}</td>
          <td>
            <div style="display:flex;gap:12px;align-items:center">
              <a class="link-btn" href="{{ route('admin.catalog.edit', $product) }}">Edit</a>
              {{-- Delete is a form button (never a link); it opens the confirmation page --}}
              <form method="GET" action="{{ route('admin.catalog.confirm-delete', $product) }}" class="inline-form">
                <button type="submit" class="btn-danger">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5">No catalog items yet.</td></tr>
      @endforelse
    </tbody>
  </table>
@endsection
