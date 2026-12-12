
@extends('dashboard.layout')

@section('title', 'Tags - BlogWebsite')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Tag Management</h2>
            <p class="text-muted mb-0">Manage your blog tags and product tags.</p>
        </div>

        <a href="{{ route('tags.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Add Tag
        </a>

    </div>

    {{-- Total Tags Card --}}
    <div class="row mb-4">

        <div class="col-md-4">

            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">

                    <div class="rounded p-3 bg-primary text-white">
                        <i class="bi bi-tags fs-3"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total Tags</p>
                        <h3 class="fw-bold mb-0">{{ $totalTags }}</h3>
                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- Search Card --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form action="{{ route('tags.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    <div class="col-md-5">

                        <label class="form-label fw-medium">Search Tag</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by tag name..."
                            value="{{ request('search') }}"
                        >

                    </div>

                    <div class="col-md-3">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('tags.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- All Tags Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-grid me-2"></i>
                All Tags
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>#</th>
                            <th>Tag Name</th>
                            <th>Products</th>
                            <th>Posts</th>
                            <th>Created At</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($tags as $tag)

                            <tr>

                                {{-- Serial Number --}}
                                <td>
                                    {{ $tags->firstItem() + $loop->index }}
                                </td>

                                {{-- Tag Name --}}
                                <td>
                                    <span class="badge text-bg-primary px-3 py-2">
                                        {{ $tag->name }}
                                    </span>
                                </td>

                                {{-- Products Count --}}
                                <td>
                                    <span class="badge text-bg-info px-3 py-2">
                                        {{ $tag->products_count }}
                                    </span>
                                </td>

                                {{-- Posts Count --}}
                                <td>
                                    <span class="badge text-bg-success px-3 py-2">
                                        {{ $tag->posts_count }}
                                    </span>
                                </td>

                                {{-- Created Date --}}
                                <td>
                                    {{ $tag->created_at->format('d M Y') }}
                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('tags.edit', $tag->id) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit Tag"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $tag->id }}"
                                            title="Delete Tag"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center py-5">

                                    <i class="bi bi-tags display-5 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        No tags found.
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

                    Showing {{ $tags->firstItem() ?? 0 }}
                    to {{ $tags->lastItem() ?? 0 }}
                    of {{ $tags->total() }} tags

                </small>

                {{-- Backend Pagination --}}
                <div>
                    {{ $tags->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>

    {{-- Delete Confirmation Modals --}}
    @foreach($tags as $tag)

        <div
            class="modal fade"
            id="deleteModal{{ $tag->id }}"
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
                            <strong>{{ $tag->name }}</strong>?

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
                            action="{{ route('tags.destroy', $tag->id) }}"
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
