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
  .btn-custom-orange {
    background-color: #ff4a17;
    color: white;
    border: none;
    padding: 12px 32px;
    font-size: 18px;
    border-radius: 8px;
  }

  .btn-custom-orange:hover {
    background-color: #e04314;
  }

  .btn-custom-grey {
    background-color: #444444;
    color: white;
    border: none;
    padding: 12px 32px;
    font-size: 18px;
    border-radius: 8px;
  }

  .btn-custom-grey:hover {
    background-color: #444444;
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

  <div class="d-flex justify-content-center mt-5">
    <a href="{{ route('article.create') }}" class="btn btn-custom-orange me-10">Tambah Artikel</a>
    <a href="{{ route('article.usermanage') }}" class="btn btn-custom-grey">Lihat Daftar Article</a>
  </div>

</div>

@endsection
