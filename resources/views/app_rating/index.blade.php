@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Daftar Rating Aplikasi</h1>
    <a href="{{ route('app_rating.create') }}" class="btn btn-success mb-3">Beri Rating</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Rating</th>
                <th>Komentar</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ratings as $rating)
                <tr>
                    <td>{{ $rating->user->name ?? 'Anonymous'}}</td>
                    <td>{{ $rating->rating }}</td>
                    <td>{{ $rating->comment }}</td>
                    <td>{{ $rating->created_at->format('d-m-Y H:i') }}</td>
                    <td>
                        @if($rating->user_id == Auth::id())
                        <form action="{{ route('app_rating.destroy', $rating->id) }}" method="POST" onsubmit="return confirm('Hapus rating ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada rating.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection