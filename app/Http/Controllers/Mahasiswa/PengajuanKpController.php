<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\MahasiswaProfile;
use App\Models\PengajuanKp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanKpController extends Controller
{
    public function create()
    {
        return view('mahasiswa.pengajuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:50',
            'prodi' => 'required|string|max:100',
            'angkatan' => 'required|string|max:20',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',

            'judul_kp' => 'required|string|max:255',
            'nama_perusahaan' => 'required|string|max:255',
            'alamat_perusahaan' => 'required|string',
        ]);

        $user = Auth::user();

        $prodi = $this->normalizeProdi($request->prodi);

        MahasiswaProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nim' => trim($request->nim),
                'prodi' => $prodi,
                'angkatan' => trim($request->angkatan),
                'no_hp' => trim($request->no_hp),
                'alamat' => trim($request->alamat),
            ]
        );

        PengajuanKp::create([
            'user_id' => $user->id,
            'judul_kp' => trim($request->judul_kp),
            'nama_perusahaan' => trim($request->nama_perusahaan),
            'alamat_perusahaan' => trim($request->alamat_perusahaan),
            'status' => 'pending',
        ]);

        return redirect()
            ->route('mahasiswa.pengajuan.index')
            ->with('success', 'Pengajuan KP berhasil disimpan.');
    }

    public function index()
    {
        $pengajuan = PengajuanKp::with(['dosenPembimbing'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('mahasiswa.pengajuan.index', compact('pengajuan'));
    }

    public function status()
    {
        $pengajuan = PengajuanKp::with(['dosenPembimbing'])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('mahasiswa.status', compact('pengajuan'));
    }

    public function bimbingan()
    {
        $pengajuan = PengajuanKp::with(['dosenPembimbing'])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('mahasiswa.bimbingan', compact('pengajuan'));
    }

    public function logbook()
    {
        $pengajuan = PengajuanKp::with(['dosenPembimbing', 'logbooks'])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('mahasiswa.logbook', compact('pengajuan'));
    }

    public function storeLogbook(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'keterangan' => 'nullable|string',
        ]);

        $pengajuan = PengajuanKp::where('user_id', Auth::id())
            ->latest()
            ->first();

        if (!$pengajuan) {
            return back()->with('error', 'Belum ada pengajuan KP.');
        }

        if ($pengajuan->status !== 'disetujui_kaprodi') {
            return back()->with('error', 'Logbook hanya bisa diisi setelah pengajuan disetujui Kaprodi.');
        }

        Logbook::create([
            'pengajuan_kp_id' => $pengajuan->id,
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'keterangan' => $request->keterangan,
        ]);

        return back()->with('success', 'Logbook berhasil ditambahkan.');
    }

    private function normalizeProdi(string $prodi): string
    {
        $prodi = trim($prodi);

        $map = [
            'teknik electro' => 'Teknik Elektro',
            'teknik elektro' => 'Teknik Elektro',
            'informatika' => 'Informatika',
            'teknik sipil' => 'Teknik Sipil',
            'teknik industri' => 'Teknik Industri',
            'teknik mesin' => 'Teknik Mesin',
            'arsitektur' => 'Arsitektur',
        ];

        $key = strtolower($prodi);

        return $map[$key] ?? $prodi;
    }
}