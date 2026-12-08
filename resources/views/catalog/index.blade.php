@extends('layouts.app')

@section('title', 'Service & Gear Catalog')

@section('content')
<style>
    .catalog-header {
        margin-bottom: 20px;
    }

    .category-badge {
        display: inline-block;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--accent-secondary);
        background: rgba(56, 189, 248, 0.12);
        border: 1px solid rgba(56, 189, 248, 0.35);
        padding: 3px 10px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .product-card {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-desc {
        font-size: 0.88rem;
        color: var(--text-secondary);
        margin-bottom: 18px;
        line-height: 1.5;
    }

    .product-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 14px;
        border-top: 1px solid var(--border-subtle);
        margin-top: auto;
    }

    .product-price {
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--accent-primary);
    }

    .book-link {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--text-primary);
        background: var(--bg-elevated);
        border: 1px solid var(--border-subtle);
        padding: 6px 12px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.18s ease;
    }

    .book-link:hover {
        border-color: var(--accent-primary);
        background: rgba(16, 185, 129, 0.14);
        color: var(--accent-primary-hover);
    }
</style>

<div class="catalog-header">
    <h2>Service &amp; Tech Gear Catalog</h2>
    <p>Transparent repair rates, diagnostics, hardware upgrades, and everyday accessories.</p>
</div>

<form method="GET" action="{{ route('catalog.index') }}" class="filter-form">
    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Search repairs, upgrades, or gear..."
    >

    <select name="category">
        <option value="">All Categories</option>
        @foreach ($categories as $category)
            <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                {{ $category }}
            </option>
        @endforeach
    </select>

    <button type="submit">Filter</button>

    @if (request()->filled('search') || request()->filled('category'))
        <a href="{{ route('catalog.index') }}">Reset</a>
    @endif
</form>

@if ($products->isEmpty())
    <div class="card">
        <h3>No services or items matched your filter.</h3>
        <p style="margin-bottom: 0;">Try clearing your search keywords or resetting the category filter.</p>
    </div>
@else
    <div class="catalog-grid">
        @foreach ($products as $product)
            <div class="card product-card">
                <div>
                    <span class="category-badge">{{ $product->category }}</span>
                    <h3>{{ $product->name }}</h3>
                    <p class="product-desc">{{ $product->description }}</p>
                </div>

                <div class="product-footer">
                    <span class="product-price">&#8369;{{ number_format($product->price, 2) }}</span>
                    <a href="{{ route('request.create') }}" class="book-link">Request &rarr;</a>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
