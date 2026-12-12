
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Dashboard')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="d-flex min-vh-100 align-items-start">

        @include('dashboard.sidebar')

        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width:0;">

            @include('dashboard.header')

            <main class="container-fluid p-4 flex-grow-1">

                <x-alert type="success" :message="session('success')" />
                <x-alert type="danger" :message="session('error')" />

                @yield('content')

            </main>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
