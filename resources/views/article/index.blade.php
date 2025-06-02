@extends('layouts.app')
@section('content')

<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    h1 {
        text-align: center;
        color: #ff4a17;
        font-weight: 700;
        margin-top: 60px;
        margin-bottom: 50px;
        font-size: 2.8rem;
        letter-spacing: 0.5px;
    }

    .article-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
        background-color: #ffffff;
        height: 100%;
    }

    .article-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
    }

    .article-card-img {
        height: 220px;
        width: 100%;
        object-fit: cover;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .article-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
    }

    .article-card-title {
        font-size: 1.35rem;
        font-weight: 600;
        color: #333333;
        margin-bottom: 0;
        line-height: 1.4;
        transition: color 0.3s ease;
    }

    .article-card:hover .article-card-title {
        color: #e04314;
    }

    .btn-foodshare-orange {
        background-color: #ff4a17;
        color: white;
        border: none;
        padding: 14px 38px;
        font-size: 1.15rem;
        border-radius: 50px;
        font-weight: 600;
        transition: background-color 0.3s ease, transform 0.2s ease;
        box-shadow: 0 4px 10px rgba(255, 74, 23, 0.3);
    }

    .btn-foodshare-orange:hover {
        background-color: #e04314;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(255, 74, 23, 0.4);
    }

    .btn-foodshare-dark {
        background-color: #4a4a4a;
        color: white;
        border: none;
        padding: 14px 38px;
        font-size: 1.15rem;
        border-radius: 50px;
        font-weight: 600;
        transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .btn-foodshare-dark:hover {
        background-color: #333333;
        transform: translateY(-2px);
    }

    .button-group {
        margin-top: 60px;
        margin-bottom: 80px;
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .no-articles-message {
        padding: 60px 0;
        font-size: 1.2rem;
        color: #6c757d;
    }

    .container-fluid {
        padding-left: 5%;
        padding-right: 5%;
    }

    @media (max-width: 767.98px) {
        h1 {
            font-size: 2rem;
            margin-top: 40px;
            margin-bottom: 30px;
        }

        .article-card-img {
            height: 220px !important;
            width: 100% !important;
            object-fit: cover !important;
        }

        .article-card-title {
            font-size: 1.2rem;
        }

        .btn-foodshare-orange,
        .btn-foodshare-dark {
            padding: 12px 30px;
            font-size: 1rem;
        }

        .button-group {
            margin-top: 40px;
            margin-bottom: 60px;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
    }
</style>

<div class="container-fluid">
    <h1>Jelajahi Artikel Inspiratif di FoodShare!</h1>

    <div class="row justify-content-center">
        @forelse ($articles as $article)
            <div class="col-md-6 col-lg-4 mb-5">
                <a href="{{ route('article.show', $article->id) }}" class="text-decoration-none">
                    <div class="card article-card h-100">
                        <img src="{{ asset('storage/' . $article->image) }}" class="article-card-img" alt="Image">
                        <div class="card-body article-card-body">
                            <h5 class="article-card-title">{{ $article->title }}</h5>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 text-center no-articles-message">
                <p>Belum ada artikel yang tersedia saat ini. Yuk, jadi yang pertama berbagi inspirasi!</p>
            </div>
        @endforelse
    </div>

    <div class="button-group">
        <a href="{{ route('article.create') }}" class="btn btn-foodshare-orange">Tambah Artikel Baru</a>
        <a href="{{ route('article.usermanage') }}" class="btn btn-foodshare-dark">Lihat Daftar Artikel Saya</a>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center" style="border-radius: 15px;">
      <div class="modal-header border-0">
        <h5 class="modal-title w-100 fw-bold fs-3" id="successModalLabel" style="font-weight: 800;">Berhasil!</h5>
      </div>
      <div class="modal-body fs-5 fw-bold" style="font-size: 1.25rem;">
        {{ session('success') }}
      </div>
      <div class="modal-footer border-0 justify-content-center">
        <a href="{{ route('article.index') }}" class="btn btn-success px-4 py-2" style="border-radius: 30px; font-weight: 600;">
          Oke
        </a>
      </div>
    </div>
  </div>
</div>

@if (session('success'))
<script>
  window.addEventListener('DOMContentLoaded', function () {
    var successModal = new bootstrap.Modal(document.getElementById('successModal'));
    successModal.show();
  });
</script>
@endif

@endsection
