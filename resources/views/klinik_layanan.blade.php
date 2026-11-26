<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Layanan Klinik Universitas Pamulang</title>
</head>

<body style="font-family: sans-serif; padding: 20px;">
    <nav style="background: #ffff00; padding: 12px; border-radius: 5px;">
        <a href="{{ url('/klinik') }}" style="color: black; margin-right: 15px; text-decoration: none;"> Beranda</a>
        <a href="{{ url('/klinik/layanan') }}" style="color: black; margin-right: 15px; text-decoration: none;"> Layanan</a>
        <a href="{{ url('/klinik/kontak') }}" style="color: black; text-decoration: none;"> Kontak</a>
    </nav>

    <h2>Daftar Poli yang tersedia pada klinik Universitas Pamulang</h2>
    <p>Klik pada nama poli untuk melihat halaman detail melalui Parameter Route:</p>
    <ul>
        <li><a href="{{ url('/klinik/poli/Umum') }}">Poli Umum</a></li>
        <li><a href="{{ url('/klinik/poli/Gigi') }}">Poli Gigi</a></li>
        <li><a href="{{ url('/klinik/poli/Konseling-Mahasiswa') }}">Poli Konseling Mahasiswa</a></li>
    </ul>
</body>

</html>