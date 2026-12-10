<?php

use Illuminate\Support\Facades\Route;

// 1. WAJIB mengimpor lokasi class Controller di bagian atas file!
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\InventoriController;
use App\Http\Controllers\KeamananController;

// 2. Route untuk Mahasiswa Controller
Route::get('/controller/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/controller/mahasiswa/{nim}', [MahasiswaController::class, 'detail']);

// 3. Route untuk Mata Kuliah Controller (Sesuai Modul yang Latihan)
Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

// 4. Pengaturan Routing Group untuk Laboratorium (Sesuai Modul yang Tugas)
Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
});

// 5. Pengaturan Routing Group untuk Nilai Akademik (Pertemuan 16)
Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

// 6. Pengaturan Routing Group untuk Sistem Portal Akademik Multi-Role (Latihan Pertemuan 14)
Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');
    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

// 7. Pengaturan Routing Group untuk Portal E-Perpustakaan Kampus (Tugas Pertemuan 14)
Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'tampilRegister']);
    Route::post('/register', [PerpusAuthController::class, 'prosesRegister']);
    Route::get('/login', [PerpusAuthController::class, 'tampilLogin'])->name('login');
    Route::post('/login', [PerpusAuthController::class, 'prosesLogin']);
    // Route yang wajib login
    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);
        // Khusus Pustakawan
        Route::get('/kelola-buku', function () {
            return "<h1>Panel Kelola Buku Perpustakaan</h1><p>Halo Pustakawan! Anda memiliki akses penuh untuk menambah, mengedit, atau menghapus data buku.</p><a href='/perpus/dashboard'>&laquo; Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');
        // Khusus Anggota
        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1><p>Silakan pilih buku katalog perpustakaan yang ingin Anda pinjam minggu ini.</p><a href='/perpus/dashboard'>&laquo; Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});

// 8. Pengaturan Routing Group untuk RESTful (Latihan Pertemuan 15)
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// 9. Pengaturan Routing Group untuk RESTful (Tugas Pertemuan 15) 
Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

// 9. Pengaturan Routing Group untuk Modul Laporan Kas & transaksi himpunan mahasiswa
//    [filter, print, export pdf & excel] (Latihan Pertemuan 17)
Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

// 10. Pengaturan Routing Group untuk Aplikasi Inventori Perangkat
//     & Aset Lab Komputer (Tugas Pertemuan 17)
Route::prefix('inventori')->group(function () {
    Route::get('/', [InventoriController::class, 'index']);
    Route::get('/pdf', [InventoriController::class, 'exportPdf']);
    Route::get('/excel', [InventoriController::class, 'exportExcel']);
});

// 11. Pengaturan Routing Grup untuk GIT (Praktik 2 Pertemuan 18)
Route::get('/tentang', function () {
    return "Portal Akademik Versi 1.1";
});

// 12. Pengaturan Routing Grup untuk GIT (Praktik 3 Pertemuan 18)
Route::get('/profil', function () {
    return "Halaman Profil Mahasiswa";
});

// 13. Pengaturan Routing Grup untuk 
// Alur kerja GIT pada proyek belajar-laravel (Proyek Mini Terpadu Pertemuan 18)
Route::get('/kontak', function () {
    return view('kontak');
});

// 14. Pengaturan Routing Grup untuk Laboratorium Uji Keamanan Web (Latihan Pertemuan 19)
Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/salam', function () {
    return "Selamat Pagi! Saya sedang belajar Framework Laravel.";
});

Route::get('/info-kampus', function () {
    return "<h1>Portal Akademik Kampus</h1><p>Selamat datang di sistem informasi terpadu.</p>";
});

Route::get('/mahasiswa/{nama}', function ($nama) {
    return "Halo, ini adalah halaman profil mahasiswa bernama: <b>" . $nama . "</b>";
});

Route::get('/nilai/{matkul}/{skor}', function ($matkul, $skor) {
    return "Mata Kuliah: <b>" . $matkul . "</b> <br> Nilai Akhir: <b>" . $skor . "</b>";
});

Route::get('/katalog/{kategori?}', function ($kategori = 'Semua Kategori Barang') {
    return "Menampilkan daftar produk untuk kategori: <b>" . $kategori . "</b>";
});

Route::get('/cek-nim/{nim}', function ($nim) {
    return "NIM Mahasiswa valid: " . $nim;
})->where('nim', '[0-9]+');

Route::get('/biodata', function () {
    return view('biodata', [
        'nim'      => '231011403546',
        'nama'     => 'ILHAM FIRMANSYAH SIDDHI',
        'prodi'    => 'Teknik Informatika',
        'semester' => 7
    ]);
});

Route::prefix('admin')->group(function () {
    Route::get('/dosen', function () {
        return "Halaman Manajemen Data Dosen (Panel Admin)";
    });
    Route::get('/jadwal', function () {
        return "Halaman Pengaturan Jadwal Kuliah (Panel Admin)";
    });
});

Route::prefix('perpustakaan')->group(function () {
    Route::get('/', function () {
        return view('perpus_beranda', [
            'nama_perpus' => 'Perpustakaan Digital Universitas',
            'alamat'      => 'Gedung Rektorat Lantai 2'
        ]);
    });
    Route::get('/koleksi', function () {
        return view('perpus_koleksi');
    });
    Route::get('/buku/{judul}', function ($judul) {
        $judul_rapi = str_replace('-', ' ', $judul);
        return "<h2>Detail Informasi Buku</h2>
                <p>Judul Buku yang Anda pilih: <b>" . $judul_rapi . "</b></p>
                <p>Status Ketersediaan: <span style='color:green;'>Tersedia di Rak A2</span></p>
                <a href='" . url('/perpustakaan/koleksi') . "'>&laquo; Kembali ke Koleksi Buku</a>";
    });
});

Route::prefix('klinik')->group(function () {
    Route::get('/', function () {
        return view('klinik_utama', [
            'nama_klinik'        => 'Klinik Kesehatan Kampus Universitas Pamulang',
            'jam_operasional'    => 'Jam 07.00 hingga 15.00',
            'nama_kepala_klinik' => 'DR. Ilham Firmansyah Siddhi, S.Kom., M.Kom'
        ]);
    });

    Route::get('/layanan', function () {
        return view('klinik_layanan');
    });

    Route::get('/poli/{nama_poli?}', function ($nama_poli = null) {
        if ($nama_poli) {
            $nama_poli_rapi = str_replace('-', ' ', $nama_poli);
            return "Anda sedang melihat jadwal dan layanan untuk: Poli " . $nama_poli_rapi;
        } else {
            return "Anda sedang melihat jadwal dan layanan untuk: Poli Umum";
        }
    });

    Route::get('/antrean/{nomor}', function ($nomor) {
        return "Nomor Antrean Anda adalah: " . $nomor . ". Silakan menunggu panggilan di ruang tunggu.";
    })->where('nomor', '[0-9]+');

    Route::get('/kontak', function () {
        return "<h2>Kontak Darurat Klinik</h2>
                <p><b>Nomor Telepon Ambulans Kampus:</b> (021) 7412567</p>
                <p><b>Alamat Email Klinik:</b> klinik@unpam.ac.id</p>
                <br>
                <a href='" . url('/klinik') . "'>&laquo; Kembali ke Halaman Utama</a>";
    });
});

Route::fallback(function () {
    return "<h2 style='color:red; text-align:center; margin-top:50px;'>
              Maaf, halaman yang Anda cari tidak ditemukan (404). <br>
              <a href='/'>Kembali ke Halaman Utama</a>
            </h2>";
});
