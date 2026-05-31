<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blog Laravel</title>

    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="bg-dark text-light d-flex flex-column min-vh-100" style="font-family: 'Poppins', sans-serif;">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fs-4" href="{{ url('/') }}">
                <i class="bi bi-journal-text text-primary me-2"></i>
                <span class="fw-semibold">Blog Laravel</span>
            </a>

            <div class="d-flex gap-2">
                <a href="{{ route('posts.index') }}" class="btn btn-sm btn-outline-light">
                    📝 Blog
                </a>

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-primary">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Sign in</a>
                    <a href="{{ route('register') }}" class="btn btn-sm btn-warning text-dark">Get started</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <main class="flex-shrink-0">
        <div class="px-4 py-5 text-center">
            <div class="col-lg-6 mx-auto">

                <h1 class="display-4 fw-bold text-warning mb-3">
                    📝 Blog Laravel
                </h1>

                <p class="lead mb-4 text-light">
                    Website blog sederhana berbasis Laravel & Bootstrap. 
                    Mendukung fitur CRUD (Create, Read, Update, Delete) untuk mengelola post.
                </p>

                <div class="d-flex justify-content-center gap-2">
                    <a href="{{ route('posts.index') }}" class="btn btn-primary px-4">
                        🚀 Lihat Blog
                    </a>

                    <a href="https://github.com/flightsadmin/bootstrap-starter-kit"
                       class="btn btn-outline-light px-4" target="_blank">
                        Source Template
                    </a>
                </div>

            </div>
        </div>

        <!-- MENU CARD -->
        <div class="container py-5">
            <div class="row g-4">

                <div class="col-md-4">
                    <div class="card bg-dark border-secondary text-light h-100">
                        <div class="card-body text-center">
                            <h5>📝 Semua Post</h5>
                            <p>Lihat seluruh artikel yang tersedia</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-dark border-secondary text-light h-100">
                        <div class="card-body text-center">
                            <h5>➕ Tambah Post</h5>
                            <p>Buat artikel baru dengan mudah</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card bg-dark border-secondary text-light h-100">
                        <div class="card-body text-center">
                            <h5>✏️ Edit & Hapus</h5>
                            <p>Kelola post dengan fitur lengkap</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="footer mt-auto py-2 border-top border-secondary">
        <div class="container text-center">
            <span class="text-secondary">
                &copy; {{ date('Y') }} Blog Laravel. All rights reserved.
            </span>
        </div>
    </footer>

</body>
</html>