<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\JadwalBimbingan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class JadwalBimbinganController extends Controller
{
    public function index()
    {
        $jadwals = JadwalBimbingan::with('mahasiswa')
            ->where('dosen_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->orderBy('jam', 'desc')
            ->get();

        return view('dosen.jadwal_bimbingan.index', compact('jadwals'));
    }

    public function create()
    {
        /**
         * Ambil mahasiswa bimbingan dosen.
         * Asumsi data penugasan ada di tabel pengajuan_kps:
         * - mahasiswa_id
         * - dosen_pembimbing_id
         */
        $mahasiswas = User::whereIn('id', function ($query) {
                $query->select('mahasiswa_id')
                    ->from('pengajuan_kps')
                    ->where('dosen_pembimbing_id', Auth::id());
            })
            ->orderBy('name')
            ->get();

        return view('dosen.jadwal_bimbingan.create', compact('mahasiswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => [
                'required',
                'exists:users,id',
                Rule::exists('pengajuan_kps', 'mahasiswa_id')
                    ->where(function ($query) {
                        $query->where('dosen_pembimbing_id', Auth::id());
                    }),
            ],
            'tanggal' => ['required', 'date'],
            'jam' => ['required'],
            'tempat' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ], [
            'mahasiswa_id.exists' => 'Mahasiswa tidak valid.',
        ]);

        JadwalBimbingan::create([
            'dosen_id' => Auth::id(),
            'mahasiswa_id' => $request->mahasiswa_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'tempat' => $request->tempat,
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('dosen.jadwal-bimbingan.index')
            ->with('success', 'Jadwal bimbingan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jadwal = JadwalBimbingan::where('dosen_id', Auth::id())->findOrFail($id);

        $mahasiswas = User::whereIn('id', function ($query) {
                $query->select('mahasiswa_id')
                    ->from('pengajuan_kps')
                    ->where('dosen_pembimbing_id', Auth::id());
            })
            ->orderBy('name')
            ->get();

        return view('dosen.jadwal_bimbingan.edit', compact('jadwal', 'mahasiswas'));
    }

    public function update(Request $request, $id)
    {
        $jadwal = JadwalBimbingan::where('dosen_id', Auth::id())->findOrFail($id);

        $request->validate([
            'mahasiswa_id' => [
                'required',
                'exists:users,id',
                Rule::exists('pengajuan_kps', 'mahasiswa_id')
                    ->where(function ($query) {
                        $query->where('dosen_pembimbing_id', Auth::id());
                    }),
            ],
            'tanggal' => ['required', 'date'],
            'jam' => ['required'],
            'tempat' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string'],
        ]);

        $jadwal->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam,
            'tempat' => $request->tempat,
            'catatan' => $request->catatan,
        ]);

        return redirect()
            ->route('dosen.jadwal-bimbingan.index')
            ->with('success', 'Jadwal bimbingan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = JadwalBimbingan::where('dosen_id', Auth::id())->findOrFail($id);
        $jadwal->delete();

        return redirect()
            ->route('dosen.jadwal-bimbingan.index')
            ->with('success', 'Jadwal bimbingan berhasil dihapus.');
    }
}