<header class="bg-white border-bottom px-4 py-3">
    <div class="d-flex justify-content-between align-items-center">

        {{-- Page Title --}}
        <div>
            <h5 class="mb-0 fw-bold">Dashboard</h5>
            <small class="text-muted">
                Welcome back, {{ auth()->user()->name }}!
            </small>
        </div>

        {{-- Right Side --}}
        <div class="d-flex align-items-center gap-3">

            {{-- User Info --}}
            <div class="text-end">
                <div class="fw-semibold">
                    <!-- {{ auth()->user()->name }} -->
                </div>
                <small class="text-muted text-capitalize">
                    {{ auth()->user()->role }}
                </small>
            </div>

            <i class="bi bi-person-circle fs-3 text-secondary"></i>

            {{-- Logout --}}
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>
                    Logout
                </button>
            </form>

        </div>
    </div>
</header>