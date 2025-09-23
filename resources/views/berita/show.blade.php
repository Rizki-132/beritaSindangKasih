<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }}</title>
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css)" rel="stylesheet" integrity="sha384-QWTK7jI0oPjI6mP5/L75D1E4E5I724F11E5L5M7dE54J7d5a5a7dE7a5f2G" crossorigin="anonymous">
</head>
<body class="bg-light font-sans">
    <header class="bg-white shadow-sm">
        <div class="container py-4 d-flex justify-content-between align-items-center">
            <a class="h1 text-dark text-decoration-none" href="{{ route('home') }}">Website Berita</a>
            <a href="{{ route('home') }}" class="btn btn-outline-primary">Kembali ke Beranda</a>
        </div>
    </header>
    <main class="container my-5">
        <div class="card shadow-sm p-4">
            <img src="{{ route('storage.show', ['filename' => $post->image]) }}" class="card-img-top rounded mb-4" alt="{{ $post->title }}" style="height: 400px; object-fit: cover;">
            <div class="card-body p-0">
                <h1 class="h2 card-title mb-2">{{ $post->title }}</h1>
                <span class="badge bg-secondary mb-3">{{ $post->category }}</span>
                <p class="card-text text-muted">{{ $post->content }}</p>
            </div>
        </div>
        <section class="mt-5">
            <h2 class="h3 mb-4">Berita Terkait</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                @foreach($relatedPosts as $related)
                    <div class="col">
                        <div class="card shadow-sm h-100">
                            <img src="{{ Storage::disk('google')->url($related->image) }}" class="card-img-top" alt="{{ $related->title }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h3 class="h5 card-title">{{ $related->title }}</h3>
                                <a href="{{ route('berita.show', $related->id) }}" class="btn btn-link px-0">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </main>
    <script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)" integrity="sha384-mQ93D1E4E5I724F11E5L5M7dE54J7d5a5a7dE7a5f2G" crossorigin="anonymous"></script>
</body>
</html>

