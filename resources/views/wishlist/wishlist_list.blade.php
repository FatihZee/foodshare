{{-- filepath: c:\laragon\www\clonePPL\FOODSHARE_TIM_362_SI4603\resources\views\wishlist\wishlist_list.blade.php --}}
@extends('layouts.app')
@section('content')
    <h1 class="h3 mb-3 text-gray-800">Daftar Wishlist
        <a href="{{ route('wishlist.create') }}" class="btn btn-primary">
            Create Wishlist
        </a>
    </h1>

    <!-- Data Wishlist Table -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Action</th>
                        </tr>
                    </tfoot>
                    <tbody>
                        @forelse($wishlists as $wishlist)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $wishlist->category->nama_kategori ?? ($wishlist->category->name ?? '-') }}</td>
                                <td>
                                    <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin hapus wishlist ini?')">
                                            Hapus
                                        </button>
                                    </form>


                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center">Tidak ada wishlist.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
