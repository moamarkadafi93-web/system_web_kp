<?php

namespace App\Http\Controllers;

use App\Models\JadwalBimbingan;
use App\Models\PengajuanKp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenJadwalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $jadwal = JadwalBimbingan::with('mahasiswa')
            ->where('dosen_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->get();

        // ambil mahasiswa bimbingan dari pengajuan KP
        $mahasiswaList = PengajuanKp::with('mahasiswa')
            ->where('dosen_pembimbing_id', $user->id)
            ->where('status', 'disetujui_kaprodi')
            ->get();

        return view('dosen_pembimbing.jadwal', compact('jadwal', 'mahasiswaList'));
    }

    public function create()
    {
        $user = Auth::user();

        $mahasiswaList = PengajuanKp::with('mahasiswa')
            ->where('dosen_pembimbing_id', $user->id)
            ->where('status', 'disetujui_kaprodi')
            ->get();

        return view('dosen_pembimbing.jadwal_create', compact('mahasiswaList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam' => 'required',
            'tempat' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        JadwalBimbingan::create([
            'dosen_id' => Auth::id(),
            'mahasiswa_id' => $request->mahasiswa_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'tempat' => $request->tempat,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('dosen_pembimbing.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan');
    }
}