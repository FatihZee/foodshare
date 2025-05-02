@extends('layouts.app')

@section('title', 'Klaim untuk ' . $donation->food_name)

@section('content')

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@elseif (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<h1 class="h3 mb-3 text-gray-800">
    Klaim untuk <strong>{{ $donation->food_name }}</strong>
</h1>

<div class="card shadow mb-4">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Penerima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($claims as $index => $claim)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $claim->user->name ?? 'Anonim' }}</td>
                        <td>
                            <span class="badge {{ $claim->status == 'collected' ? 'bg-success text-white' : ($claim->status == 'cancelled' ? 'bg-danger text-white' : 'bg-warning text-dark') }}">
                                {{ ucfirst($claim->status) }}
                            </span>
                        </td>
                        <td>
                            @if ($claim->status === 'pending')
                                <form method="POST" action="{{ route('claims.approve', $claim->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('claims.reject', $claim->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-times"></i> Tolak
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary btn-sm" disabled>
                                    <i class="fas fa-info-circle"></i> {{ ucfirst($claim->status) }}
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada klaim untuk donasi ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
