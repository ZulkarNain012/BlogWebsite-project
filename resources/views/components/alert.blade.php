
@props([
    'type' => 'success',
    'message' => ''
])

@if($message)
    <div class="toast-container position-fixed top-0 end-0 p-3"
         style="z-index: 1090;">

        <div class="toast align-items-center text-bg-{{ $type }} border-0"
             role="alert"
             aria-live="assertive"
             aria-atomic="true"
             data-bs-autohide="true"
             data-bs-delay="3000">

            <div class="d-flex">

                <div class="toast-body">
                    {{ $message }}
                </div>

                <button type="button"
                        class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"
                        aria-label="Close">
                </button>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.toast').forEach(function (element) {
                bootstrap.Toast.getOrCreateInstance(element).show();
            });
        });
    </script>
@endif
