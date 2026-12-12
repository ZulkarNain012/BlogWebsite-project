
<x-layout title="Home - BlogWebsite">

    {{-- Hero Section --}}
    <section class="home-hero rounded-4 p-4 p-md-5 mb-5">

        <div class="row align-items-center">

            <div class="col-lg-8">

                <span class="hero-badge mb-3">
                    BLOG & NEWS PORTAL
                </span>

                <h1 class="hero-title fw-bold mb-3">
                    Explore Stories That Matter.
                </h1>

                <p class="hero-description mb-0">
                    Discover informative articles, latest updates and
                    interesting stories from our authors.
                </p>

            </div>

            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">

                <i class="bi bi-journal-richtext hero-icon"></i>

            </div>

        </div>

    </section>


    {{-- Latest Posts Heading --}}
    <section class="mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h2 class="section-title mb-1">
                    Latest Posts
                </h2>

                <p class="section-subtitle mb-0">
                    Explore our latest articles and stories.
                </p>
            </div>

            <span class="post-count">
                {{ $posts->total() }} Posts
            </span>

        </div>

    </section>


    {{-- Posts Grid --}}
    <section>

        <div class="row g-4">

            @forelse($posts as $post)

                <div class="col-md-6 col-lg-4">

                    <x-post-card :post="$post" />

                </div>

            @empty

                <div class="col-12">

                    <div class="empty-posts text-center p-5">

                        <i class="bi bi-journal-x empty-posts-icon"></i>

                        <h4 class="fw-bold mt-3">
                            No Posts Available
                        </h4>

                        <p class="text-muted mb-0">
                            There are no published posts at the moment.
                            Please check back later.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </section>


    {{-- Pagination --}}
    @if($posts->hasPages())

        <div class="mt-5 d-flex justify-content-center">

            {{ $posts->links('pagination::bootstrap-5') }}

        </div>

    @endif

</x-layout>
