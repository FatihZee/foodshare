@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Manage Your Articles</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th style="width: 50px; text-align: center;">No</th>
                        <th style="text-align: center;">Judul Artikel</th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $index => $article)
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td>{{ $article->title }}</td>
                        <td style="text-align: center;">
                            <!-- Tombol Lihat (modal trigger) -->
                            <button 
                                class="btn btn-info btn-sm action-btn" 
                                data-toggle="modal" 
                                data-target="#articleModal"
                                data-title="{{ $article->title }}"
                                data-content="{{ $article->content }}"
                                data-image="{{ $article->image ? asset('storage/' . $article->image) : '' }}"
                                data-video="{{ $article->video_url }}">
                                Lihat
                            </button>

                            <!-- Tombol Edit -->
                            <a href="{{ route('article.edit', $article->id) }}" class="btn btn-warning btn-sm action-btn">Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="text-center">Tidak ada artikel yang Anda buat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal untuk lihat artikel -->
<div class="modal fade" id="articleModal" tabindex="-1" role="dialog" aria-labelledby="articleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius: 12px;">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Judul Artikel</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="modalImage" class="mb-3"></div>
        <p id="modalContent"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal untuk notifikasi sukses -->
@if(session('success'))
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content rounded">
      <div class="modal-header">
        <h5 class="modal-title">Berhasil</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        {{ session('success') }}
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endif
@endsection

@section('styles')
<style>
    .action-btn {
        margin-right: 10px;
    }

    .action-btn:last-child {
        margin-right: 0;
    }

    .modal-footer {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }

    .modal-body {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }
</style>
@endsection

@section('scripts')
<script>
  $('#articleModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Tombol yang diklik
    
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

  @if(session('success'))
  $(document).ready(function() {
    $('#successModal').modal('show');
  });
  @endif
</script>
@endsection
