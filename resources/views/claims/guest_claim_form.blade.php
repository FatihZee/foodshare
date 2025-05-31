<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Klaim Makanan</title>
    <style>
        :root {
            --primary-color: #1e3a8a;
            --accent-color: #2563eb;
            --bg-color: #f9fafb;
            --text-color: #1f2937;
            --error-bg: #fee2e2;
            --error-border: #f87171;
            --secondary-color: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            padding: 40px 20px;
            margin: 0;
        }

        .container {
            background-color: white;
            max-width: 500px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            border-top: 6px solid var(--primary-color);
        }

        h2 {
            color: var(--primary-color);
            margin-bottom: 24px;
            text-align: center;
        }

        p {
            margin: 12px 0;
            font-size: 15px;
        }

        strong {
            display: inline-block;
            min-width: 150px;
            font-weight: 600;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            color: white;
            text-align: center;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--accent-color);
        }

        .btn-secondary {
            background-color: var(--secondary-color);
            margin-top: 10px;
        }

        .btn-secondary:hover {
            background-color: #4b5563; /* darker gray */
        }

        .alert {
            background-color: var(--error-bg);
            color: var(--error-border);
            padding: 12px 16px;
            margin-bottom: 20px;
            border-left: 5px solid var(--error-border);
            border-radius: 6px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px;
            }

            strong {
                min-width: 120px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Form Klaim Makanan</h2>

        @if(session('error'))
            <div class="alert">
                {{ session('error') }}
            </div>
        @endif

        <p><strong>Nama Makanan:</strong> {{ $donation->food_name }}</p>
        <p><strong>Jumlah Tersisa:</strong> {{ $donation->quantity }}</p>
        <p><strong>Lokasi:</strong> {{ $donation->location }}</p>
        <p><strong>Kadaluwarsa:</strong> {{ \Carbon\Carbon::parse($donation->expiration)->format('d-m-Y') }}</p>
        <p><strong>Nomor Antrian Anda:</strong> {{ $queueNumber }}</p>

        <form action="{{ route('claims.guest.store', $donation->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">Klaim Sekarang</button>
        </form>

        <a href="{{ route('landingpage.index') }}" class="btn btn-secondary">Kembali ke Beranda</a>
    </div>
</body>
</html>
