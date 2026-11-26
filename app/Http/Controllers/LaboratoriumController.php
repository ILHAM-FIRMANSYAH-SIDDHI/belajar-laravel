<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laboratorium;

class LaboratoriumController extends Controller
{
    // Fungsi 1: Menampilkan seluruh data lab dan menghitung total unit PC
    public function index()
    {
        $data_lab = Laboratorium::ambilSemuaLab();

        $total_pc = 0;
        foreach ($data_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul'     => 'Direktori & Inventaris Laboratorium Komputer',
            'data_lab'  => $data_lab,
            'total_pc'  => $total_pc,
            'filter_aktif' => 'Semua'
        ]);
    }

    // Fungsi 2: Menampilkan detail satu laboratorium berdasarkan kode (abort 404 jika tidak ada)
    public function detail($kode)
    {
        $lab = Laboratorium::cariKodeLab($kode);

        if (!$lab) {
            abort(404, 'Data Laboratorium dengan kode tersebut tidak ditemukan.');
        }

        return view('lab_detail', [
            'lab' => $lab
        ]);
    }

    // Fungsi 3: Memfilter data laboratorium berdasarkan status dari parameter URL
    public function statusLab($status = 'Tersedia')
    {
        $data_lab = Laboratorium::filterBerdasarkanStatus($status);

        $total_pc = 0;
        foreach ($data_lab as $lab) {
            $total_pc += $lab['kapasitas_pc'];
        }

        return view('lab_index', [
            'judul'     => 'Direktori Laboratorium - Status: ' . $status,
            'data_lab'  => $data_lab,
            'total_pc'  => $total_pc,
            'filter_aktif' => $status
        ]);
    }
}
