@extends('layouts.app')

@section('content')
  <h2>Admin: Confirm Delete</h2>
  @include('admin._nav')

  <form method="POST" action="{{ route('admin.catalog.destroy', $product) }}">
    @csrf
    @method('DELETE')
    <div role="alert" style="border-color:#ef4444;color:#fca5a5;background:rgba(239,68,68,.12)">
      Are you sure you want to permanently delete <strong>{{ $product->name }}</strong>?
      This cannot be undone.
    </div>
    <button type="submit" class="btn-danger">Yes, delete it</button>
    <a class="link-btn" href="{{ route('admin.catalog.index') }}">No, cancel</a>
  </form>
@endsection
