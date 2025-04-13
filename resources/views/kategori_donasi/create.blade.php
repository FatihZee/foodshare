<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori Donasi</title>
</head>
<body>
    <h1>Tambah Kategori Donasi</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <form action="{{ url('/kategori-donasi/store') }}" method="POST">
        @csrf
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" required>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>
