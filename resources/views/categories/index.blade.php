<!-- resources/views/categories/index.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Kategori Makanan</title>
</head>
<body>
    <h1>Daftar Kategori Makanan</h1>

    @if ($categories->count())
        <ul>
            @foreach ($categories as $category)
                <li>{{ $category->name }}</li>
            @endforeach
        </ul>
    @else
        <p>Tidak ada kategori tersedia.</p>
    @endif

    <a href="{{ route('categories.create') }}">+ Tambah Kategori</a>
</body>
</html>
