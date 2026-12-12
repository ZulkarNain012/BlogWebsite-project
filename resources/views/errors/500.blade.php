
<x-layout title="500 - Server Error">

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">

                <div class="bg-white rounded-4 shadow-sm text-center p-5">

                    <i class="bi bi-exclamation-triangle text-danger"
                       style="font-size: 75px;"></i>

                    <h1 class="display-1 fw-bold text-dark mt-3">
                        500
                    </h1>

                    <h3 class="fw-bold mb-3">
                        Internal Server Error
                    </h3>

                    <p class="text-muted mb-4">
                        Something went wrong on our server.
                        Please try again later.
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
