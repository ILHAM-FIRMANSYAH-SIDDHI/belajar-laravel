<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return "Ini halaman daftar mahasiswa";
    }

    public function detail($nim)
    {
        return "Ini detail mahasiswa dengan NIM: " . $nim;
    }
}
