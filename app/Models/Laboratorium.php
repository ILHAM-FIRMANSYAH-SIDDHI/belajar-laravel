<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laboratorium extends Model
{
    // Data statis ruang laboratorium komputer
    private static $daftar_lab = [
        [
            'kode'             => 'LAB-01',
            'nama_lab'         => 'Lab Pemrograman Dasar',
            'penanggung_jawab' => 'Septa, S.Kom., M.Kom.',
            'kapasitas_pc'     => 35,
            'status'           => 'Tersedia',
            'fasilitas'        => 'PC Core i5, RAM 16GB, Proyektor Epson, AC Daikin'
        ],
        [
            'kode'             => 'LAB-02',
            'nama_lab'         => 'Lab Jaringan Komputer',
            'penanggung_jawab' => 'Rina Wijaya, S.Kom., M.T.',
            'kapasitas_pc'     => 30,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => 'Router Cisco, Switch Managed, Rack Server, Patch Panel'
        ],
        [
            'kode'             => 'LAB-03',
            'nama_lab'         => 'Lab Multimedia & Game Tech',
            'penanggung_jawab' => 'Dr. Budi Santoso, M.Kom.',
            'kapasitas_pc'     => 25,
            'status'           => 'Tersedia',
            'fasilitas'        => 'PC RTX 4060, Dual Monitor, VR Headset, Sound System'
        ],
        [
            'kode'             => 'LAB-04',
            'nama_lab'         => 'Lab Kecerdasan Buatan & Data Science',
            'penanggung_jawab' => 'Ilham Firmansyah Siddhi, S.Kom., M.Kom.',
            'kapasitas_pc'     => 30,
            'status'           => 'Tersedia',
            'fasilitas'        => 'Server GPU Cluster, RAM 64GB, High-Speed Internet'
        ],
        [
            'kode'             => 'LAB-05',
            'nama_lab'         => 'Lab Basis Data & Sistem Terdistribusi',
            'penanggung_jawab' => 'Ahmad Fauzi, S.Kom., M.Cs.',
            'kapasitas_pc'     => 32,
            'status'           => 'Sedang Maintenance',
            'fasilitas'        => 'Server Oracle, UPS Central, AC Standing, Smart TV'
        ]
    ];

    // Method 1: Mengembalikan seluruh data lab
    public static function ambilSemuaLab()
    {
        return self::$daftar_lab;
    }

    // Method 2: Mencari satu data lab spesifik berdasarkan kode
    public static function cariKodeLab($kode)
    {
        foreach (self::$daftar_lab as $lab) {
            if (strtoupper($lab['kode']) === strtoupper($kode)) {
                return $lab;
            }
        }
        return null;
    }

    // Method 3: Memfilter daftar lab berdasarkan statusnya (Tersedia / Maintenance)
    public static function filterBerdasarkanStatus($status)
    {
        $hasil = [];
        foreach (self::$daftar_lab as $lab) {
            if (strcasecmp($lab['status'], $status) === 0) {
                $hasil[] = $lab;
            }
        }
        return $hasil;
    }
}
