@extends('layouts.app')
@section('content')

<h1 class="h3 mb-3 text-gray-800">Data Donasi <a href="{{ route('donasi.create') }}" class="btn btn-primary">
    <div class=""></div> Tambah Data Donasi
</a>
</h1>

@if(session('success'))
    <div class="alert-success">
        <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
        {{ session('success') }}
    </div>
@endif

<!-- DataTales Example -->
<div class="card shadow mb-4">
<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>Donatur</th>
                    <th>Nama Makanan</th>
                    <th>Jumlah</th>
                    <th>Jenis Makanan</th>
                    <th>Lokasi</th>
                    <th>Expired</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <th>Donatur</th>
                    <th>Nama Makanan</th>
                    <th>Jumlah</th>
                    <th>Jenis Makanan</th>
                    <th>Lokasi</th>
                    <th>Expired</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </tfoot>
            <tbody>
                @foreach ($donasi as $donasi)
                <tr>
                    <td>{{ $donasi->donor_name}}</td>
                    <td>{{ $donasi->food_name }}</td>
                    <td>{{ $donasi->quantity }}</td>
                    @php
                        $kategoriMakanan = $kategori->where('id', $donasi->category_id)->first();
                    @endphp
                    @if ($kategoriMakanan)
                        <td>{{ $kategoriMakanan->name }}</td>
                    @endif
                    <td>{{ $donasi->location }}</td>
                    <td>{{ $donasi->expiration }}</td>
                    <td>{{ $donasi->status }}</td>
                    <td>
                        <a href="" class="btn btn-info" style="font-weight: 700">Detail</a>
                        <a href="{{ route('donasi.detail', $donasi->id) }}" class="btn btn-info" style="font-weight: 700">View</a>
                        {{-- <form action="{{ route('donasi.detail', $donasi->id) }}" method="post" class="d-inline">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-danger" style="font-weight: 700">Hapus</button>
                        </form> --}}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</div>
@endsection