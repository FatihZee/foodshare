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
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Judul Artikel</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="modalImage" class="mb-3"></div>
        <p id="modalContent"></p>
        <div id="modalVideo"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
@endsection

@section('styles')
<style>
    .action-btn {
        margin-right: 10px;
    }

    .action-btn:last-child {
        margin-right: 0;
    }
</style>
@endsection

@section('scripts')
<script>
  $('#articleModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // Tombol yang klik
    
    var title = button.data('title');
    var content = button.data('content');
    var image = button.data('image');
    var video = button.data('video');
    
    var modal = $(this);
    modal.find('#modalTitle').text(title);
    modal.find('#modalContent').text(content);

    if (image) {
      modal.find('#modalImage').html('<img src="' + image + '" class="img-fluid rounded" alt="Gambar Artikel">');
    } else {
      modal.find('#modalImage').html('');
    }

    if (video) {
      modal.find('#modalVideo').html('<a href="' + video + '" target="_blank">' + video + '</a>');
    } else {
      modal.find('#modalVideo').html('');
    }
  });
</script>
@endsection
