<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $article->title }}</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
</head>
<body style="font-family: 'Poppins', sans-serif;">

  <div class="container mt-5" style="max-width: 800px;">
    <a href="{{ route('article.index') }}" class="btn btn-secondary mb-3">&larr; Kembali</a>

    <h1 class="fw-bold">{{ $article->title }}</h1>

    @if ($article->image)
      <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid my-4 rounded">
    @endif

    <div>
      <p style="white-space: pre-line;">{{ $article->content }}</p>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
