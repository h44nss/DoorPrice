<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemenang Undian</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }

        .content {
            background: white;
            padding: 30px;
            border: 1px solid #ddd;
        }

        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-radius: 0 0 10px 10px;
        }

        .winner-badge {
            background: #ffd700;
            color: #333;
            padding: 10px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: bold;
            margin: 20px 0;
        }

        .btn {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Selamat!</h1>
            <h2>Anda Menjadi Pemenang!</h2>
        </div>

        <div class="content">
            <p>Halo <strong>{{ $winnerName }}</strong>,</p>

            <p>Kami dengan senang hati mengumumkan bahwa Anda telah terpilih sebagai pemenang dalam undian
                <strong>{{ $drawName }}</strong> pada event <strong>{{ $eventName }}</strong>.</p>

            <div class="winner-badge">
                🏆 Pemenang Posisi #{{ $position }}
            </div>

            <h3>Detail Undian:</h3>
            <ul>
                <li><strong>Event:</strong> {{ $eventName }}</li>
                <li><strong>Undian:</strong> {{ $drawName }}</li>
                <li><strong>Posisi:</strong> {{ $position }}</li>
                <li><strong>Waktu Undian:</strong> {{ $drawnAt->format('d F Y, H:i') }} WIB</li>
            </ul>

            <p>Silakan hubungi penyelenggara untuk informasi lebih lanjut mengenai cara pengambilan hadiah.</p>

            <p><strong>Penyelenggara:</strong> {{ $organizerName }}</p>
        </div>

        <div class="footer">
            <p><small>Email ini dikirim otomatis oleh sistem Web Undian Event. Mohon tidak membalas email ini.</small>
            </p>
        </div>
    </div>
</body>

</html>
