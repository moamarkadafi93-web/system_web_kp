<?php

namespace App\Http\Controllers\Kaprodi;

use App\Http\Controllers\Controller;
use App\Models\PengajuanKp;
use App\Models\User;
use Illuminate\Http\Request;

class PengajuanKpController extends Controller
{
    public function index()
    {
        $pengajuanList = PengajuanKp::with([
                'user.mahasiswaProfile',
                'mahasiswa.mahasiswaProfile',
                'dosenPembimbing',
            ])
            ->whereIn('status', [
                'disetujui_admin',
                'disetujui_kaprodi',
                'ditolak_kaprodi',
            ])
            ->latest()
            ->get();

        return view('kaprodi.pengajuan.index', compact('pengajuanList'));
    }

    public function show(PengajuanKp $pengajuan)
    {
        if (! in_array($pengajuan->status, ['disetujui_admin', 'disetujui_kaprodi', 'ditolak_kaprodi'])) {
            return redirect()
                ->route('kaprodi.pengajuan.index')
                ->with('error', 'Pengajuan ini belum bisa diproses oleh Kaprodi.');
        }

        $pengajuan->load([
            'user.mahasiswaProfile',
            'mahasiswa.mahasiswaProfile',
            'dosenPembimbing',
        ]);

        return view('kaprodi.pengajuan.show', compact('pengajuan'));
    }

    public function approve(Request $request, PengajuanKp $pengajuan)
    {
        if ($pengajuan->status !== 'disetujui_admin') {
            return redirect()
                ->route('kaprodi.pengajuan.index')
                ->with('error', 'Pengajuan ini sudah diproses atau tidak valid.');
        }

        $request->validate([
            'catatan_kaprodi' => 'nullable|string|max:1000',
        ]);

        $pengajuan->update([
            'status' => 'disetujui_kaprodi',
            'catatan_kaprodi' => $request->catatan_kaprodi,
        ]);

        return redirect()
            ->route('kaprodi.pengajuan.index')
            ->with('success', 'Pengajuan berhasil disetujui oleh Kaprodi.');
    }

    public function reject(Request $request, PengajuanKp $pengajuan)
    {
        if ($pengajuan->status !== 'disetujui_admin') {
            return redirect()
                ->route('kaprodi.pengajuan.index')
                ->with('error', 'Pengajuan ini sudah diproses atau tidak valid.');
        }

        $request->validate([
            'catatan_kaprodi' => 'required|string|max:1000',
        ]);

        $pengajuan->update([
            'status' => 'ditolak_kaprodi',
            'catatan_kaprodi' => $request->catatan_kaprodi,
            'dosen_pembimbing_id' => null,
        ]);

        return redirect()
            ->route('kaprodi.pengajuan.index')
            ->with('success', 'Pengajuan berhasil ditolak oleh Kaprodi.');
    }

    public function penugasan()
    {
        $pengajuanList = PengajuanKp::with([
                'user.mahasiswaProfile',
                'mahasiswa.mahasiswaProfile',
                'dosenPembimbing',
            ])
            ->where('status', 'disetujui_kaprodi')
            ->latest()
            ->get();

        $dosenList = User::where('role', 'dosen_pembimbing')
            ->orderBy('name')
            ->get();

        return view('kaprodi.penugasan', compact('pengajuanList', 'dosenList'));
    }

    public function assignPembimbing(Request $request, PengajuanKp $pengajuan)
    {
        if ($pengajuan->status !== 'disetujui_kaprodi') {
            return redirect()
                ->route('kaprodi.penugasan.index')
                ->with('error', 'Mahasiswa ini belum bisa ditugaskan pembimbing.');
        }

        $request->validate([
            'dosen_pembimbing_id' => 'required|exists:users,id',
        ]);

        $dosen = User::where('id', $request->dosen_pembimbing_id)
            ->where('role', 'dosen_pembimbing')
            ->first();

        if (! $dosen) {
            return back()
                ->withErrors([
                    'dosen_pembimbing_id' => 'User yang dipilih bukan dosen pembimbing.',
                ])
                ->withInput();
        }

        $pengajuan->update([
            'dosen_pembimbing_id' => $dosen->id,
        ]);

        return redirect()
            ->route('kaprodi.penugasan.index')
            ->with('success', 'Dosen pembimbing berhasil ditugaskan.');
    }

    public function monitoring()
    {
        $monitoringList = PengajuanKp::with([
                'user.mahasiswaProfile',
                'mahasiswa.mahasiswaProfile',
                'dosenPembimbing',
                'logbooks',
            ])
            ->whereIn('status', [
                'disetujui_admin',
                'disetujui_kaprodi',
                'ditolak_kaprodi',
            ])
            ->latest()
            ->get()
            ->map(function ($item) {
                $mahasiswa = $item->mahasiswa ?? $item->user;
                $profile = $mahasiswa?->mahasiswaProfile;

                $jumlahLogbook = $item->logbooks->count();
                $logbookTerakhir = $item->logbooks->sortByDesc('tanggal')->first();

                return (object) [
                    'id' => $item->id,
                    'nama_mahasiswa' => $mahasiswa->name ?? '-',
                    'nim' => $profile->nim ?? '-',
                    'prodi' => $profile->prodi ?? '-',
                    'judul_kp' => $item->judul_kp ?? '-',
                    'nama_perusahaan' => $item->nama_perusahaan ?? '-',
                    'status' => $item->status ?? '-',
                    'dosen_pembimbing' => $item->dosenPembimbing->name ?? 'Belum ditugaskan',
                    'jumlah_logbook' => $jumlahLogbook,
                    'update_terakhir' => $logbookTerakhir && $logbookTerakhir->tanggal
                        ? $logbookTerakhir->tanggal->format('d-m-Y')
                        : '-',
                    'progres' => $jumlahLogbook > 0 ? 'Sudah ada logbook' : 'Belum ada logbook',
                ];
            });

        $totalPengajuan = $monitoringList->count();
        $totalDisetujui = $monitoringList->where('status', 'disetujui_kaprodi')->count();
        $totalDitolak = $monitoringList->where('status', 'ditolak_kaprodi')->count();
        $totalBelumAdaDospem = $monitoringList
            ->where('dosen_pembimbing', 'Belum ditugaskan')
            ->count();

        return view('kaprodi.monitoring', compact(
            'monitoringList',
            'totalPengajuan',
            'totalDisetujui',
            'totalDitolak',
            'totalBelumAdaDospem'
        ));
    }

    public function laporan()
    {
        $laporanList = PengajuanKp::with([
                'user.mahasiswaProfile',
                'mahasiswa.mahasiswaProfile',
                'dosenPembimbing',
                'logbooks',
            ])
            ->latest()
            ->get()
            ->map(function ($item) {
                $mahasiswa = $item->mahasiswa ?? $item->user;
                $profile = $mahasiswa?->mahasiswaProfile;

                return (object) [
                    'nama_mahasiswa' => $mahasiswa->name ?? '-',
                    'nim' => $profile->nim ?? '-',
                    'prodi' => $profile->prodi ?? '-',
                    'judul_kp' => $item->judul_kp ?? '-',
                    'nama_perusahaan' => $item->nama_perusahaan ?? '-',
                    'status' => $item->status ?? '-',
                    'dosen_pembimbing' => $item->dosenPembimbing->name ?? 'Belum ditugaskan',
                    'jumlah_logbook' => $item->logbooks->count(),
                    'nilai_angka' => $item->nilai_angka ?? '-',
                    'nilai_huruf' => $item->nilai_huruf ?? '-',
                    'catatan_dosen' => $item->catatan_dosen ?? '-',
                ];
            });

        $totalLaporan = $laporanList->count();

        $totalSelesai = $laporanList->filter(function ($item) {
            return $item->nilai_angka !== '-' || $item->nilai_huruf !== '-';
        })->count();

        $totalBelumDinilai = $laporanList->filter(function ($item) {
            return $item->nilai_angka === '-' && $item->nilai_huruf === '-';
        })->count();

        return view('kaprodi.laporan', compact(
            'laporanList',
            'totalLaporan',
            'totalSelesai',
            'totalBelumDinilai'
        ));
    }
}