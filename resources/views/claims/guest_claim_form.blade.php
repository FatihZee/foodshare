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
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: var(--accent-color);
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

        <p><strong>Nama Makanan:</strong> {{ $donation->food_name }}</p>
        <p><strong>Jumlah Tersisa:</strong> {{ $donation->quantity }}</p>
        <p><strong>Lokasi:</strong> {{ $donation->location }}</p>
        <p><strong>Kadaluwarsa:</strong> {{ $donation->expiration }}</p>
        <p><strong>Nomor Antrian Anda:</strong> {{ $queueNumber }}</p>

        <form action="{{ route('claims.guest.store', $donation->id) }}" method="POST">
            @csrf
            <button type="submit" class="btn">Klaim Sekarang</button>
        </form>
    </div>
</body>
</html>
