<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $data['subject'] }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: #ffffff;
            max-width: 600px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
            padding: 30px;
            color: #333;
        }
        h2 {
            color: #e67e22;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        p {
            line-height: 1.6;
            margin: 10px 0;
        }
        .footer {
            margin-top: 30px;
            font-size: 13px;
            color: #888;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>📩 Pesan Baru dari Formulir Kontak</h2>

        <p><strong>Nama Pengirim:</strong><br>{{ $data['nama'] }}</p>

        <p><strong>Email Pengirim:</strong><br>{{ $data['email'] }}</p>

        <p><strong>Subjek:</strong><br>{{ $data['subject'] }}</p>

        <p><strong>Isi Pesan:</strong></p>
        <p style="white-space: pre-line;">{{ $data['pesan'] }}</p>

        <div class="footer">
            Email ini dikirim secara otomatis dari website <strong>Tasty Food</strong>.
        </div>
    </div>
</body>
</html>
