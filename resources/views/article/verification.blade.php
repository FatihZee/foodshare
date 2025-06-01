@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Manage Article</h6>
        <a href="{{ route('article.create') }}" class="btn btn-primary btn-sm float-left" style="margin-top: 10px;">
            <i class="fas fa-plus"></i> Tambah Article
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th style="text-align: center;">Judul Article</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
    @foreach($articles as $index => $article)
    <tr>
        <td style="text-align: center;">{{ $index + 1 }}</td>
        <td>{{ $article->title }}</td>
        <td style="text-align: center;">
            <!-- tombol lihat tetap -->
            <button 
                class="btn btn-info btn-sm action-btn" 
                data-toggle="modal" 
                data-target="#articleModal"
                data-title="{{ $article->title }}"
                data-content="{{ $article->content }}"
                data-image="{{ $article->image ? asset('storage/' . $article->image) : '' }}">
                Lihat
            </button>

            @if (!$article->is_verified)
                <!-- Artikel belum verified, tombol verifikasi muncul -->
                <form action="{{ route('article.verify', $article->id) }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-success btn-sm action-btn">Verifikasi</button>
                </form>
            @else
                <!-- Artikel sudah verified, tombol edit dan hapus -->
                <a href="{{ route('article.edit', $article->id) }}" class="btn btn-warning btn-sm action-btn">Edit</a>
            @endif

            <!-- Tombol hapus -->
            <button 
                class="btn btn-danger btn-sm action-btn delete-button"
                data-toggle="modal" 
                data-target="#deleteModal"
                data-article-id="{{ $article->id }}"
                data-article-title="{{ $article->title }}">
                Hapus
            </button>
        </td>
    </tr>
    @endforeach
</tbody>

            </table>
        </div>
    </div>
</div>
@endsection

<!-- Modal Lihat Artikel -->
<div class="modal fade" id="articleModal" tabindex="-1" role="dialog" aria-labelledby="articleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle"></h5>
      </div>
      <div class="modal-body">
        <div id="modalImage" class="mb-3"></div>
        <div id="modalContent"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('article.verification') }}'">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Sukses -->
@if(session('success'))
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-lg modal-dialog-centered">
    <div class="modal-content rounded">
      <div class="modal-header">
        <h5 class="modal-title">Berhasil</h5>
      </div>
      <div class="modal-body">
        {{ session('success') }}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('article.verification') }}'">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endif

<!-- Modal Delete -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content rounded">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus Artikel</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Apakah kamu yakin ingin menghapus artikel <strong id="deleteArticleTitle"></strong>?
      </div>
      <div class="modal-footer">
        <form id="deleteForm" method="POST">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger">Ya, Hapus</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </form>
      </div>
    </div>
  </div>
</div>

@section('styles')
<style>
    .action-btn {
        margin-right: 12px;
    }
    .action-btn:last-child {
        margin-right: 0;
    }
    .modal.show .modal-dialog {
        margin-top: 50px;
    }
</style>
@endsection

@section('scripts')
<script>
    $('#articleModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var title = button.data('title');
        var content = button.data('content');
        var image = button.data('image');

        var modal = $(this);
        modal.find('#modalTitle').text(title);
        modal.find('#modalContent').html(content.replace(/\n/g, '<br>'));

        if (image) {
            modal.find('#modalImage').html('<img src="' + image + '" class="img-fluid rounded" alt="Gambar Artikel">');
        } else {
            modal.find('#modalImage').html('');
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.delete-button');
        const deleteForm = document.getElementById('deleteForm');
        const deleteArticleTitle = document.getElementById('deleteArticleTitle');

        deleteButtons.forEach(function (button) {
            button.addEventListener('click', function () {
                const articleId = this.getAttribute('data-article-id');
                const articleTitle = this.getAttribute('data-article-title');

                deleteForm.action = '/article/' + articleId;
                deleteArticleTitle.textContent = articleTitle;
            });
        });

        @if(session('success'))
            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
            successModal.show();
        @endif
    });
</script>
@endsection
