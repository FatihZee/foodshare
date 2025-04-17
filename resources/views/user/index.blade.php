<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Data Donasi</title>

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('css/main.css') }}" rel="stylesheet">
</head>

<body>
  <header class="bg-primary text-white py-3">
    <div class="container">
      <h1 class="text-center">Data Donasi</h1>
    </div>
  </header>

  <main class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>List Donasi</h2>
      <a href="{{ route('donasi.create') }}" class="btn btn-primary">Tambah Data Donasi</a>
    </div>

    <div class="card shadow">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead class="table-primary">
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
            <tbody>
             
              @foreach ($donasi as $item)
              <tr>
                <td>{{ $item->donor_name }}</td>
                <td>{{ $item->food_name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>
                  @php
                  $kategoriMakanan = $kategori->where('id', $item->category_id)->first();
                  @endphp
                  {{ $kategoriMakanan ? $kategoriMakanan->name : '-' }}
                </td>
                <td>{{ $item->location }}</td>
                <td>{{ $item->expiration }}</td>
                <td>{{ $item->status }}</td>
                <td>
                  <a href="{{ route('donasi.detail', $item->donor_id) }}" class="btn btn-info btn-sm">View</a>
                  <a href="#" class="btn btn-secondary btn-sm">Detail</a>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <footer class="bg-dark text-white py-3">
    <div class="container text-center">
      <p>&copy; 2025 FoodShare. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Vendor JS Files -->
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>