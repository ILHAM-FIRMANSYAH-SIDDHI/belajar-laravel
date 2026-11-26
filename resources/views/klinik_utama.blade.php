<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Prototipe Sistem Informasi Klinik Kesehatan Kampus</title>
</head>

<body style="font-family: sans-serif; padding: 20px;">
    <nav style="background: #ffff00; padding: 12px; border-radius: 5px;">
        <a href="{{ url('/klinik') }}" style="color: black; margin-right: 15px; text-decoration: none;"> Beranda</a>
        <a href="{{ url('/klinik/layanan') }}" style="color: black; margin-right: 15px; text-decoration: none;"> Layanan</a>
        <a href="{{ url('/klinik/kontak') }}" style="color: black; text-decoration: none;"> Kontak</a>
    </nav>

    <h1>Selamat Datang di {{ $nama_klinik }}</h1>
    <p>Jam operasional kami: {{ $jam_operasional }}</p>
    <p>Kepala Klinik: {{ $nama_kepala_klinik }}</p>
    <p>Silakan klik menu <b>Layanan</b> di atas untuk melihat daftar poli yang tersedia.</p>
</body>

</html>