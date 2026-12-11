
<x-layout title="Product Management">

    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">Product Management</h2>

                <p class="text-muted mb-0">
                    Manage your products, categories and pricing.
                </p>
            </div>

            <a href="{{ route('products.create') }}"
               class="btn btn-primary">

                <i class="bi bi-plus-lg me-2"></i>
                Add Product

            </a>

        </div>


        {{-- Success Toast Alert --}}
        <x-alert
            type="success"
            :message="session('success')"
        />

        {{-- Error Toast Alert --}}
        <x-alert
            type="danger"
            :message="session('error')"
        />


        {{-- Statistics --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body d-flex align-items-center">

                        <div class="bg-primary-subtle text-primary rounded p-3 me-3">
                            <i class="bi bi-box-seam fs-3"></i>
                        </div>

                        <div>
                            <p class="text-muted mb-1">Total Products</p>

                            <h3 class="fw-bold mb-0">
                                {{ $products->total() }}
                            </h3>
                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Search, Filter & Sort --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <form action="{{ route('products.index') }}" method="GET">

                    <div class="row g-3 align-items-end">

                        {{-- Search Product --}}
                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                Search Product
                            </label>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search by product name..."
                                value="{{ request('search') }}"
                            >

                        </div>


                        {{-- Category Filter --}}
                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Category
                            </label>

                            <select name="category_id" class="form-select">

                                <option value="">
                                    All Categories
                                </option>

                                @foreach($categories as $category)

                                    <option
                                        value="{{ $category->id }}"
                                        {{ request('category_id') == $category->id ? 'selected' : '' }}
                                    >
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        {{-- Price Sorting --}}
                        <div class="col-md-3">

                            <label class="form-label fw-semibold">
                                Sort By Price
                            </label>

                            <select name="sort" class="form-select">

                                <option value="">
                                    Default
                                </option>

                                <option
                                    value="asc"
                                    {{ request('sort') == 'asc' ? 'selected' : '' }}
                                >
                                    Price: Low to High
                                </option>

                                <option
                                    value="desc"
                                    {{ request('sort') == 'desc' ? 'selected' : '' }}
                                >
                                    Price: High to Low
                                </option>

                            </select>

                        </div>


                        {{-- Search & Reset Buttons --}}
                        <div class="col-md-2">

                            <div class="d-flex gap-2">

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search"></i>
                                    Search
                                </button>

                                <a href="{{ route('products.index') }}"
                                   class="btn btn-secondary">
                                    Reset
                                </a>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Product Table --}}
        <div class="card border-0 shadow-sm">

            {{-- Table Header --}}
            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">
                    <i class="bi bi-grid me-2"></i>
                    All Products
                </h5>

            </div>


            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        {{-- Table Head --}}
                        <thead class="table-light">

                            <tr>
                                <th class="ps-4">Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th class="text-center">Actions</th>
                            </tr>

                        </thead>


                        {{-- Table Body --}}
                        <tbody>

                            @forelse($products as $product)

                                <tr>

                                    {{-- Product Image and Name --}}
                                    <td class="ps-4">

                                        <div class="d-flex align-items-center gap-3">

                                            @if($product->image)

                                                <img
                                                    src="{{ asset('storage/' . $product->image) }}"
                                                    width="50"
                                                    height="50"
                                                    class="rounded border object-fit-cover"
                                                    alt="{{ $product->name }}"
                                                >

                                            @else

                                                <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                                     style="width:50px;height:50px;">

                                                    <i class="bi bi-image text-secondary fs-4"></i>

                                                </div>

                                            @endif

                                            <div>

                                                <div class="fw-semibold">
                                                    {{ $product->name }}
                                                </div>

                                                <small class="text-muted">
                                                    ID: #{{ $product->id }}
                                                </small>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Category --}}
                                    <td>

                                        <span class="badge bg-light text-dark border">
                                            {{ $product->category->name ?? 'Uncategorized' }}
                                        </span>

                                    </td>


                                    {{-- Price --}}
                                    <td class="fw-semibold">
                                        ₹{{ number_format((float) $product->price, 2) }}
                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if($product->is_active)

                                            <span class="badge bg-success-subtle text-success">
                                                Active
                                            </span>

                                        @else

                                            <span class="badge bg-danger-subtle text-danger">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>


                                    {{-- Actions --}}
                                    <td>

                                        <div class="d-flex justify-content-center gap-2">

                                            {{-- View button: show only when authorized --}}
                                            @can('view', $product)
                                                <a href="{{ route('products.show', $product) }}"
                                                   class="btn btn-sm btn-outline-info"
                                                   title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            @endcan

                                            {{-- Edit button: show only to product owner (or authorized admin) --}}
                                            @can('update', $product)
                                                <a href="{{ route('products.edit', $product) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="Edit">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endcan

                                            {{-- Delete button: show only when authorized --}}
                                            @can('delete', $product)
                                                <button type="button"
                                                        class="btn btn-sm btn-danger"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#deleteModal{{ $product->id }}"
                                                        title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @endcan

                                        </div>

                                        {{-- Render delete modal only when deletion is authorized --}}
                                        @can('delete', $product)
                                            @include('products.partials.delete-modal', [
                                                'product' => $product
                                            ])
                                        @endcan

                                    </td>

                                </tr>

                            @empty

                                {{-- Empty State --}}
                                <tr>

                                    <td colspan="5" class="text-center py-5">

                                        <i class="bi bi-box-seam display-4 text-secondary"></i>

                                        <h5 class="mt-3">
                                            No Products Found
                                        </h5>

                                        <p class="text-muted">
                                            No products match your search or filter.
                                        </p>

                                        <a href="{{ route('products.index') }}"
                                           class="btn btn-outline-secondary">
                                            Reset Filters
                                        </a>

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- Pagination --}}
            <div class="card-footer bg-white py-3">

                {{ $products->links() }}

            </div>

        </div>

    </div>

</x-layout>
