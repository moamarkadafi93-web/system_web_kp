<?php

namespace App\Http\Controllers;

use App\Models\MahasiswaProfile;
use App\Models\PengajuanKp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PembimbingLapanganController extends Controller
{
    public function dashboard()
    {
        $mahasiswa = MahasiswaProfile::with('user')->get();
        $totalMahasiswa = $mahasiswa->count();

        $mahasiswaList = PengajuanKp::with(['user', 'logbooks'])
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($item) {
                $logbookTerakhir = $item->logbooks->sortByDesc('tanggal')->first();

                return (object) [
                    'name' => optional($item->user)->name ?? '-',
                    'tempat_kp' => $item->nama_perusahaan ?? '-',
                    'progres' => $item->status ?? 'Diproses',
                    'update_terakhir' => $logbookTerakhir && $logbookTerakhir->tanggal
                        ? $logbookTerakhir->tanggal->format('d-m-Y')
                        : '-',
                ];
            });

        $totalLogbook = Schema::hasTable('logbooks')
            ? DB::table('logbooks')->count()
            : 0;

        $logbookList = collect();

        if (Schema::hasTable('logbooks')) {
            $logbookList = \App\Models\Logbook::with(['pengajuanKp.user'])
                ->latest('tanggal')
                ->take(5)
                ->get()
                ->map(function ($item) {
                    return (object) [
                        'mahasiswa_nama' => optional(optional($item->pengajuanKp)->user)->name ?? '-',
                        'tanggal' => $item->tanggal ? $item->tanggal->format('d-m-Y') : '-',
                        'aktivitas' => $item->kegiatan ?? '-',
                        'status' => 'Terkirim',
                    ];
                });
        }

        $totalNotifikasi = Schema::hasTable('notifikasis')
            ? DB::table('notifikasis')->count()
            : 0;

        return view('pembimbing_lapangan.dashboard', compact(
            'totalMahasiswa',
            'totalLogbook',
            'totalNotifikasi',
            'mahasiswaList',
            'logbookList'
        ));
    }

    public function mahasiswa()
    {
        $mahasiswa = MahasiswaProfile::with('user')->get();

        return view('pembimbing_lapangan.mahasiswa', compact('mahasiswa'));
    }

    public function pengajuan()
    {
        $pengajuan = PengajuanKp::with('user')->get();

        return view('pembimbing_lapangan.pengajuan', compact('pengajuan'));
    }

    public function show($id)
    {
        $pengajuan = PengajuanKp::with(['user', 'logbooks'])->findOrFail($id);

        return view('pembimbing_lapangan.detail_pengajuan', compact('pengajuan'));
    }

    public function logbook()
    {
        $logbooks = Schema::hasTable('logbooks')
            ? \App\Models\Logbook::with(['pengajuanKp.user'])->latest('tanggal')->get()
            : collect();

        return view('pembimbing_lapangan.logbook', compact('logbooks'));
    }

    public function notifikasi()
    {
        $notifikasi = Schema::hasTable('notifikasis')
            ? DB::table('notifikasis')->latest('created_at')->get()
            : collect();

        return view('pembimbing_lapangan.notifikasi', compact('notifikasi'));
    }
}