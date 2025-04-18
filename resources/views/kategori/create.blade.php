@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Kategori Donasi</h1>

    <!-- Menampilkan pesan sukses jika ada -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Menampilkan error validasi jika ada -->
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form tambah kategori full width -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-body">
                    <form method="POST" action="{{ route('kategori.store') }}">
                        @csrf
                        <div class="form-group">
                            <label for="name">Nama Kategori</label>
                            <input type="text" id="name" name="name" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                        <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-3">← Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
