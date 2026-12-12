
<x-layout :title="$post->title . ' - BlogWebsite'">

    <div class="container">

        {{-- Back to Home --}}
        <div class="mb-4">
            <a href="{{ route('home') }}"
               class="text-decoration-none text-secondary">
                <i class="bi bi-arrow-left me-2"></i>
                Back to Home
            </a>
        </div>

        <div class="row g-5">

            {{-- Main Post Content --}}
            <div class="col-lg-8">

                <article class="bg-white rounded-4 shadow-sm overflow-hidden">

                    {{-- Post Image --}}
                    @if($post->image)
                        <img
                            src="{{ asset('storage/' . $post->image) }}"
                            alt="{{ $post->title }}"
                            class="w-100"
                            style="height: 420px; object-fit: cover;"
                        >
                    @endif

                    <div class="p-4 p-md-5">

                        {{-- Category --}}
                        @if($post->category)
                            <span class="post-category">
                                {{ $post->category->name }}
                            </span>
                        @endif

                        {{-- Post Title --}}
                        <h1 class="fw-bold mt-3 mb-4"
                            style="color: #172033; line-height: 1.3;">
                            {{ $post->title }}
                        </h1>

                        {{-- Author Information --}}
                        <div class="d-flex align-items-center flex-wrap gap-3
                                    border-bottom pb-4 mb-4">

                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-person-circle fs-3 text-secondary"></i>

                                <div>
                                    <div class="fw-semibold">
                                        {{ $post->user->name }}
                                    </div>

                                    <small class="text-muted">Author</small>
                                </div>
                            </div>

                            <div class="text-muted small ms-md-auto">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $post->published_at?->format('d F, Y') }}
                            </div>

                        </div>

                        {{-- Full Post Content --}}
                        <div class="post-full-content">
                            {!! nl2br(e($post->content)) !!}
                        </div>

                        {{-- Post Tags --}}
                        @if($post->tags->isNotEmpty())

                            <div class="border-top mt-5 pt-4">

                                <h6 class="fw-bold mb-3">
                                    <i class="bi bi-tags me-2"></i>
                                    Related Tags
                                </h6>

                                @foreach($post->tags as $tag)
                                    <span class="post-tag">
                                        #{{ $tag->name }}
                                    </span>
                                @endforeach

                            </div>

                        @endif

                    </div>

                </article>

                {{-- Comments Section --}}
                <div class="bg-white rounded-4 shadow-sm p-4 mt-4">

                    <h4 class="fw-bold mb-4">
                        <i class="bi bi-chat-left-text me-2 text-primary"></i>
                        Comments ({{ $post->comments->count() }})
                    </h4>

                    {{-- Comment Form --}}
                    <form action="{{ route('comments.store', $post->slug) }}"
                          method="POST">

                        @csrf

                        {{-- Guest Name --}}
                        @guest
                            <div class="mb-3">

                                <label for="guest_name" class="form-label fw-semibold">
                                    Your Name
                                </label>

                                <input
                                    type="text"
                                    name="guest_name"
                                    id="guest_name"
                                    class="form-control"
                                    placeholder="Enter your name"
                                    value="{{ old('guest_name') }}"
                                    required
                                >

                                @error('guest_name')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>
                        @endguest

                        {{-- Comment Body --}}
                        <div class="mb-3">

                            <label for="body" class="form-label fw-semibold">
                                Your Comment
                            </label>

                            <textarea
                                name="body"
                                id="body"
                                class="form-control"
                                rows="4"
                                placeholder="Write your comment..."
                                required
                            >{{ old('body') }}</textarea>

                            @error('body')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-send me-2"></i>
                            Submit Comment
                        </button>

                    </form>

                    <hr class="my-4">

                    {{-- Display Comments --}}
                    <h5 class="fw-bold mb-3">All Comments</h5>

                   
                    @forelse($post->comments as $comment)

                        <div class="d-flex gap-3 border-bottom py-3">

                            <div>
                                <i class="bi bi-person-circle fs-2 text-secondary"></i>
                            </div>

                            <div class="flex-grow-1">

                                <div class="d-flex justify-content-between flex-wrap gap-2">

                                    <strong>
                                        {{ $comment->user?->name ?? $comment->guest_name }}
                                    </strong>

                                    <small class="text-muted">
                                        {{ $comment->created_at->format('d M, Y') }}
                                    </small>

                                </div>

                                <p class="text-secondary mb-2 mt-2">
                                    {{ $comment->body }}
                                </p>

                                {{-- Delete Comment --}}
                                @auth
                                    @can('delete', $comment)

                                        <form action="{{ route('comments.destroy', $comment->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this comment?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash me-1"></i>
                                                Delete
                                            </button>

                                        </form>

                                    @endcan
                                @endauth

                            </div>

                        </div>

                    @empty

                        <div class="text-center py-4">

                            <i class="bi bi-chat-dots fs-1 text-muted"></i>

                            <p class="text-muted mt-2 mb-0">
                                No comments yet. Be the first to comment!
                            </p>

                        </div>

                    @endforelse


                </div>

            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">

                <div class="bg-white rounded-4 shadow-sm p-4 mb-4">

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-info-circle me-2 text-primary"></i>
                        About This Article
                    </h5>

                    <div class="mb-3">
                        <small class="text-muted d-block">Written By</small>
                        <strong>{{ $post->user->name }}</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">Published On</small>
                        <strong>
                            {{ $post->published_at?->format('d M, Y') }}
                        </strong>
                    </div>

                    <div>
                        <small class="text-muted d-block">Category</small>
                        <strong>
                            {{ $post->category?->name ?? 'Uncategorized' }}
                        </strong>
                    </div>

                </div>

                <div class="bg-white rounded-4 shadow-sm p-4">

                    <h5 class="fw-bold mb-3">
                        Enjoyed This Article?
                    </h5>

                    <p class="text-muted small mb-0">
                        Explore more articles and discover
                        interesting stories on BlogWebsite.
                    </p>

                    <a href="{{ route('home') }}"
                       class="btn btn-primary w-100 mt-3">
                        Explore More Posts
                    </a>

                </div>

            </div>

        </div>

    </div>

</x-layout>
