
@props(['title' => 'BlogWebsite'])

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title }}</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"rel="stylesheet">
    <link rel="stylesheet"href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

    <!-- Header -->
    <!-- <header class="bg-dark text-white py-4">
        <div class="container">
            <h2 class="mb-0 text-center">BlogWebsite</h2>
        </div>
    </header> -->

    <!-- Navigation -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-secondary shadow-sm">
        <div class="container">

            <!-- Brand: Left Side -->
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                BlogWebsite
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <!-- Center Navigation -->
                <ul class="navbar-nav mx-auto">

                    <li class="nav-item">
                        <a href="{{ route('home') }}"
                        class="nav-link {{ request()->routeIs('home') ? 'active fw-bold' : '' }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('about') }}"
                        class="nav-link {{ request()->routeIs('about') ? 'active fw-bold' : '' }}">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('contact') }}"
                        class="nav-link {{ request()->routeIs('contact') ? 'active fw-bold' : '' }}">
                            Contact
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('products.index') }}"
                        class="nav-link {{ request()->routeIs('products.*') ? 'active fw-bold' : '' }}">
                            Products
                        </a>
                    </li>

                </ul>

                <!-- Authentication: Right Side -->
               
                <ul class="navbar-nav ms-auto">

                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}"
                            class="nav-link {{ request()->routeIs('login') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('register') }}"
                            class="nav-link {{ request()->routeIs('register') ? 'active fw-bold' : '' }}">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        </li>
                    @endguest

                    @auth
                        <li class="nav-item">
                            <span class="nav-link">
                                <i class="bi bi-person-circle"></i>
                                {{ Auth::user()->name }}
                            </span>
                        </li>

                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        </li>
                    @endauth

                </ul>


            </div>
        </div>
    </nav>


    <!-- Main Content -->
    <main class="container py-5">

        {{ $slot }}

    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-0">
                Copyright © 2026 BlogWebsite. All Rights Reserved.
            </p>
        </div>
    </footer>

    <x-alert type="success" :message="session('success')"/>
        <x-alert
            type="danger"
            :message="session('error')"
        />

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

</body>
</html>
