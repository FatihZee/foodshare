@extends('layouts.app')
@section('content')

@foreach($articles as $article)
  @if (!$article->is_verified)
    <div class="card mb-3">
      <div class="card-body">
        <h5>{{ $article->title }}</h5>
        <p>{{ $article->content }}</p>
        <form action="{{ route('article.verify', $article->id) }}" method="POST">
          @csrf
          @method('PATCH')
          <button type="submit" class="btn btn-success">Accept</button>
        </form>
      </div>
    </div>
  @endif
@endforeach

@endsection
