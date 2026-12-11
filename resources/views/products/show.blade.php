
<x-layout title="Product Details">

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2>Product Details</h2>
                <p class="text-muted mb-0">
                    View complete product information.
                </p>
            </div>

            <a href="{{ route('products.index') }}"
               class="btn btn-secondary">
                Back to Products
            </a>

        </div>

        <div class="card shadow-sm border-0">

            <div class="card-body">

                <div class="row g-4">

                    {{-- Product Image --}}
                    <div class="col-md-4">

                        @if($product->image)

                            <img
                                src="{{ asset('storage/' . $product->image) }}"
                                class="img-fluid rounded border"
                                alt="{{ $product->name }}"
                            >

                        @else

                            <div class="bg-light rounded border p-5 text-center">
                                <i class="bi bi-image display-3 text-muted"></i>
                                <p class="text-muted mt-2 mb-0">
                                    No Image Available
                                </p>
                            </div>

                        @endif

                    </div>

                    {{-- Product Information --}}
                    <div class="col-md-8">

                        <h3 class="fw-bold">
                            {{ $product->name }}
                        </h3>

                        <p class="text-muted">
                            Product ID: #{{ $product->id }}
                        </p>

                        <hr>

                        <h4 class="text-primary fw-bold">
                            ₹{{ number_format((float) $product->price, 2) }}
                        </h4>

                        <div class="mt-4">

                            <h6 class="fw-bold">Description</h6>

                            <p class="text-muted">
                                {{ $product->description }}
                            </p>

                        </div>

                        <div class="mt-3">

                            <h6 class="fw-bold">Category</h6>

                            <span class="badge bg-primary">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </span>

                        </div>

                        <div class="mt-3">

                            <h6 class="fw-bold">Status</h6>

                            @if($product->is_active)

                                <span class="badge bg-success">
                                    Active
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Inactive
                                </span>

                            @endif

                        </div>

                        <hr>

                        <div class="d-flex gap-2">

                            <a href="{{ route('products.edit', $product) }}"
                               class="btn btn-primary">
                                Edit Product
                            </a>

                            <a href="{{ route('products.index') }}"
                               class="btn btn-outline-secondary">
                                Back
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-layout>
