@extends('backend.layouts.app')

@section('main')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Product details</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
                <div>
                    <p class="text-body-secondary mb-1">Catalog / Product #{{ $product->id }}</p>
                    <h2 class="h3 mb-0">{{ $product->name }}</h2>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                        Back to products
                    </a>
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>
                        Add product
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-xl-7">
                    <section class="card border-0 shadow-sm h-100" aria-label="Product image">
                        <div class="card-body d-flex align-items-center justify-content-center rounded bg-body-secondary p-3 p-md-4" style="min-height: 360px;">
                            @if ($product->feature_photo)
                                <img
                                    src="{{ asset($product->feature_photo) }}"
                                    alt="{{ $product->name }}"
                                    class="img-fluid rounded"
                                    style="max-height: 520px; width: 100%; object-fit: contain;"
                                >
                            @else
                                <div class="text-center text-body-secondary py-5">
                                    <i class="bi bi-image display-3 d-block mb-3" aria-hidden="true"></i>
                                    <p class="mb-0">No product image available</p>
                                </div>
                            @endif
                        </div>
                    </section>
                </div>

                <div class="col-xl-5">
                    <section class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 p-lg-5">
                            <div class="d-flex align-items-start justify-content-between gap-3">
                                <div>
                                    <p class="small text-uppercase text-body-secondary fw-semibold mb-2">Product</p>
                                    <h2 class="h3 fw-bold mb-0">{{ $product->name }}</h2>
                                </div>
                                @if ($product->quantity > 0)
                                    <span class="badge rounded-pill text-bg-success px-3 py-2">In stock</span>
                                @else
                                    <span class="badge rounded-pill text-bg-secondary px-3 py-2">Out of stock</span>
                                @endif
                            </div>

                            <div class="my-4 py-3 border-top border-bottom">
                                <p class="small text-body-secondary mb-1">Price</p>
                                <p class="display-6 fw-bold text-primary mb-0">${{ number_format((float) $product->price, 2) }}</p>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="rounded border bg-body-tertiary p-3 h-100">
                                        <p class="small text-body-secondary mb-1">Quantity</p>
                                        <p class="h4 fw-semibold mb-0">{{ number_format($product->quantity) }}</p>
                                        <p class="small text-body-secondary mb-0">units available</p>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="rounded border bg-body-tertiary p-3 h-100">
                                        <p class="small text-body-secondary mb-1">Product ID</p>
                                        <p class="h4 fw-semibold mb-0">#{{ $product->id }}</p>
                                        <p class="small text-body-secondary mb-0">Catalog item</p>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <h3 class="h6 fw-semibold mb-2">Description</h3>
                                <p class="text-body-secondary lh-lg mb-0">
                                    {{ filled($product->description) ? $product->description : 'No description has been added for this product yet.' }}
                                </p>
                            </div>
                        </div>

                        @if ($product->created_at)
                            <div class="card-footer bg-transparent border-top px-4 py-3">
                                <span class="small text-body-secondary">
                                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                                    Added {{ $product->created_at->format('M j, Y') }}
                                </span>
                            </div>
                        @endif
                    </section>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
