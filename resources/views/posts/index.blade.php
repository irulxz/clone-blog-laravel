<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Blog</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>

<body class="bg-dark text-light">

<div class="container py-5">

    <h1 class="mb-4">📝 Blog Posts</h1>

    <!-- SUCCESS -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- SEARCH -->
    <form method="GET" class="mb-4 d-flex gap-2">
        <input type="text" name="search" value="{{ $search }}" class="form-control bg-dark text-light border-secondary" placeholder="Cari post...">
        <button class="btn btn-primary">Cari</button>
    </form>

    <a href="{{ route('posts.create') }}" class="btn btn-primary mb-4">
        ➕ Tambah Post
    </a>

    @forelse($posts as $post)
        <div class="card bg-dark border-secondary mb-3">
            <div class="card-body">

                <h4>{{ $post->title }}</h4>

                <p class="text-secondary">
                    {{ \Illuminate\Support\Str::limit($post->content, 80) }}
                </p>

                <small class="text-muted">
                    {{ $post->created_at->format('d M Y') }}
                </small>

                <div class="mt-3 d-flex gap-2">

                    <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-outline-light btn-sm">👁</a>

                    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-sm">✏️</a>

                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">🗑️</button>
                    </form>

                </div>

            </div>
        </div>
    @empty
        <p>Belum ada post 😢</p>
    @endforelse

    <!-- PAGINATION -->
    {{ $posts->links() }}

</div>

</body>
</html>