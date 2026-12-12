
<x-layout title="429 - Too Many Requests">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="bg-white rounded-4 shadow-sm text-center p-5">

                    <i class="bi bi-hourglass-split text-warning"
                       style="font-size: 75px;"></i>

                    <h1 class="display-1 fw-bold text-dark mt-3">
                        429
                    </h1>

                    <h3 class="fw-bold mb-3">
                        Too Many Requests
                    </h3>

                    <p class="text-muted mb-4">
                        You have made too many requests in a short time.
                        Please wait a moment and try again.
                    </p>

                    <a href="{{ route('home') }}"
                       class="btn btn-primary px-4">
                        <i class="bi bi-house me-2"></i>
                        Back to Home
                    </a>

                </div>

            </div>
        </div>
    </div>

</x-layout>
