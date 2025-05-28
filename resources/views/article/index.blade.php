@extends('layouts.app')
@section('content')

<!-- Tambahkan Google Fonts dan styling langsung di sini -->
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

  body {
    font-family: 'Poppins', sans-serif;
  }

  .card-title {
    font-weight: 600;
    transition: color 0.3s ease; 
    border-radius: 30px;
  }

  .btn {
    font-weight: 500;
  }

  /* Styling untuk h1 */
  h1 {
    text-align: center;
    color: #ff4a17;
    font-weight: 600;
    margin-top: 50px;
    margin-bottom: 40px; 
  }

  /* Styling untuk tombol tambah artikel */
  .btn-custom {
    background-color: #ff4a17;
    border: none;
    color: white;
    font-size: 18px; 
    padding: 10px 25px; 
    border-radius: 5px; 
  }

  .btn-custom:hover {
    background-color: #e04314;
  }

  /* Menambahkan jarak bawah untuk tombol */
  .add-article-btn {
    margin-top: 30px;
    text-align: center;
  }

  /* Membungkus card dan tombol agar tombol berada di bawah card */
  .articles-wrapper {
    display: flex;
    flex-direction: column;
    gap: 20px; 
  }

  /* Styling hover pada card */
  .card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer; 
  }

  .card:hover {
    transform: translateY(-5px); 
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); 
  }

  /* Membungkus gambar dan konten card */
  .card-wrapper {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
  }

  .card-img-top {
    height: 200px;
    object-fit: cover;
  }

  /* Membatasi hover hanya untuk gambar dan konten card, bukan judul */
  .card-wrapper:hover .card-title {
    color: #e04314; 
  }

</style>

<h1>Jelajahi Artikel Inspiratif di FoodShare!</h1>

<div class="articles-wrapper">
  <!-- Daftar Artikel -->
  <div class="row">
    @forelse ($articles as $article)
      <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
          <div class="card-wrapper">
            <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="Image">
            <div class="card-body d-flex flex-column">
                <a href="{{ route('article.show', $article->id) }}" class="text-decoration-none text-dark">
                <h5 class="card-title">{{ $article->title }}</h5>
                </a>
            </div>
          </div>
        </div>
      </div>
    @empty
      <div class="col-12 text-center py-4">
        <p class="text-muted">No articles available.</p>
      </div>
    @endforelse
  </div>

  <!-- Tombol Tambah Artikel (selalu berada di bawah daftar artikel) -->
  <div class="add-article-btn">
    <a href="{{ route('article.create') }}" class="btn btn-custom btn-sm">Tambah Artikel</a>
  </div>
</div>

<!-- Modal Delete Confirmation -->
<div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-body text-center">
        <p class="fs-5">Are you sure you want to delete this article?</p>
        <div class="d-flex justify-content-center gap-3">
          <button type="button" class="btn btn-success" id="confirmDeleteBtn">Yes, Delete</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  let deleteForm;
  function confirmDelete(event, form) {
    event.preventDefault();
    deleteForm = form;
    const modal = new bootstrap.Modal(document.getElementById('confirmModal'));
    modal.show();
  }

  document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
    if (deleteForm) deleteForm.submit();
  });
</script>

@endsection
