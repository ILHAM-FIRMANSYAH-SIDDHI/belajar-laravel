<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InventoriController extends Controller
{
    // Data simulasi aset inventori lab komputer
    private function ambilDataInventori($kategori = 'Semua')
    {
        $semua_data = [
            [
                'kode' => 'BRG-001',
                'nama' => 'Laptop ASUS Core i5',
                'kategori' => 'Elektronik',
                'lokasi' => 'Lab Jaringan',
                'harga' => 7500000
            ],
            [
                'kode' => 'BRG-002',
                'nama' => 'Proyektor Epson X400',
                'kategori' => 'Elektronik',
                'lokasi' => 'Lab Multimedia',
                'harga' => 4500000
            ],
            [
                'kode' => 'BRG-003',
                'nama' => 'Switch Cisco 24-Port',
                'kategori' => 'Jaringan',
                'lokasi' => 'Server Room',
                'harga' => 3200000
            ],
            [
                'kode' => 'BRG-004',
                'nama' => 'Meja Komputer Kayu Jati',
                'kategori' => 'Furniture',
                'lokasi' => 'Lab Pemrograman',
                'harga' => 650000
            ],
            [
                'kode' => 'BRG-005',
                'nama' => 'Kursi Ergonomis Lab',
                'kategori' => 'Furniture',
                'lokasi' => 'Lab Pemrograman',
                'harga' => 350000
            ]
        ];

        // Filter berdasarkan kategori
        if ($kategori !== 'Semua') {
            return array_values(array_filter($semua_data, function ($item) use ($kategori) {
                return $item['kategori'] === $kategori;
            }));
        }

        return $semua_data;
    }

    private function hitungTotal($data)
    {
        $total_aset = 0;
        $jumlah_item = count($data);

        foreach ($data as $item) {
            $total_aset += $item['harga'];
        }

        return [
            'jumlah_item' => $jumlah_item,
            'total_aset' => $total_aset
        ];
    }

    // 1. Halaman Utama Inventori
    public function index(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $inventori = $this->ambilDataInventori($kategori);
        $rekap = $this->hitungTotal($inventori);

        return view('inventori_index', [
            'inventori' => $inventori,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap
        ]);
    }

    // 2. Export PDF
    public function exportPdf(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $mode = $request->query('mode', 'download');

        $inventori = $this->ambilDataInventori($kategori);
        $rekap = $this->hitungTotal($inventori);

        $pdf = Pdf::loadView('inventori_pdf', [
            'inventori' => $inventori,
            'kategori_aktif' => $kategori,
            'rekap' => $rekap,
            'tanggal_cetak' => date('d F Y')
        ])->setPaper('a4', 'portrait');

        $nama_file = 'Laporan-Inventori-' . $kategori . '-' . date('Ymd') . '.pdf';

        if ($mode === 'stream') {
            return $pdf->stream($nama_file);
        }

        return $pdf->download($nama_file);
    }

    // 3. Export Excel (CSV UTF-8 BOM)
    public function exportExcel(Request $request)
    {
        $kategori = $request->query('kategori', 'Semua');
        $inventori = $this->ambilDataInventori($kategori);
        $rekap = $this->hitungTotal($inventori);

        $nama_file = 'Laporan-Inventori-' . $kategori . '-' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$nama_file\"",
        ];

        return response()->streamDownload(function () use ($inventori, $rekap) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            // Header Kolom CSV (gunakan titik koma ';' untuk Excel Indonesia)
            fputcsv($handle, ['No', 'Kode Aset', 'Nama Perangkat', 'Kategori', 'Lokasi', 'Harga (Rp)'], ';');

            $no = 1;
            foreach ($inventori as $row) {
                fputcsv($handle, [
                    $no++,
                    $row['kode'],
                    $row['nama'],
                    $row['kategori'],
                    $row['lokasi'],
                    $row['harga']
                ], ';');
            }

            fputcsv($handle, [], ';');
            fputcsv($handle, ['', '', '', 'TOTAL ASET', '', $rekap['total_aset']], ';');

            fclose($handle);
        }, $nama_file, $headers);
    }
}