<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <title>Halaman About</title>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary py-0">
        <div class="container">

            <a class="navbar-brand fs-6" href="/">
                Belajar Laravel 12
            </a>

            <div class="navbar-nav ms-auto flex-row">
                <a class="nav-link" href="/">Beranda</a>
                <a class="nav-link active" href="/about">Tentang Kami</a>
                <a class="nav-link" href="/contact">Kontak</a>
                <a class="nav-link" href="#">Produk Kami</a>
            </div>

        </div>
    </nav>

    <!-- KONTEN ABOUT -->
    <div class="container mt-3">

        <h1 class="fs-3 fw-bold mb-0">
            Selamat datang!!
        </h1>

        <h2 class="fs-3 fw-bold mb-0">
            Perkenalkan saya {{ $nama }}, dari kelas {{ $kelas }} dengan nim
            {{ $nim }}
        </h2>

    </div>

</body>
</html>