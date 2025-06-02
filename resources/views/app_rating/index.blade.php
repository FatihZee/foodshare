@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Daftar Rating Aplikasi</h1>
    @if (Auth::user()->role != 'admin')
        <a href="{{ route('app_rating.create') }}" class="btn btn-success mb-3">Beri Rating</a>    
    @endif
    
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Rating</th>
                <th>Komentar</th>
                <th>Tanggal</th>
                @if(Auth::user()->role === 'admin')
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($ratings as $rating)
                <tr>
                    <td>{{ $rating->user->name ?? 'Anonymous'}}</td>
                    <td>
                        @for ($i = 1; $i <= 5; $i++)
                            @if ($i <= $rating->rating)
                                <span style="color: #ff4a17">★</span>
                            @else
                                <span style="color: #ccc">☆</span>
                            @endif
                        @endfor
                    </td>
                    <td>{{ $rating->comment }}</td>
                    <td>{{ $rating->created_at->format('d-m-Y H:i') }}</td>
                        @if(Auth::user()->role === 'admin')
                    <td>
                        <form action="{{ route('app_rating.destroy', $rating->id) }}" method="POST" onsubmit="return confirm('Hapus rating ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                        @endif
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