@extends('layouts.app')
@section('content')

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@elseif (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<h1 class="h3 mb-3 text-gray-800">Detail Klaim</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Informasi Klaim</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>User ID:</strong> {{ $claim->user_id }}</p>
                <p><strong>Donation ID:</strong> {{ $claim->donation_id }}</p>
                <p><strong>No. Antrian:</strong> {{ $claim->queue_number }}</p>
                <p><strong>Status:</strong> {{ $claim->status }}</p>
                <p><strong>Waktu Klaim:</strong> {{ $claim->claim_time }}</p>
            </div>
            <div class="col-md-6">
                <h5>Informasi Donasi</h5>
                @php
                    $donation = \App\Models\Donasi::find($claim->donation_id);
                @endphp
                <p><strong>Nama Makanan:</strong> {{ $donation->food_name }}</p>
                <p><strong>Donatur:</strong> {{ $donation->donor_name }}</p>
                <p><strong>Jumlah:</strong> {{ $donation->quantity }}</p>
                <p><strong>Lokasi:</strong> {{ $donation->location }}</p>
                <p><strong>Kadaluwarsa:</strong> {{ $donation->expiration }}</p>
            </div>
        </div>

        <a href="{{ route('claims.index') }}" class="btn btn-secondary">Kembali ke Daftar Klaim</a>
    </div>
</div>

@endsection
