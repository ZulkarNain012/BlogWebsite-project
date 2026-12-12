
@extends('dashboard.layout')

@section('title', 'Posts - BlogWebsite')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1">Post Management</h2>
            <p class="text-muted mb-0">Manage your blog posts, categories and publishing.</p>
        </div>

        <a href="{{ route('posts.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Add Post
        </a>

    </div>

    {{-- Total Posts Card --}}
    <div class="row mb-4">

        <div class="col-md-4 col-lg-4">

            <div class="card border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">

                   <div class="rounded p-3 bg-primary text-white">
                        <i class="bi bi-file-earmark-text fs-3"></i>
                    </div>

                    <div>
                        <p class="text-muted mb-1">Total Posts</p>
                        <h3 class="fw-bold mb-0">{{ $totalPosts }}</h3>
                    </div>

                </div>
            </div>

        </div>

    </div>

    {{-- Search & Filter Card --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form action="{{ route('posts.index') }}" method="GET">

                <div class="row g-3 align-items-end">

                    {{-- Search --}}
                    <div class="col-lg-3 col-md-6">

                        <label class="form-label fw-medium">Search Post</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by post title..."
                            value="{{ request('search') }}"
                        >

                    </div>

                    {{-- Category --}}
                    <div class="col-lg-2 col-md-6">

                        <label class="form-label fw-medium">Category</label>

                        <select name="category_id" class="form-select">

                            <option value="">All Categories</option>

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

                    {{-- Status --}}
                    <div class="col-lg-2 col-md-6">

                        <label class="form-label fw-medium">Status</label>

                        <select name="status" class="form-select">

                            <option value="">All Status</option>

                            <option value="draft"
                                {{ request('status') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ request('status') == 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                        </select>

                    </div>

                    {{-- Author --}}
                    <div class="col-lg-2 col-md-6">

                        <label class="form-label fw-medium">Author</label>

                        <select name="user_id" class="form-select">

                            <option value="">All Authors</option>

                            @foreach($authors as $author)

                                <option
                                    value="{{ $author->id }}"
                                    {{ request('user_id') == $author->id ? 'selected' : '' }}
                                >
                                    {{ $author->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    {{-- Buttons --}}
                    <div class="col-lg-3 col-md-12">

                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-search me-1"></i> Search
                            </button>

                            <a href="{{ route('posts.index') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>

                        </div>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- All Posts Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">

            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-grid me-2"></i>
                All Posts
            </h5>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>#</th>
                            <th>Post</th>
                            <th>Category</th>
                            <th>Author</th>
                            <th>Status</th>
                            <th>Published Date</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($posts as $post)

                            <tr>

                                {{-- Serial Number --}}
                                <td>
                                    {{ $posts->firstItem() + $loop->index }}
                                </td>

                               {{-- Post Image & Title --}}
                                <td>
                                    <div class="d-flex align-items-center gap-3">

                                        @if($post->image)

                                            <img
                                                src="{{ asset('storage/' . $post->image) }}"
                                                alt="{{ $post->title }}"
                                                width="60"
                                                height="55"
                                                class="rounded border object-fit-cover"
                                            >

                                        @else

                                            <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                                style="width:60px; height:55px;">

                                                <i class="bi bi-image text-secondary fs-4"></i>

                                            </div>

                                        @endif

                                        <div>
                                            <div class="fw-semibold text-dark">
                                                {{ $post->title }}
                                            </div>

                                            <small class="text-muted">
                                                Post ID: #{{ $post->id }}
                                            </small>
                                        </div>

                                    </div>
                                </td>

                                {{-- Category --}}
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ $post->category?->name ?? 'Uncategorized' }}
                                    </span>
                                </td>

                                {{-- Author --}}
                                <td>
                                    {{ $post->user?->name ?? 'Unknown' }}
                                </td>

                               {{-- Status --}}
                                    <td>
                                        @if($post->status === 'published')

                                            <span class="badge text-bg-success px-3 py-2">
                                                Published
                                            </span>

                                        @else

                                            <span class="badge text-bg-warning px-3 py-2">
                                                Draft
                                            </span>

                                        @endif
                                    </td>

                                {{-- Published Date --}}
                                <td>
                                    {{ $post->published_at?->format('d M Y') ?? '-' }}
                                </td>

                                {{-- Actions --}}
                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route('posts.edit', $post) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit Post"
                                        >
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $post->id }}"
                                            title="Delete Post"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-5">

                                    <i class="bi bi-file-earmark-x display-5 text-muted"></i>

                                    <p class="text-muted mt-2 mb-0">
                                        No posts found.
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

                    Showing {{ $posts->firstItem() ?? 0 }}
                    to {{ $posts->lastItem() ?? 0 }}
                    of {{ $posts->total() }} posts

                </small>

                {{-- Backend Pagination --}}
                <div>
                    {{ $posts->links('pagination::bootstrap-5') }}
                </div>

            </div>

        </div>

    </div>

    {{-- Delete Confirmation Modals --}}
    @foreach($posts as $post)

        <div
            class="modal fade"
            id="deleteModal{{ $post->id }}"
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
                            <strong>{{ $post->title }}</strong>?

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
                            action="{{ route('posts.destroy', $post) }}"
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
