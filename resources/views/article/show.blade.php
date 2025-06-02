<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $article->title }}</title>
  
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
      color: #333;
    }

    h1 {
      font-weight: 700;
      margin-bottom: 20px;
      color: #e04314;
      text-align: center;
    }

    .article-content {
      font-size: 1.1rem;
      line-height: 1.8;
      text-align: justify;
      white-space: pre-line;
      margin-bottom: rem;
    }

    .article-content p {
      margin-bottom: 1.25rem;
    }

    .article-content h2,
    .article-content h3 {
      margin-top: 2rem;
      margin-bottom: 1rem;
      font-weight: 600;
      color: #d63600;
    }

    .article-content ul {
      padding-left: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .article-content iframe {
      display: block;
      margin: 2rem auto;
      max-width: 100%;
      border-radius: 8px;
    }

    .back-btn {
      margin-bottom: 20px;
      display: inline-block;
    }
  </style>
</head>
<body>

  <div class="container mt-5" style="max-width: 800px;">
    <!-- <a href="{{ route('article.index') }}" class="btn btn-secondary back-btn">&larr; Kembali</a> -->

    <h1>{{ $article->title }}</h1>

    @if ($article->image)
      <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="img-fluid my-4 rounded">
    @endif

    <div class="article-content">
      {!! $article->content !!}
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
