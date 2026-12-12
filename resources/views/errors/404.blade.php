<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="text-center">
            <h1 class="display-1 fw-bold text-primary">404</h1>
            <h2>Oops! Page Not Found</h2>
            <p class="text-muted">The page you are looking for does not exist.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">
                Back to Home
            </a>
        </div>
    </div>
</body>
</html>