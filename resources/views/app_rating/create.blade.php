@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Beri Rating Aplikasi</h1>
    <form action="{{ route('app_rating.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Rating (1-5)</label>
            <select name="rating" class="form-control" required>
                @for($i=1;$i<=5;$i++)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="form-group">
            <label>Komentar (opsional)</label>
            <input type="text" name="comment" class="form-control" maxlength="255">
        </div>
        <button type="submit" class="btn btn-primary">Kirim</button>
    </form>
</div>
@endsection