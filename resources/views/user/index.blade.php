@extends('layouts.app')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>List Donasi</h2>
    </div>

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
                                <td>{{ $donasi->donor_name }}</td>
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
                                    <a href="{{ route('donasi.detail', $donasi->id) }}" class="btn btn-info" style="font-weight: 700">View</a>

                                    @php
                                        $sudahKlaim = \App\Models\Claim::where('user_id', Auth::id())
                                            ->where('donation_id', $donasi->id)
                                            ->exists();
                                    @endphp

                                    @if (!$sudahKlaim)
                                        <a href="{{ route('donations.claims', $donasi->id) }}" class="btn btn-info" style="font-weight: 700">Klaim</a>
                                    @else
                                        <span class="badge bg-secondary">Sudah klaim</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection