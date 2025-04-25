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
  }

  .btn {
    font-weight: 500;
  }
</style>

<h1>Ini Artikel</h1>

<div class="mb-3 d-flex gap-2">
  <a href="{{ route('article.create') }}" class="btn btn-primary btn-sm">Tambah Article</a>
</div>

@if (session()->has('success'))
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>Success:</strong> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="row">
  @forelse ($articles as $article)
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="Image" style="height: 200px; object-fit: cover;">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title">{{ $article->title }}</h5>
          <div class="mt-auto d-flex justify-content-between">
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