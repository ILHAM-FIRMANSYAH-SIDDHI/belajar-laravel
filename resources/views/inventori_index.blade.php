<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Inventori Lab Komputer</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f6f9; padding: 30px; color: #333; }
        .container { max-width: 960px; margin: auto; background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #1e3799; border-bottom: 3px solid #4a69bd; padding-bottom: 10px; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 20px; background: #f8f9fa; padding: 15px; border-radius: 8px; border: 1px solid #e9ecef; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; }
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; }
        .btn-filter { background: #1e3799; }
        .btn-pdf { background: #b71540; }
        .btn-preview { background: #e58e26; }
        .btn-excel { background: #079992; }
        .btn-print { background: #38ada8; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 11px 12px; border: 1px solid #ddd; text-align: left; }
        th { background: #1e3799; color: white; }
        .text-right { text-align: right; }
        .badge { padding: 4px 9px; border-radius: 10px; color: white; font-size: 12px; font-weight: bold; }
        .bg-elektronik { background: #3867d6; }
        .bg-jaringan { background: #8854d0; }
        .bg-furniture { background: #fa8231; }
        .summary-box { margin-top: 20px; padding: 15px; background: #e8f4fd; border-left: 5px solid #1e3799; border-radius: 5px; line-height: 1.8; }

        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Inventori Aset Perangkat Lab Komputer (Kategori: {{ $kategori_aktif }})</h2>

        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/inventori') }}">
                <label><b>Filter Kategori:</b></label>
                <select name="kategori">
                    <option value="Semua" {{ $kategori_aktif == 'Semua' ? 'selected' : '' }}>Semua Kategori</option>
                    <option value="Elektronik" {{ $kategori_aktif == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                    <option value="Jaringan" {{ $kategori_aktif == 'Jaringan' ? 'selected' : '' }}>Jaringan</option>
                    <option value="Furniture" {{ $kategori_aktif == 'Furniture' ? 'selected' : '' }}>Furniture</option>
                </select>
                <button type="submit" class="btn btn-filter">Terapkan Filter</button>
            </form>

            <div>
                <a href="{{ url('/inventori/pdf?kategori=' . $kategori_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/inventori/pdf?kategori=' . $kategori_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/inventori/excel?kategori=' . $kategori_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Aset</th>
                    <th>Nama Perangkat</th>
                    <th>Kategori</th>
                    <th>Lokasi Ruangan</th>
                    <th class="text-right">Harga (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($inventori as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $item['kode'] }}</b></td>
                    <td>{{ $item['nama'] }}</td>
                    <td>
                        @if ($item['kategori'] === 'Elektronik')
                            <span class="badge bg-elektronik">Elektronik</span>
                        @elseif ($item['kategori'] === 'Jaringan')
                            <span class="badge bg-jaringan">Jaringan</span>
                        @else
                            <span class="badge bg-furniture">Furniture</span>
                        @endif
                    </td>
                    <td>{{ $item['lokasi'] }}</td>
                    <td class="text-right">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="summary-box">
            <b>Total Jenis Perangkat:</b> {{ $rekap['jumlah_item'] }} Item <br>
            <b>Akumulasi Nilai Aset:</b> <span style="font-size: 16px; color: #1e3799;"><b>Rp {{ number_format($rekap['total_aset'], 0, ',', '.') }}</b></span>
        </div>
    </div>
</body>
</html>