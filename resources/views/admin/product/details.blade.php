@extends('admin.layout.master')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg rounded-4 overflow-hidden">
        <div class="row g-0">

            <!-- Left: Product Image -->
            <div class="col-md-6 d-flex align-items-center justify-content-center bg-light p-4">
                <img src="{{ asset('productImage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="img-fluid rounded shadow-sm">
            </div>

            <!-- Right: Product Details -->
            <div class="col-md-6 p-5">
                <!-- Product Name -->
                <h2 class="card-title fw-bold">
                    <i class="bi bi-check-circle-fill text-warning me-2"></i>
                    {{ $product->name }}
                </h2>

                <!-- Price -->
                <h4 class="text-success fw-bold mb-3">
                    <i class="bi bi-currency-dollar me-1"></i>
                    ${{ number_format($product->price, 2) }}
                </h4>

                <!-- Description -->
                <p class="text-muted mb-4">{{ $product->description }}</p>

                <!-- Category & Stock -->
                <div class="mb-4">
                    <span class="badge bg-primary me-2 text-white">
                        <i class="bi bi-tags-fill me-1"></i>
                        Category ID: {{ $product->category_id }}
                    </span>
                    <span class="badge bg-success text-white">
                        <i class="bi bi-box-seam me-1"></i>
                        Stock: {{ $product->stock }}
                    </span>
                </div>

                <!-- Created & Updated -->
                <div class="text-muted mb-4 small">
                    <p class="mb-1">
                        <i class="bi bi-calendar-plus me-1"></i>
                        Created at: {{ $product->created_at->format('d M Y') }}
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-calendar-check me-1"></i>
                        Last updated: {{ $product->updated_at->format('d M Y') }}
                    </p>
                </div>

                <!-- Action Button -->
                @if($product->stock > 0)
                    <button class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-cart-plus me-2"></i> Add to Cart
                    </button>
                @else
                    <button class="btn btn-secondary btn-lg w-100" disabled>
                        <i class="bi bi-x-circle me-2"></i> Out of Stock
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
