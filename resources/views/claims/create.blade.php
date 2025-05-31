@extends('layouts.app')
@section('content')

<h1 class="h3 mb-4 text-gray-800">Makanan Tersedia</h1>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="row">
    @foreach ($donations as $donation)

        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{ $donation->food_name }}</h6>
                </div>
                <div class="card-body">
                    <p><strong>Donatur:</strong> {{ $donation->donor_name }}</p>
                    <p><strong>Jumlah:</strong> {{ $donation->quantity }}</p>
                    <p><strong>Jenis:</strong> {{ $donation->category->name ?? 'N/A' }}</p>
                    <p><strong>Lokasi:</strong> {{ $donation->location }}</p>
                    <p><strong>Kadaluwarsa:</strong> {{ $donation->expiration }}</p>

                    @php
                        $sudahKlaim = false;
                        if (isset($claimedDonationIds) && is_array($claimedDonationIds)) {
                            $sudahKlaim = in_array((int) $donation->id, $claimedDonationIds);
                        }
                    @endphp

                    @if($sudahKlaim)
                        <button type="button" class="btn btn-secondary btn-block" disabled>
                            Sudah Diklaim
                        </button>
                    @else
                        <form action="{{ route('claims.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="donation_id" value="{{ $donation->id }}">
                            <input type="hidden" name="status" value="pending">
                            <input type="hidden" name="claim_time" value="{{ now() }}">

                            <button type="submit" class="btn btn-success btn-block">
                                Klaim Makanan
                            </button>
                        </form>
                    @endif

                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection