@extends('layouts.app')
@section('content')
    <div class="container">
        <h1>Beri Rating Aplikasi</h1>
        <form action="{{ route('app_rating.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Rating (★-★★★★★)</label>
                <select name="rating" class="form-control" required>
                    <option value="">Select Rating</option>
                    <option value="5">★★★★★</option>
                    <option value="4">★★★★</option>
                    <option value="3">★★★</option>
                    <option value="2">★★</option>
                    <option value="1">★</option>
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
