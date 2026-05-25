<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>QR Code PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            text-align: center;
            padding: 40px;
        }

        h1 {
            font-size: 26px;
            margin-bottom: 10px;
        }

        p {
            font-size: 14px;
            color: #444;
            word-break: break-all;
        }

        .qr-box {
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ddd;
            display: inline-block;
        }

        img {
            width: 300px;
            height: 300px;
        }
    </style>
</head>
<body>
    <h1>QRify QR Code</h1>
    <p>Scan this QR code to open the link</p>

    <div class="qr-box">
        <img src="{{ $dataUri }}" alt="QR Code">
    </div>

    <p>{{ $url }}</p>
</body>
</html>
