
@extends('dashboard.layout')

@section('title', 'Categories - BlogWebsite')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Category Management</h2>
            <p class="text-muted mb-0">Manage your product and blog categories.</p>
        </div>

        <a href="{{ route('categories.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Add Category
        </a>

    </div>

    {{-- Total Categories Card --}}
    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">

                    <div class="rounded p-3 bg-primary text-white">
                        <i class="bi bi-folder2-open fs-3"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total Categories</p>
                        <h3 class="fw-bold mb-0">{{ $totalCategories }}</h3>
                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- Search Card --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form action="{{ route('categories.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-5">

                        <label class="form-label fw-medium">Search Category</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by category name..."
                            value="{{ request('search') }}"
                        >

                    </div>

                    <div class="col-md-3">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('categories.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- All Categories Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-grid me-2"></i>
                All Categories
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Products</th>
                            <th>Posts</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                            <tr>

                                {{-- Serial Number --}}
                                <td>
                                    {{ $categories->firstItem() + $loop->index }}
                                </td>

                                {{-- Category Name --}}
                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>

                                {{-- Description --}}
                                <td>
                                    {{ $category->description ?? 'N/A' }}
                                </td>

                                {{-- Products Count --}}
                                <td>
                                    <span class="badge text-bg-info px-3 py-2">
                                        {{ $category->products_count }}
                                    </span>
                                </td>

                                {{-- Posts Count --}}
                                <td>
                                    <span class="badge text-bg-success px-3 py-2">
                                        {{ $category->posts_count }}
                                    </span>
                                </td>

                                {{-- Created Date --}}
                                <td>
                                    {{ $category->created_at->format('d M Y') }}
                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('categories.edit', $category->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit Category"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $category->id }}"
                                            title="Delete Category"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-folder-x display-5 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        No categories found.
                                    </p>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination Information --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <small class="text-muted">

                    Showing {{ $categories->firstItem() ?? 0 }}
                    to {{ $categories->lastItem() ?? 0 }}
                    of {{ $categories->total() }} categories

                </small>

                {{-- Backend Pagination --}}
                <div>
                    {{ $categories->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>

    {{-- Delete Confirmation Modals --}}
    @foreach($categories as $category)

        <div
            class="modal fade"
            id="deleteModal{{ $category->id }}"
            tabindex="-1"
            aria-hidden="true"
        >

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content">

                    <div class="modal-header">

                        <h5 class="modal-title">Confirm Delete</h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>

                    </div>

                    <div class="modal-body text-center">

                        <i class="bi bi-exclamation-triangle text-danger display-4"></i>

                        <h5 class="mt-3">Are you sure?</h5>

                        <p class="text-muted mb-0">

                            Do you really want to delete
                            <strong>{{ $category->name }}</strong>?

                            This action cannot be undone.

                        </p>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Cancel
                        </button>

                        <form
                            action="{{ route('categories.destroy', $category->id) }}"
                            method="POST"
                        >

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>
                                Yes, Delete
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

</div>

@endsection
