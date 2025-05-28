@extends('layouts.app')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Manage Article</h6>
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
                            <!-- Tombol Buka -->
                            <button 
                                class="btn btn-info btn-sm action-btn" 
                                data-toggle="modal" 
                                data-target="#articleModal"
                                data-title="{{ $article->title }}"
                                data-content="{{ $article->content }}"
                                data-image="{{ $article->image ? asset('storage/' . $article->image) : '' }}"
                                data-video="{{ $article->video_url }}">
                                Buka
                            </button>

                            @if(!$article->is_verified)
                                <!-- Tombol Terima (Verifikasi) -->
                                <form action="{{ route('article.verify', $article->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm action-btn">Terima</button>
                                </form>
                            @else
                                <!-- Tombol Edit -->
                                <a href="{{ route('article.edit', $article->id) }}" class="btn btn-warning btn-sm action-btn">Edit</a>
                            @endif

                            <!-- Tombol Delete -->
                            <form action="{{ route('article.destroy', $article->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm action-btn">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .action-btn {
        margin-right: 20px;
    }

    /* hilangkan margin kanan untuk tombol terakhir agar rapi */
    .action-btn:last-child {
        margin-right: 0;
    }
</style>
@endsection

@section('scripts')
<script>
  $('#articleModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget); // tombol yang memicu modal
    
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


