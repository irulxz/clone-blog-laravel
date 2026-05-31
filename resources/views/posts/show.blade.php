<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }}</title>

    @vite(['resources/css/app.scss', 'resources/js/app.js'])

    <style>
        .card {
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }
    </style>
</head>

<body class="bg-dark text-light">

<div class="container py-5">

    <!-- BACK BUTTON -->
    <a href="{{ route('posts.index') }}" class="btn btn-secondary mb-4">
        ⬅ Kembali
    </a>

    <!-- CARD -->
    <div class="card bg-dark border-secondary">

        <div class="card-body">

            <!-- TITLE -->
            <h1 class="mb-3">{{ $post->title }}</h1>

            <!-- DATE -->
            <small class="text-muted">
                Diposting: {{ $post->created_at->format('d M Y') }}
            </small>

            <hr class="border-secondary">

            <!-- CONTENT -->
            <p style="line-height:1.8; font-size:18px;">
                {{ $post->content }}
            </p>

        </div>

        <!-- ACTION BUTTON -->
        <div class="card-footer d-flex gap-2">

            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">
                ✏️ Edit
            </a>

            <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus post ini?')">
                @csrf
                @method('DELETE')

                <button class="btn btn-danger">
                    🗑 Hapus
                </button>
            </form>

        </div>

    </div>

</div>

</body>
</html>