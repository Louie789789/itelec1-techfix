@extends('layouts.app')

@section('content')
  <h2>Admin: Add Catalog Item</h2>
  @include('admin._nav')

  <form method="POST" action="{{ route('admin.catalog.store') }}" novalidate>
    @csrf
    @include('admin.catalog._form')
    <button type="submit">Save Item</button>
    <a class="link-btn" href="{{ route('admin.catalog.index') }}">Cancel</a>
  </form>
@endsection
