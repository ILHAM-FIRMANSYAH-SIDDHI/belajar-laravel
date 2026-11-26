<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log; 
use Exception;

class BukuApiController extends Controller
{
    // 1. GET /api/buku -> Menampilkan seluruh data buku
    public function index()
    {
        $bukus = Buku::orderBy('id', 'asc')->get();

        return response()->json([
            'status'      => true,
            'pesan'       => 'Daftar katalog buku berhasil diambil',
            'jumlah_data' => $bukus->count(),
            'data'        => $bukus
        ], 200);
    }

    // 2. POST /api/buku -> Menambahkan data buku baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|max:50|unique:bukus,kode_buku',
            'judul_buku' => 'required|string|max:150',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal! Periksa kembali data buku yang dikirim.',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku = Buku::create($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Berhasil menambahkan buku baru via POST /api/buku (201 Created)!',
            'data'   => $buku
        ], 201);
    }

    // 3. GET /api/buku/{id} -> Menampilkan detail 1 buku
    public function show(string $id)
    {
        $buku = Buku::find($id);

        // Skenario 1: Jika buku tidak ditemukan, panggil abort(404)
        if (!$buku) {
            Log::warning("Percobaan akses ID buku tidak terdaftar: {$id}");
            abort(404, "Data buku dengan ID {$id} tidak ditemukan di database perpustakaan.");
        }

        try {
            // Skenario 2: Simulasi pengecekan logika/kondisi data (misal stok tidak boleh minus)
            if ($buku->stok < 0) {
                throw new Exception("Stok buku tidak valid (negatif).");
            }

            return response()->json([
                'status' => true,
                'pesan'  => 'Detail data buku ditemukan',
                'data'   => $buku
            ], 200);

        } catch (\Throwable $e) {
            // Catat error ke file storage/logs/laravel.log
            Log::error("Error pada Buku ID {$id}: " . $e->getMessage(), [
                'file'  => $e->getFile(),
                'baris' => $e->getLine()
            ]);

            return response()->json([
                'status' => false,
                'pesan'  => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ], 400);
        }
    }

    // 4. PUT /api/buku/{id} -> Memperbarui data buku
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Data buku tidak ditemukan!'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_buku'  => 'required|string|max:50|unique:bukus,kode_buku,' . $id,
            'judul_buku' => 'required|string|max:150',
            'penulis'    => 'required|string|max:100',
            'stok'       => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Validasi gagal saat memperbarui data buku!',
                'errors' => $validator->errors()
            ], 422);
        }

        $buku->update($request->only(['kode_buku', 'judul_buku', 'penulis', 'stok']));

        return response()->json([
            'status' => true,
            'pesan'  => 'Data buku berhasil diperbarui!',
            'data'   => $buku
        ], 200);
    }

    // 5. DELETE /api/buku/{id} -> Menghapus data buku
    public function destroy(string $id)
    {
        $buku = Buku::find($id);

        if (!$buku) {
            return response()->json([
                'status' => false,
                'pesan'  => 'Data buku tidak ditemukan!'
            ], 404);
        }

        $buku->delete();

        return response()->json([
            'status' => true,
            'pesan'  => 'Data buku berhasil dihapus dari server API!'
        ], 200);
    }
}