@extends('layouts.app')
@section('content')

<style>
    .buttonwithhover {
        color: white !important;
        /* default warna */
    }

    .buttonwithhover:hover {
        color: black !important;
        /* warna pas hover, misal sedikit lebih terang atau gelap */
        font-weight: bold
            /* atau efek lain biar keliatan ngehover */
    }
</style>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            {{ $error }}
            @endforeach
        </ul>
    </div>
@endif

<div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between w-100">
            <h6 class="m-0 font-weight-bold text-primary mb-0">
                {{ $donasi->donor_name }} - {{ $donasi->location }}
            </h6>

            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'donatur')
            <button type="button" class="btn btn-danger" style="font-weight: 700;" data-toggle="modal"
                data-target="#confirmDeleteModal{{ $donasi->id }}">
                Hapus
            </button>
            @endif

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
            @if (Auth::user()->role == 'admin' || Auth::user()->role == 'donatur')
            <a href="{{ route('donasi.index') }}" class="btn btn-info buttonwithhover" style="font-weight: 700">Kembali ke Data
                Donasi</a>

            <a href="{{ route('donasi.edit', $donasi->id) }}" class="btn btn-warning buttonwithhover" style="font-weight: 700;">Edit Data Donasi</a>
            @endif
        </div>
    </div>
</div>

<div class="modal fade" id="confirmDeleteModal{{ $donasi->id }}" tabindex="-1" role="dialog"
    aria-labelledby="confirmDeleteModal" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Yakin hapus data donasi?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">Klik "Hapus" jika kamu yakin untuk menghapus : </div>
            <div class="modal-body"><b>Data donasi : {{ $donasi->food_name }}</b></div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <form action="{{ route('donasi.delete', $donasi->id) }}" method="post">
                    @csrf
                    @method('delete')
                    <button type="submit" class="btn btn-danger" style="font-weight: 700;">Hapus</button>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection