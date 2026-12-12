
@extends('dashboard.layout')

@section('title', 'Create Post - BlogWebsite')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h3 class="fw-bold mb-1">Create Post</h3>
            <p class="text-muted mb-0">Create a new blog post</p>
        </div>

        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Posts
        </a>

    </div>

    {{-- Create Post Form --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('posts.store') }}" method="POST"
                  enctype="multipart/form-data">

                @csrf

                <div class="row">

                    {{-- Post Title --}}
                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-semibold">
                            Post Title <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="title"
                               class="form-control"
                               placeholder="Enter post title"
                               value="{{ old('title') }}">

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
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Post Content --}}
                    <div class="col-12 mb-3">
                        <label class="form-label fw-semibold">
                            Post Content <span class="text-danger">*</span>
                        </label>

                        <textarea name="content"
                                  rows="8"
                                  class="form-control"
                                  placeholder="Write your post content...">{{ old('content') }}</textarea>

                        @error('content')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Featured Image --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Featured Image
                        </label>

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
                        <label class="form-label fw-semibold">
                            Post Status
                        </label>

                        <select name="status" class="form-select">
                            <option value="draft"
                                {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>

                            <option value="published"
                                {{ old('status') == 'published' ? 'selected' : '' }}>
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
                                           {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>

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

                {{-- Form Buttons --}}
                <div class="d-flex gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-lg me-1"></i>
                        Create Post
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
