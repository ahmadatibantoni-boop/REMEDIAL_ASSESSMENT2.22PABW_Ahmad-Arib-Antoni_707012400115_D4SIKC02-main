<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JobFinder</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <header class="bg-dark text-white py-3">
        <div class="container fw-semibold">
            JobFinder – Bandung Regency Job Opportunities Portal 
        </div>
    </header>

    @auth
    {{-- Navbar wajib ada di: resources/views/partials/navbar.blade.php --}}
    @include('partials.navbar')
    @endauth

    <main class="container py-4">

        @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3">
        <div class="container text-muted">
            © 2025 JobFinder Bandung
        </div>
    </footer>

    {{-- Bootstrap JS agar navbar toggler bekerja --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>