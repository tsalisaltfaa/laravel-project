<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Mahasiswa</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #dff6f0, #e8e1f5);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .card {
            background: white;
            width: 400px;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.12);
            text-align: center;
        }

        .profile-icon {
            width: 90px;
            height: 90px;
            background: #395b64;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 36px;
            font-weight: bold;
            margin: 0 auto 20px;
        }

        h1 {
            color: #2c3333;
            margin-bottom: 25px;
            font-size: 28px;
        }

        .info {
            text-align: left;
        }

        .info-item {
            background: #f5fafa;
            padding: 13px 16px;
            margin-bottom: 12px;
            border-radius: 10px;
            border-left: 4px solid #395b64;
        }

        .label {
            font-size: 13px;
            color: #777;
            margin-bottom: 4px;
        }

        .value {
            font-size: 16px;
            font-weight: bold;
            color: #2c3333;
        }

        .footer {
            margin-top: 25px;
            font-size: 13px;
            color: #888;
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="profile-icon">
            T
        </div>

        <h1>Profile Mahasiswa</h1>

        <div class="info">

            <div class="info-item">
                <div class="label">Nama</div>
                <div class="value">Tsalisa Latifa</div>
            </div>

            <div class="info-item">
                <div class="label">NIM</div>
                <div class="value">707082400128</div>
            </div>

            <div class="info-item">
                <div class="label">Kelas</div>
                <div class="value">TRM 48-03</div>
            </div>

        </div>

        <div class="footer">
            Digital Creative Multimedia ✦
        </div>

    </div>

</body>
</html>