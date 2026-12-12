
<aside class="bg-dark text-white p-3 flex-shrink-0 position-sticky top-0"
       style="width:250px; height:100vh;">

    {{-- Brand --}}
    <div class="mb-4 pb-3 border-bottom border-secondary">
        <h4 class="mb-0 fw-bold">
            <i class="bi bi-box-seam me-2 text-primary"></i>
            BlogWebsite
        </h4>
        <small class="text-secondary">Management Panel</small>
    </div>

    {{-- Navigation --}}
    <div class="mb-2">
        <small class="text-secondary text-uppercase fw-semibold">
            Main Menu
        </small>
    </div>

    <ul class="nav nav-pills flex-column gap-2">

        <li class="nav-item">
            <a href="{{ route('products.index') }}"
               class="nav-link text-white {{ request()->routeIs('products.*') ? 'active' : '' }}">

                <i class="bi bi-box-seam me-2"></i>
                Products
            </a>
        </li>

    </ul>

    {{-- User Information --}}
    <div class="position-absolute bottom-0 start-0 w-100 p-3">

        <hr class="border-secondary">

        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-person-circle fs-4"></i>

            <div>
                <div class="fw-semibold">
                    {{ auth()->user()->name }}
                </div>

                <small class="text-secondary text-capitalize">
                    {{ auth()->user()->role }}
                </small>
            </div>
        </div>

    </div>

</aside>
