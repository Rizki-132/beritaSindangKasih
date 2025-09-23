<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Terbaru</title>
    <link href="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css)" rel="stylesheet" integrity="sha384-QWTK7jI0oPjI6mP5/L75D1E4E5I724F11E5L5M7dE54J7d5a5a7dE7a5f2G" crossorigin="anonymous">
</head>
<body class="bg-light font-sans">
    <header class="bg-white shadow-sm">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container">
                <a class="navbar-brand h1 text-dark" href="{{ route('home') }}">Website Berita</a>
                <a href="{{ route('login') }}" class="btn btn-primary rounded-pill">Masuk</a>
            </div>
        </nav>
    </header>

    <main class="container my-5">
        <section class="mb-4">
            <h2 class="h3 text-dark mb-4">Berita Unggulan</h2>
            <div class="row g-4">
                @foreach($featuredPosts as $post)
                    <div class="col-md-4">
                        <div class="card shadow-sm h-100">
                            <img src="{{ Storage::disk('google')->url($post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <h3 class="h5 card-title">{{ $post->title }}</h3>
                                <span class="badge bg-secondary mb-2">{{ $post->category }}</span>
                                <p class="card-text text-muted">{{ Str::limit($post->content, 100) }}</p>
                                <a href="{{ route('berita.show', $post->id) }}" class="btn btn-link px-0">Baca Selengkapnya &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="mb-4">
            <h2 class="h3 text-dark mb-4">Kategori</h2>
            <div class="d-flex flex-wrap gap-2">
                @foreach($categories as $category)
                    <a href="{{ route('berita.category', $category->category) }}" class="btn btn-dark rounded-pill">{{ $category->category }}</a>
                @endforeach
            </div>
        </section>

        <section>
            <h2 class="h3 text-dark mb-4">Semua Berita</h2>
            <div class="row row-cols-1 g-4">
                @foreach($posts as $post)
                    <div class="col">
                        <div class="card shadow-sm">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="{{ Storage::disk('google')->url($post->image) }}" class="img-fluid rounded-start" alt="{{ $post->title }}" style="height: 100%; width: 100%; object-fit: cover;">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h3 class="h5 card-title">{{ $post->title }}</h3>
                                        <span class="badge bg-secondary">{{ $post->category }}</span>
                                        <p class="card-text text-muted mt-2">{{ Str::limit($post->content, 200) }}</p>
                                        <a href="{{ route('berita.show', $post->id) }}" class="btn btn-link px-0">Baca Selengkapnya &rarr;</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">
                {{ $posts->links() }}
            </div>
        </section>
    </main>
    <script src="[https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js](https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js)" integrity="sha384-mQ93D1E4E5I724F11E5L5M7dE54J7d5a5a7dE7a5f2G" crossorigin="anonymous"></script>
</body>
</html>
