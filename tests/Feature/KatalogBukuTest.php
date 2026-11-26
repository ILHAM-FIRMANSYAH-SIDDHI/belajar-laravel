<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Buku;
use Illuminate\Foundation\Testing\RefreshDatabase; // <-- 1. Import trait ini

class KatalogBukuTest extends TestCase
{
    use RefreshDatabase; // <-- 2. Aktifkan trait di dalam class test

    // 1. Uji Skenario Normal (Positive Test)
    public function test_halaman_web_client_katalog_buku_dapat_diakses(): void
    {
        $response = $this->get('/perpus/katalog-api');
        $response->assertStatus(200);
        $response->assertSee('Portal Katalog Buku E-Perpustakaan API');
    }

    // 2. Uji Skenario Endpoint API Mengembalikan Data (JSON Test)
    public function test_endpoint_api_buku_mengembalikan_json_dengan_sukses(): void
    {
        // Karena database kosong saat testing, kita buat data dummy dulu secara otomatis
        Buku::create([
            'kode_buku' => 'KB-99',
            'judul_buku' => 'Buku Dummy Test',
            'penulis' => 'Tester',
            'stok' => 10
        ]);

        $response = $this->getJson('/api/buku');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'pesan',
            'data'
        ]);
    }

    // 2.1 Uji Skenario Detail 1 Buku yang Valid
    public function test_endpoint_detail_buku_berdasarkan_id_berhasil(): void
    {
        // Masukkan data dummy agar ID 1 tersedia saat test
        $buku = Buku::create([
            'kode_buku' => 'KB-01',
            'judul_buku' => 'Pemrograman Web 2',
            'penulis' => 'SEPTA S.Kom., M.Kom.',
            'stok' => 34
        ]);

        $response = $this->getJson('/api/buku/' . $buku->id);
        $response->assertStatus(200);
        $response->assertSee('Pemrograman Web 2');
    }

    // 3. Uji Skenario Data Tidak Ditemukan (Negative Test / 404)
    public function test_akses_id_buku_tidak_terdaftar_menampilkan_error_404(): void
    {
        $response = $this->get('/api/buku/999999');
        $response->assertStatus(404);
    }
}