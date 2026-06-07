<?php

namespace App\Http\Controllers;

use App\Models\PengajuanKp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DosenBimbinganController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'dosen_pembimbing') {
            abort(403, 'Akses ditolak.');
        }

        $bimbingan = PengajuanKp::with(['mahasiswa', 'dosenPembimbing'])
            ->where('dosen_pembimbing_id', $user->id)
            ->where('status', 'disetujui_kaprodi')
            ->latest()
            ->get();

        return view('dosen_pembimbing.bimbingan.index', compact('bimbingan'));
    }

    public function show($id)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'dosen_pembimbing') {
            abort(403, 'Akses ditolak.');
        }

        $data = PengajuanKp::with(['mahasiswa', 'dosenPembimbing'])
            ->where('dosen_pembimbing_id', $user->id)
            ->where('status', 'disetujui_kaprodi')
            ->findOrFail($id);

        return view('dosen_pembimbing.bimbingan.show', compact('data'));
    }

    public function logbook($id)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'dosen_pembimbing') {
            abort(403, 'Akses ditolak.');
        }

        $data = PengajuanKp::with([
                'mahasiswa',
                'dosenPembimbing',
                'logbooks' => function ($query) {
                    $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc');
                }
            ])
            ->where('dosen_pembimbing_id', $user->id)
            ->where('status', 'disetujui_kaprodi')
            ->findOrFail($id);

        return view('dosen_pembimbing.bimbingan.logbook', compact('data'));
    }

    public function penilaian($id)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'dosen_pembimbing') {
            abort(403, 'Akses ditolak.');
        }

        $data = PengajuanKp::with(['mahasiswa', 'dosenPembimbing'])
            ->where('dosen_pembimbing_id', $user->id)
            ->where('status', 'disetujui_kaprodi')
            ->findOrFail($id);

        return view('dosen_pembimbing.bimbingan.penilaian', compact('data'));
    }

    public function simpanPenilaian(Request $request, $id)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'dosen_pembimbing') {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'nilai_angka' => 'required|integer|min:0|max:100',
            'catatan_dosen' => 'nullable|string',
        ], [
            'nilai_angka.required' => 'Nilai angka wajib diisi.',
            'nilai_angka.integer' => 'Nilai angka harus berupa angka.',
            'nilai_angka.min' => 'Nilai minimal 0.',
            'nilai_angka.max' => 'Nilai maksimal 100.',
        ]);

        $data = PengajuanKp::where('dosen_pembimbing_id', $user->id)
            ->where('status', 'disetujui_kaprodi')
            ->findOrFail($id);

        $nilaiAngka = (int) $request->nilai_angka;

        if ($nilaiAngka >= 85) {
            $nilaiHuruf = 'A';
        } elseif ($nilaiAngka >= 75) {
            $nilaiHuruf = 'B';
        } elseif ($nilaiAngka >= 65) {
            $nilaiHuruf = 'C';
        } elseif ($nilaiAngka >= 50) {
            $nilaiHuruf = 'D';
        } else {
            $nilaiHuruf = 'E';
        }

        $data->update([
            'nilai_angka' => $nilaiAngka,
            'nilai_huruf' => $nilaiHuruf,
            'catatan_dosen' => $request->catatan_dosen,
        ]);

        return redirect()
            ->route('dosen_pembimbing.bimbingan.penilaian', $data->id)
            ->with('success', 'Penilaian berhasil disimpan.');
    }
}