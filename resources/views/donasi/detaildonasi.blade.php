@extends('layouts.app')
@section('content')

{{-- <div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ $donasi->donor_name }} - {{ $donasi->location }}</h1>
</div> --}}

<div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between w-100">
            <h6 class="m-0 font-weight-bold text-primary mb-0">
                {{ $donasi->donor_name }} - {{ $donasi->location }}
            </h6>
            <form action="{{ route('donasi.delete', $donasi->id) }}" method="post" class="mb-0">
                @csrf
                @method('delete')
                <button type="submit" class="btn btn-danger" style="font-weight: 700;">Hapus</button>
            </form>
        </div>
        <div class="card-body">
            <p>Nama makanan : {{ $donasi->food_name }}</p>
            @php
            $kategoriMakanan = $kategori->where('id', $donasi->category_id)->first();
            @endphp
            @if ($kategoriMakanan)
            <p>Kategori makanan : {{ $kategoriMakanan->name }}</p>
            @endif
            <p>Jumlah : {{ $donasi->quantity }}</p>
            <p>Lokasi : {{ $donasi->location }}</p>
            <p>Maps : <a href="{{ $donasi->maps }}" target="_blank">{{ $donasi->maps }}</a></p>
            <p>Status : {{ $donasi->status }}</p>
            <p>Expired : {{ $donasi->expiration }}</p>
            <a href="{{ route('donasi.index') }}" class="btn btn-info" style="font-weight: 700">Kembali ke Data Donasi</a>
        </div>
    </div>
</div>

@endsection