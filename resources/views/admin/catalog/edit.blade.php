@extends('layouts.app')

@section('content')
  <h2>Admin: Edit Catalog Item</h2>
  @include('admin._nav')

  <form method="POST" action="{{ route('admin.catalog.update', $product) }}" novalidate>
    @csrf
    @method('PUT')
    @include('admin.catalog._form')
    <button type="submit">Update Item</button>
    <a class="link-btn" href="{{ route('admin.catalog.index') }}">Cancel</a>
  </form>
@endsection
