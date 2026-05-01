@extends('layouts.app')

@section('content')

{{-- Header --}}
<div class="page-hd">
    <div>
        <h1>Product Catalog</h1>
        <p>Manage your product inventory and images</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Add Product
    </a>
</div>

{{-- Stats --}}
@php
    use App\Models\Product;
    $total    = Product::count();
    $active   = Product::where('status','active')->count();
    $outStock = Product::where('stock', 0)->count();
    $avgPrice = Product::avg('price');
@endphp

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Products</div>
        <div class="stat-value" style="color:var(--text)">{{ $total }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Active</div>
        <div class="stat-value" style="color:var(--green)">{{ $active }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Out of Stock</div>
        <div class="stat-value" style="color:var(--red)">{{ $outStock }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Avg. Price</div>
        <div class="stat-value" style="color:var(--accent)">${{ number_format($avgPrice, 0) }}</div>
    </div>
</div>

{{-- Alert --}}
@if(session('success'))
<div class="alert-success">
    <span>✓ {{ session('success') }}</span>
    <button class="close-btn" onclick="this.parentElement.remove()">&times;</button>
</div>
@endif

{{-- Filters --}}
<form method="GET" action="{{ route('products.index') }}" class="filter-bar">
    <input type="text" name="search" class="filter-input"
           placeholder="Search products..."
           value="{{ request('search') }}">

    <select name="category" class="filter-select">
        <option value="">All Categories</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                    {{ request('category') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <select name="status" class="filter-select">
        <option value="">All Status</option>
        <option value="active"   {{ request('status')=='active'   ? 'selected':'' }}>Active</option>
        <option value="inactive" {{ request('status')=='inactive' ? 'selected':'' }}>Inactive</option>
    </select>

    <button type="submit" class="btn btn-ghost">Filter</button>
    @if(request()->hasAny(['search','category','status']))
        <a href="{{ route('products.index') }}" class="btn btn-ghost">Clear</a>
    @endif
</form>

{{-- Product Grid --}}
@if($products->isEmpty())
<div class="empty-state">
    <div class="empty-icon">📦</div>
    <h3>No products found</h3>
    <p>Try adjusting your search or filters</p>
</div>
@else
<div class="product-grid">
    @foreach($products as $product)
    <div class="product-card">
        {{-- Image --}}
        <div class="product-img-wrap">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     class="product-img"
                     alt="{{ $product->name }}">
            @else
                <div class="product-no-img">
                    📷
                    <span>No Image</span>
                </div>
            @endif

            {{-- Status ribbon --}}
            <span class="status-ribbon ribbon-{{ $product->status }}">
                {{ ucfirst($product->status) }}
            </span>

            {{-- Stock ribbon --}}
            @if($product->stockStatus() === 'out')
                <span class="stock-ribbon stock-out">Out of Stock</span>
            @elseif($product->stockStatus() === 'low')
                <span class="stock-ribbon stock-low">Low Stock</span>
            @endif
        </div>

        {{-- Body --}}
        <div class="product-body">
            <div class="product-category">{{ $product->category->name }}</div>
            <div class="product-name">{{ $product->name }}</div>
            @if($product->description)
                <div class="product-desc">{{ $product->description }}</div>
            @endif

            <div class="product-footer">
                <div class="product-price">${{ number_format($product->price, 2) }}</div>
                <div class="product-stock">{{ $product->stock }} in stock</div>
            </div>

            <div class="product-actions">
                <a href="{{ route('products.edit', $product->id) }}"
                   class="btn btn-outline btn-sm" style="flex:1; justify-content:center;">
                    Edit
                </a>
                <form action="{{ route('products.destroy', $product->id) }}"
                      method="POST"
                      onsubmit="return confirm('Remove \'{{ addslashes($product->name) }}\'?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm">Remove</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Pagination --}}
@if($products->hasPages())
<div class="pagination-wrap">
    <span class="pagination-info">
        Showing {{ $products->firstItem() }}–{{ $products->lastItem() }}
        of {{ $products->total() }} products
    </span>
    <div class="pagination-links">
        <a href="{{ $products->previousPageUrl() }}"
           class="page-btn {{ $products->onFirstPage() ? 'disabled' : '' }}">&#8249;</a>
        @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
            <a href="{{ $url }}"
               class="page-btn {{ $products->currentPage() == $page ? 'active' : '' }}">
                {{ $page }}
            </a>
        @endforeach
        <a href="{{ $products->nextPageUrl() }}"
           class="page-btn {{ !$products->hasMorePages() ? 'disabled' : '' }}">&#8250;</a>
    </div>
</div>
@endif
@endif

@endsection