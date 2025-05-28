@extends('layouts.app')
@section('content')

<h1 class="h3 mb-3 text-gray-800">Data User FoodShare</h1>

@if(session('success'))
<div class="alert-success">
    <button class="close-btn" onclick="this.parentElement.style.display='none';">&times;</button>
    {{ session('success') }}
</div>
@endif

<!-- DataTales Example -->

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <a href="#" class="btn btn-primary filter-btn" data-role="user">Lihat List Penerima</a>
        <a href="#" class="btn btn-primary filter-btn" data-role="donatur">Lihat List Donatur</a>
        <a href="#" class="btn btn-primary filter-btn" data-role="sr">Lihat List Senior Resident</a>

    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Role</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No HP</th>
                        <th>Role</th>
                    </tr>
                </tfoot>
                <tbody>
                    @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name}}</td>
                        @if ($user->email == null)
                        <td>Belum ada email</td>
                        @else
                        <td>{{ $user->email }}</td>
                        @endif
                        <td>{{ $user->phone }}</td>
                        <td>{{ $user->role }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.filter-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();

            const role = this.dataset.role;

            fetch(`/listUser/filter?role=${role}`)
                .then(response => response.json())
                .then(data => {
                    document.querySelector('#dataTable tbody').innerHTML = data.html;
                });
        });
    });
</script>

@endsection