<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Konfigurasi untuk Eloquent Database (Tugas RESTful API)
    protected $table = 'mahasiswas';
    
    protected $fillable = [
        'nim',
        'nama',
        'jurusan',
        'ipk',
    ];

// ===============================================
// METHOD TAMBAHAN UNTUK TUGAS / DATA STATIS LAMA
// ===============================================

    private static $data_mahasiswa_statis = [
        [
            'nim' => '231011403546',
            'nama' => 'Ilham Firmansyah Siddhi',
            'prodi' => 'Teknik Informatika',
            'ipk' => 4.00
        ],
        [
            'nim' => '231011401111',
            'nama' => 'Jamaludin',
            'prodi' => 'Teknik Informatika',
            'ipk' => 3.85
        ]
    ];

    public static function ambilSemuaStatis()
    {
        return self::$data_mahasiswa_statis;
    }

    public static function cariBerdasarkanNIMStatis($nim)
    {
        foreach (self::$data_mahasiswa_statis as $mhs) {
            if ($mhs['nim'] === $nim) {
                return $mhs;
            }
        }
        return null; 
    }
}