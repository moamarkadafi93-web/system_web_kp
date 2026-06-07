<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MahasiswaProfile;
use App\Models\PengajuanKp;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = MahasiswaProfile::with('user')->latest()->get();

        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'nim' => 'required|unique:mahasiswa_profiles,nim',
            'prodi' => 'required',
            'angkatan' => 'required',
        ]);

        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'mahasiswa',
        ]);

        MahasiswaProfile::create([
            'user_id' => $user->id,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'angkatan' => $request->angkatan,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function destroy(MahasiswaProfile $mahasiswa)
    {
        $mahasiswa->user()->delete();
        $mahasiswa->delete();

        return back()->with('success', 'Mahasiswa berhasil dihapus');
    }

    public function pengajuan()
    {
        $pengajuans = PengajuanKp::with('user')->latest()->get();

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function showPengajuan($id)
    {
        $pengajuan = PengajuanKp::with('user')->findOrFail($id);

        return view('admin.pengajuan.detail', compact('pengajuan'));
    }
}