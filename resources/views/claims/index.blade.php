@extends('layouts.app')
@section('content')

@if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        
<h1 class="h3 mb-3 text-gray-800">
    Data Klaim 
    <a href="{{ route('claims.create') }}" class="btn btn-primary">
        Tambah Klaim
    </a>
</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>User ID</th>
                        <th>Donation ID</th>
                        <th>No. Antrian</th>
                        <th>Status</th>
                        <th>Waktu Klaim</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>User ID</th>
                        <th>Donation ID</th>
                        <th>No. Antrian</th>
                        <th>Status</th>
                        <th>Waktu Klaim</th>
                        <th>Aksi</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($claims as $claim)
                    <tr>
                        <td>{{ $claim->user_id }}</td>
                        <td>{{ $claim->donation_id }}</td>
                        <td>{{ $claim->queue_number }}</td>
                        <td>{{ $claim->status }}</td>
                        <td>{{ $claim->claim_time }}</td>
                        <td>
                            <a href="{{ route('claims.show', $claim) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('claims.edit', $claim) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('claims.destroy', $claim) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Yakin ingin menghapus klaim ini?')" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @if($claims->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center">Belum ada klaim.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
