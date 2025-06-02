@extends('layouts.app')
@section('content')

<h1 class="h3 mb-3 text-gray-800">Update Data Donasi <a href="{{ route('donasi.index') }}" class="btn btn-primary">
        <div class=""></div> Lihat Data Donasi
    </a></h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            {{ $error }}
            @endforeach
        </ul>
    </div>
@endif

<div class="card o-hidden border-0 shadow-lg">
    <div class="card-body p-0">
        <div>
            <div class="p-5">
                <form class="user" action="{{ route('donasi.update', $donasi->id) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="donor_name">Nama Donatur</label>
                        <input type="text" class="form-control form-control-user" id="donor_name" , name="donor_name"
                            placeholder="Nama Organisasi/Kantin/Pribadi" required value="{{ old('donor_name', $donasi->donor_name) }}">
                    </div>
                    <div class="form-group">
                        <label for="category_id">Kategori Makanan</label>
                        <select name="category_id" class="form-control" id="category_id"
                            style="border-radius: 50px; height: 50px;">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategori as $kategori)
                            <option value="{{ $kategori->id }}"
                                {{ old('category_id', $donasi->category_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="makanan">Nama Makanan</label>
                        <input type="text" class="form-control form-control-user" id="food_name" , name="food_name"
                            placeholder="Nama Makanan" required value="{{ old('food_name', $donasi->food_name) }}">
                    </div>
                    <div class="form-group">
                        <label for="quantity">Jumlah Makanan</label>
                        <input type="number" class="form-control form-control-user" id="quantity" , name="quantity"
                            placeholder="Jumlah Makanan" required value="{{ old('quantity', $donasi->quantity) }}">
                    </div>
                    <div class="form-group">
                        <label for="location">Lokasi Pengambilan</label>
                        <input type="text" class="form-control form-control-user" id="location" , name="location"
                            placeholder="Lokasi Pengambilan" required value="{{ old('location', $donasi->location) }}">
                    </div>
                    <div class="form-group">
                        <label for="maps">Link Maps Lokasi <a href="https://www.google.com/maps"
                                style="font-weight: 600" target="_blank">Buka Maps</a> </label>
                        <input type="text" class="form-control form-control-user" id="maps" , name="maps"
                            placeholder="Link Maps Lokasi" required value="{{ old('maps', $donasi->maps) }}">
                    </div>
                    <button type="submit" class="btn btn-primary btn-user btn-block">
                        Edit Data Donasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection