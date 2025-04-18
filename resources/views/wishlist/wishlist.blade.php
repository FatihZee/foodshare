@extends('layouts.app')
@section('content')

<h1 class="h3 mb-3 text-gray-800">Tambah Wishlist 
    <a href="{{ route('wishlist.list') }}" class="btn btn-primary">
        Lihat Daftar Wishlist
    </a>
</h1>

<div class="card o-hidden border-0 shadow-lg">
    <div class="card-body p-0">
        <div>
            <div class="p-5">
                {{-- Form Wishlist --}}
                <form class="user" action="{{ route('wishlist.store') }}" method="POST">
                    @csrf

                    <div class="form-group">
                        <label for="category_id">Pilih Kategori Makanan</label>
                        <select id="category_id" name="category_id" class="form-control" style="border-radius: 50px; height: 50px;" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-user btn-block">
                        Simpan ke Wishlist
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
