
<x-layout title="419 - Page Expired">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="bg-white rounded-4 shadow-sm text-center p-5">

                    <i class="bi bi-clock-history text-warning"
                       style="font-size: 75px;"></i>

                    <h1 class="display-1 fw-bold text-dark mt-3">
                        419
                    </h1>

                    <h3 class="fw-bold mb-3">
                        Page Expired
                    </h3>

                    <p class="text-muted mb-4">
                        Your session may have expired.
                        Please refresh the page and try again.
                    </p>

                    <a href="{{ route('home') }}"
                       class="btn btn-primary px-4">
                        <i class="bi bi-arrow-clockwise me-2"></i>
                        Back to Home
                    </a>

                </div>

            </div>
        </div>
    </div>

</x-layout>
