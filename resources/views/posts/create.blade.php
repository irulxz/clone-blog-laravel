<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Tambah Post</title>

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
    <h1 class="mb-4">➕ Tambah Post</h1>

    <!-- BUTTON KEMBALI -->
    <a href="{{ route('posts.index') }}" class="btn btn-secondary mb-4">
        ⬅ Kembali
    </a>

    <!-- ERROR VALIDASI -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- CARD FORM -->
    <div class="card bg-dark border-secondary">
        <div class="card-body">

            <form action="{{ route('posts.store') }}" method="POST">
                @csrf

                <!-- INPUT TITLE -->
                <div class="mb-4">
                    <label class="form-label fs-5">Judul</label>
                    <input 
                        type="text" 
                        name="title" 
                        value="{{ old('title') }}"
                        class="form-control form-control-lg bg-dark text-light border-secondary"
                        placeholder="Masukkan judul post..."
                        required>
                </div>

                <!-- INPUT CONTENT -->
                <div class="mb-4">
                    <label class="form-label fs-5">Isi Post</label>
                    <textarea 
                        name="content" 
                        rows="6" 
                        class="form-control form-control-lg bg-dark text-light border-secondary"
                        placeholder="Tulis isi post di sini..."
                        required>{{ old('content') }}</textarea>
                </div>

                <!-- BUTTON -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        💾 Simpan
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