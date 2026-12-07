@extends('layouts.app')

@section('title', 'Catalog - TechFix')

@section('content')
    <h2>Catalog</h2>

    <form method="GET" action="{{ route('catalog.index') }}" class="filter-form">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search items..."
        >

        <select name="category">
            <option value="">All Categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filter</button>
        <a href="{{ route('catalog.index') }}">Reset</a>
    </form>

    <div class="catalog-grid">
        @forelse ($products as $product)
            <article class="card">
                <h3>{{ $product->name }}</h3>
                <p><strong>Category:</strong> {{ $product->category }}</p>
                <p>{{ $product->description }}</p>
                <p><strong>Price:</strong> ₱{{ number_format($product->price, 2) }}</p>
            </article>
        @empty
            <p>No matching catalog items found.</p>
        @endforelse
    </div>
@endsection