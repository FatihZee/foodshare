<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Edit Article</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet" />

  <style>
    .form-control {
      border: 2px solid #ff4a17;
      border-radius: 8px;
    }
    .form-control:focus {
      border-color: #e04314;
      box-shadow: 0 0 0 0.2rem rgba(255, 74, 23, 0.25);
    }
    .btn-custom {
      background-color: #ff4a17;
      border: none;
      color: white;
    }
    .btn-custom:hover {
      background-color: #e04314;
    }
  </style>
</head>
<body style="font-family: 'Poppins', sans-serif;">

  <div class="container">
    <h1 class="text-center" style="color: #ff4a17; font-weight: 700; margin-top: 100px;">
      Edit Artikel Kamu
    </h1>
  </div>

  <div class="container mt-5" style="max-width: 900px;">
    <form class="row g-4" action="{{ route('article.update', $article->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      {{-- Judul Artikel --}}
      <div class="col-12">
        <label for="title" class="form-label" style="font-weight: 700;">Judul Artikel</label>
        <input
          type="text"
          class="form-control"
          id="title"
          name="title"
          value="{{ old('title', $article->title) }}"
          placeholder="Tulis judul artikel di sini..."
          required
        >
      </div>

      {{-- Isi Artikel --}}
      <div class="col-12">
        <label for="content" class="form-label" style="font-weight: 700;">Isi Artikel</label>
        <textarea
          class="form-control"
          id="content"
          name="content"
          rows="20"
          placeholder="Tulis isi artikel di sini..."
          style="resize: vertical;"
          required
        >{{ old('content', $article->content) }}</textarea>
      </div>

      {{-- Upload Gambar --}}
      <div class="col-12">
        <label for="image" class="form-label" style="font-weight: 700;">Upload Gambar</label>
        <input class="form-control" type="file" id="image" name="image" accept="image/*">
        @if($article->image)
          <small class="text-muted">Gambar saat ini:</small><br>
          <img src="{{ asset('storage/' . $article->image) }}" alt="Gambar Artikel" class="img-thumbnail mt-2" style="max-height: 200px;">
        @endif
      </div>

      {{-- Tombol Submit --}}
      <div class="col-12 d-flex justify-content-center mt-4">
        <button type="submit" class="btn btn-custom px-5 py-2" style="margin-bottom: 20px">Update</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

<!-- Modal sukses -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius: 12px;">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold" id="successModalLabel" style="font-size: 1.5rem;">Berhasil!</h5>
      </div>
      <div class="modal-body fs-5" style="text-align: justify; white-space: pre-wrap; line-height: 1.6;">
        {{ session('success') }}
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <a href="{{ route('article.index') }}" class="btn btn-success">Oke</a>
      </div>
    </div>
  </div>
</div>

@if(session('success'))
<script>
  document.addEventListener('DOMContentLoaded', function () {
    var successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
  });
</script>
@endif

</body>
</html>
