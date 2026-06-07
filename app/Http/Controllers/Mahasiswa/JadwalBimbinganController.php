<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalBimbingan;
use Illuminate\Support\Facades\Auth;

class JadwalBimbinganController extends Controller
{
    public function index()
    {
        $jadwals = JadwalBimbingan::with('dosen')
            ->where('mahasiswa_id', Auth::id())
            ->orderBy('tanggal', 'asc')
            ->orderBy('jam', 'asc')
            ->get();

        return view('mahasiswa.jadwal_bimbingan.index', compact('jadwals'));
    }
}