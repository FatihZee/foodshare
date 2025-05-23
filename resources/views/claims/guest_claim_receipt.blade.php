<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Klaim Makanan</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f9f9f9;
            padding: 30px;
            max-width: 600px;
            margin: auto;
            color: #333;
        }

        .invoice-box {
            background: #fff;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            padding: 30px;
            border-radius: 10px;
        }

        .header {
            background-color: #002f5f;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }

        .header h2 {
            margin: 0;
            font-size: 22px;
        }

        .info {
            margin-top: 20px;
            font-size: 15px;
        }

        .info p {
            margin: 8px 0;
        }

        .section-title {
            font-weight: bold;
            margin-top: 25px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
            color: #002f5f;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <h2>Klaim Makanan Berhasil</h2>
        </div>

        <div class="info">
            <p><strong>Tanggal & Waktu Klaim:</strong><br> {{ $claimTime->timezone('Asia/Jakarta')->format('d-m-Y H:i') }}</p>

            <p><strong>Nama Guest:</strong><br> {{ $guestName }}</p>
            <p><strong>Nomor Antrian:</strong><br> #{{ $queueNumber }}</p>

            <p class="section-title">Detail Makanan</p>
            <p><strong>Nama Makanan:</strong><br> {{ $donation->food_name }}</p>
            <p><strong>Lokasi:</strong><br> {{ $donation->location }}</p>
            <p><strong>Maps:</strong><br> {{ $donation->maps }}</p>
        </div>

        <div class="footer">
            Terima kasih telah mengklaim makanan.<br>
            Semoga bermanfaat
        </div>
    </div>
</body>
</html>
