@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Profil</h2>
    
    {{-- Tampilkan pesan sukses --}}
    @if (session(key: 'success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tampilkan pesan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf   

        <div class="mb-3">
            <label for="name">name</label>
            <input dusk="name" id="name" type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email">email</label>
            <input dusk="email" id="email" type="text" name="email" class="form-control" value="{{ old('email', $user->email) }}">
        </div>

        <div class="mb-3">
            <label for="phone">phone</label>
            <input dusk="phone" id="phone" type="text"name="phone" class="form-control" placeholder="62xxxxxxxxx" value="{{ old('phone', $user->phone) }}">
        </div>
        <div class="mb-3">
            <label for="password_lama">Password lama (opsional)</label>
            <input dusk="password" id="password" type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label for="password">Password Baru (opsional)</label>
            <input dusk="password" id="password" type="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <input dusk="password_confirmation" id="password_confirmation" type="password" name="password_confirmation" class="form-control">
        </div>

        
        {{-- kembali --}}
        <button type="submit" class="btn btn-success">Simpan</button>
        {{-- kembali --}}
        <a href="{{ route(name: 'profile.back') }}" class="btn btn-secondary">Kembali</a>
{{--     
        <a href="{{ route(name: 'dashborad') }}" class="btn btn-secondary">Batal</a> --}}
    </form>
</div>
@endsection
