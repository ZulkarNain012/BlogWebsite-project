
@props(['post'])

<a href="{{ route('posts.show', ['post' => $post->slug]) }}"
   class="post-card-link">

    <div class="card post-card h-100 border-0">

        {{-- Post Image --}}
        <div class="post-image-wrapper">

            @if($post->image)
                <img
                    src="{{ asset('storage/' . $post->image) }}"
                    alt="{{ $post->title }}"
                    class="post-image"
                >
            @else
                <div class="post-image-placeholder">
                    <i class="bi bi-journal-richtext"></i>
                </div>
            @endif

        </div>

        <div class="card-body p-4 d-flex flex-column">

            {{-- Category --}}
            @if($post->category)
                <div class="mb-3">
                    <span class="post-category">
                        {{ $post->category->name }}
                    </span>
                </div>
            @endif

            {{-- Title --}}
            <h5 class="post-title">
                {{ $post->title }}
            </h5>

            {{-- Description --}}
            <p class="post-description">
                {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 120) }}
            </p>

            {{-- Tags --}}
            @if($post->tags->isNotEmpty())
                <div class="mb-3">
                    @foreach($post->tags as $tag)
                        <span class="post-tag">
                            #{{ $tag->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            {{-- Author and Date --}}
            <div class="post-meta mt-auto">

                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ $post->user->name }}</span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-calendar3"></i>
                    <span>{{ $post->published_at?->format('d M, Y') }}</span>
                </div>

            </div>

        </div>
    </div>

</a>
