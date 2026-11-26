<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dokumen Resmi Aset Lab</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2 { margin: 0; font-size: 18px; text-transform: uppercase; }
        .kop-surat h4 { margin: 4px 0; font-size: 13px; font-weight: normal; }
        .kop-surat p { margin: 2px 0; font-size: 10px; color: #555; }
        .meta-info { width: 100%; margin-bottom: 15px; }
        .meta-info td { padding: 3px 0; border: none; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 8px; text-align: left; }
        .data-table th { background-color: #1e3799; color: #ffffff; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }
        .ttd-table { width: 100%; margin-top: 40px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; }
        .ruang-ttd { height: 65px; }
    </style>
</head>
<body>
    <div class="kop-surat">
        <h2>Fakultas Ilmu Komputer - Universitas Pamulang</h2>
        <h4>Laporan Resmi Inventaris Aset & Perangkat Lab Komputer</h4>
        <p>Jl. Surya Kencana No. 1, Pamulang, Tangerang Selatan | Email: lab.komputer@unpam.ac.id</p>
    </div>

    <table class="meta-info">
        <tr>
            <td style="width: 20%;"><b>Filter Kategori</b></td>
            <td style="width: 30%;">: {{ $kategori_aktif }}</td>
            <td style="width: 20%;"><b>Tanggal Cetak</b></td>
            <td style="width: 30%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Total Data</b></td>
            <td>: {{ $rekap['jumlah_item'] }} Perangkat</td>
            <td><b>Status Laporan</b></td>
            <td>: Valid (Sistem Laboratorium)</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 15%;">Kode Aset</th>
                <th style="width: 33%;">Nama Perangkat</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 15%;">Lokasi</th>
                <th style="width: 16%;">Harga (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inventori as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item['kode'] }}</td>
                <td>{{ $item['nama'] }}</td>
                <td class="text-center">{{ $item['kategori'] }}</td>
                <td class="text-center">{{ $item['lokasi'] }}</td>
                <td class="text-right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
            </tr>
            @endforeach
            <tr class="total-row" style="background-color: #dff9fb;">
                <td colspan="5" class="text-right">TOTAL NILAI AKUMULASI ASET</td>
                <td class="text-right">Rp {{ number_format($rekap['total_aset'], 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala Laboratorium Komputer</b>
                <div class="ruang-ttd"></div>
                <u><b>( ......................................... )</b></u>
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Penanggung Jawab Aset</b>
                <div class="ruang-ttd"></div>
                <u><b>( ......................................... )</b></u>
            </td>
        </tr>
    </table>
</body>
</html>