@extends('layouts.app')
@section('content')

<h1 class="h3 mb-3 text-gray-800">Data Wishlist</h1>

<!-- Wishlist Table -->
<div class="card shadow mb-4">
<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wishlists as $index => $wishlist)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $wishlist->category->name }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center">Belum ada wishlist.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</div>

@endsection
