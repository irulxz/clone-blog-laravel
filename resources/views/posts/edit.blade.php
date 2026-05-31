<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Edit Post</title>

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

    <!-- JUDUL -->
    <h1 class="mb-4">✏️ Edit Post</h1>

    <!-- BACK -->
    <a href="{{ route('posts.index') }}" class="btn btn-secondary mb-4">
        ⬅ Kembali
    </a>

    <!-- ERROR -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CARD -->
    <div class="card bg-dark border-secondary">
        <div class="card-body">

            <form action="{{ route('posts.update', $post->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- TITLE -->
                <div class="mb-4">
                    <label class="form-label fs-5">Judul</label>
                    <input 
                        type="text" 
                        name="title" 
                        value="{{ old('title', $post->title) }}"
                        class="form-control form-control-lg bg-dark text-light border-secondary"
                        placeholder="Edit judul..."
                        required>
                </div>

                <!-- CONTENT -->
                <div class="mb-4">
                    <label class="form-label fs-5">Isi Post</label>
                    <textarea 
                        name="content" 
                        rows="6"
                        class="form-control form-control-lg bg-dark text-light border-secondary"
                        placeholder="Edit isi post..."
                        required>{{ old('content', $post->content) }}</textarea>
                </div>

                <!-- BUTTON -->
                <div class="d-flex gap-2">
                    <button class="btn btn-warning px-4">
                        💾 Update
                    </button>

                    <a href="{{ route('posts.index') }}" class="btn btn-outline-light">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>