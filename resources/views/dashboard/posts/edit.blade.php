
@extends('dashboard.layout')

@section('title', 'Edit Post - BlogWebsite')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Edit Post</h3>
            <p class="text-muted mb-0">Update your blog post</p>
        </div>

        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Posts
        </a>

    </div>

    {{-- Edit Post Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('posts.update', $post) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Title --}}
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">Post Title</label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               value="{{ old('title', $post->title) }}"
                               placeholder="Enter post title">

                        @error('title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Category --}}
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-semibold">Category</label>

                        <select name="category_id" class="form-select">

                            <option value="">Select Category</option>

                            @foreach($categories as $category)

                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>

                                    {{ $category->name }}

                                </option>

                            @endforeach

                        </select>

                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Content --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">Post Content</label>

                        <textarea name="content"
                                  rows="8"
                                  class="form-control"
                                  placeholder="Write your post content...">{{ old('content', $post->content) }}</textarea>

                        @error('content')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Current Image --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">
                            Current Featured Image
                        </label>

                        @if($post->image)

                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $post->image) }}"
                                     alt="{{ $post->title }}"
                                     width="150"
                                     height="100"
                                     class="rounded object-fit-cover">
                            </div>

                        @else

                            <p class="text-muted">No image uploaded.</p>

                        @endif

                        <label class="form-label">Change Image</label>

                        <input type="file"
                               name="image"
                               class="form-control"
                               accept="image/*">

                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label fw-semibold">Post Status</label>

                        <select name="status" class="form-select">

                            <option value="draft"
                                {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>
                                Published
                            </option>

                        </select>

                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- Tags --}}
                    <div class="col-12 mb-4">

                        <label class="form-label fw-semibold d-block">
                            Select Tags
                        </label>

                        <div class="d-flex flex-wrap gap-3">

                            @foreach($tags as $tag)

                                <div class="form-check">

                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="tags[]"
                                           value="{{ $tag->id }}"
                                           id="tag{{ $tag->id }}"
                                           {{ in_array($tag->id, old('tags', $post->tags->pluck('id')->toArray())) ? 'checked' : '' }}>

                                    <label class="form-check-label"
                                           for="tag{{ $tag->id }}">

                                        {{ $tag->name }}

                                    </label>

                                </div>

                            @endforeach

                        </div>

                        @error('tags')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                </div>

                {{-- Buttons --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Update Post
                    </button>

                    <a href="{{ route('posts.index') }}"
                       class="btn btn-light border">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection
