<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Laravel - Staff Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { background-color: #f8f9fa; }
        .card { border: none; border-radius: 10px; }
    </style>
</head>

<body>

<div class="container-fluid">

    <header class="row">
        <div class="col-12">
            @include('layout.header')
        </div>
    </header>

    <nav class="row">
        <div class="col-12">
            @include('layout.menu')
        </div>
    </nav>

    <div class="row mt-3">

        <main class="col-md-8 mb-3">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card p-4 shadow-sm">
                @yield('content')
            </div>

        </main>

        <aside class="col-md-4 mb-3">
            @include('layout.sidebar')
        </aside>

    </div>

    <footer class="row mt-5">
        <div class="col-12 text-center py-3 bg-light border-top">
            @include('layout.footer')
        </div>
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>