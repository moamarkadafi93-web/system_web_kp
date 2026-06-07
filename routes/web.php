<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\PengajuanKpController as AdminPengajuanKpController;
use App\Http\Controllers\Mahasiswa\PengajuanKpController as MahasiswaPengajuanKpController;
use App\Http\Controllers\Kaprodi\PengajuanKpController as KaprodiPengajuanKpController;
use App\Http\Controllers\PembimbingLapanganController;
use App\Http\Controllers\DosenBimbinganController;
use App\Http\Controllers\MahasiswaDokumenController;
use App\Http\Controllers\DosenJadwalController;
use App\Models\PengajuanKp;

$redirectByRole = function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $role = strtolower(trim(auth()->user()->role));

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
        'kaprodi' => redirect()->route('kaprodi.dashboard'),
        'dosen_pembimbing' => redirect()->route('dosen_pembimbing.dashboard'),
        'pembimbing_lapangan' => redirect()->route('pembimbing_lapangan.dashboard'),
        default => abort(403, 'Role user tidak dikenali: ' . auth()->user()->role),
    };
};

Route::get('/', $redirectByRole)->name('home');
Route::get('/dashboard', $redirectByRole)->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



/* ================= ADMIN ================= */
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        Route::resource('mahasiswa', MahasiswaController::class)->names('mahasiswa');

        Route::get('/pengajuan', [AdminPengajuanKpController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{id}', [AdminPengajuanKpController::class, 'detail'])->name('pengajuan.detail');
        Route::post('/pengajuan/{id}/verifikasi', [AdminPengajuanKpController::class, 'verifikasi'])->name('pengajuan.verifikasi');
        Route::post('/pengajuan/{id}/verifikasi-dokumen', [AdminPengajuanKpController::class, 'verifikasiDokumen'])->name('pengajuan.verifikasi_dokumen');
        Route::post('/pengajuan/{id}/upload-surat', [AdminPengajuanKpController::class, 'uploadSurat'])->name('pengajuan.upload_surat');

        Route::get('/dokumen/{dokumenId}/lihat', [AdminPengajuanKpController::class, 'lihatDokumen'])->name('dokumen.lihat');
        Route::get('/dokumen/{dokumenId}/download', [AdminPengajuanKpController::class, 'downloadDokumen'])->name('dokumen.download');
    });



/* ================= MAHASISWA ================= */
Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::view('/', 'mahasiswa.dashboard')->name('dashboard');

        Route::get('/daftar-kp', [MahasiswaPengajuanKpController::class, 'create'])->name('pengajuan.create');
        Route::post('/daftar-kp', [MahasiswaPengajuanKpController::class, 'store'])->name('pengajuan.store');
        Route::get('/pengajuan', [MahasiswaPengajuanKpController::class, 'index'])->name('pengajuan.index');

        Route::get('/status', [MahasiswaPengajuanKpController::class, 'status'])->name('status.index');
        Route::get('/bimbingan', [MahasiswaPengajuanKpController::class, 'bimbingan'])->name('bimbingan.index');

        Route::get('/logbook', [MahasiswaPengajuanKpController::class, 'logbook'])->name('logbook.index');
        Route::post('/logbook', [MahasiswaPengajuanKpController::class, 'storeLogbook'])->name('logbook.store');

        Route::get('/dokumen', [MahasiswaDokumenController::class, 'index'])->name('dokumen.index');
        Route::post('/dokumen/upload', [MahasiswaDokumenController::class, 'upload'])->name('dokumen.upload');
        Route::delete('/dokumen/{id}', [MahasiswaDokumenController::class, 'destroy'])->name('dokumen.destroy');
        Route::get('/dokumen/{id}/lihat', [MahasiswaDokumenController::class, 'view'])->name('dokumen.view');
        Route::get('/dokumen/{id}/download', [MahasiswaDokumenController::class, 'download'])->name('dokumen.download');
    });



/* ================= KAPRODI ================= */
Route::middleware(['auth', 'role:kaprodi'])
    ->prefix('kaprodi')
    ->name('kaprodi.')
    ->group(function () {
        Route::get('/', function () {
            $totalPengajuan = PengajuanKp::count();
            $menungguValidasi = PengajuanKp::where('status', 'disetujui_admin')->count();
            $disetujui = PengajuanKp::where('status', 'disetujui_kaprodi')->count();

            $pengajuanTerbaru = PengajuanKp::with(['user', 'mahasiswa'])
                ->latest()
                ->take(5)
                ->get();

            return view('kaprodi.dashboard', compact(
                'totalPengajuan',
                'menungguValidasi',
                'disetujui',
                'pengajuanTerbaru'
            ));
        })->name('dashboard');

        Route::get('/pengajuan-kp', [KaprodiPengajuanKpController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan-kp/{pengajuan}', [KaprodiPengajuanKpController::class, 'show'])->name('pengajuan.show');
        Route::patch('/pengajuan-kp/{pengajuan}/approve', [KaprodiPengajuanKpController::class, 'approve'])->name('pengajuan.approve');
        Route::patch('/pengajuan-kp/{pengajuan}/reject', [KaprodiPengajuanKpController::class, 'reject'])->name('pengajuan.reject');

        Route::get('/penugasan-pembimbing', [KaprodiPengajuanKpController::class, 'penugasan'])->name('penugasan.index');
        Route::post('/penugasan-pembimbing/{pengajuan}/assign', [KaprodiPengajuanKpController::class, 'assignPembimbing'])->name('penugasan.assign');

        Route::get('/monitoring', [KaprodiPengajuanKpController::class, 'monitoring'])->name('monitoring.index');
        Route::get('/laporan', [KaprodiPengajuanKpController::class, 'laporan'])->name('laporan.index');
    });



/* ================= DOSEN PEMBIMBING (FIX UTAMA) ================= */
Route::middleware(['auth', 'role:dosen_pembimbing'])
    ->prefix('dosen-pembimbing')
    ->name('dosen_pembimbing.')
    ->group(function () {

        /* 🔥 DASHBOARD DINAMIS */
        Route::get('/', function () {
            $user = auth()->user();

            $mahasiswaBimbingan = PengajuanKp::with([
                    'mahasiswa.mahasiswaProfile',
                    'logbooks',
                    'dosenPembimbing',
                ])
                ->where('dosen_pembimbing_id', $user->id)
                ->where('status', 'disetujui_kaprodi')
                ->latest()
                ->get();

            $totalMahasiswa = $mahasiswaBimbingan->count();

            $totalLogbook = $mahasiswaBimbingan->sum(function ($item) {
                return $item->logbooks->count();
            });

            $totalBelumDinilai = $mahasiswaBimbingan->filter(function ($item) {
                return empty($item->nilai_angka);
            })->count();

            return view('dosen_pembimbing.dashboard', compact(
                'mahasiswaBimbingan',
                'totalMahasiswa',
                'totalLogbook',
                'totalBelumDinilai'
            ));
        })->name('dashboard');


        /* FITUR */
        Route::get('/bimbingan', [DosenBimbinganController::class, 'index'])->name('bimbingan.index');
        Route::get('/bimbingan/{id}', [DosenBimbinganController::class, 'show'])->name('bimbingan.show');
        Route::get('/bimbingan/{id}/logbook', [DosenBimbinganController::class, 'logbook'])->name('bimbingan.logbook');

        Route::get('/bimbingan/{id}/penilaian', [DosenBimbinganController::class, 'penilaian'])->name('bimbingan.penilaian');
        Route::post('/bimbingan/{id}/penilaian', [DosenBimbinganController::class, 'simpanPenilaian'])->name('bimbingan.penilaian.simpan');

       Route::get('/jadwal', [DosenJadwalController::class, 'index'])->name('jadwal.index');
       Route::get('/jadwal/create', [DosenJadwalController::class, 'create'])->name('jadwal.create');
       Route::post('/jadwal', [DosenJadwalController::class, 'store'])->name('jadwal.store');
    });



/* ================= PEMBIMBING LAPANGAN ================= */
Route::middleware(['auth', 'role:pembimbing_lapangan'])
    ->prefix('pembimbing-lapangan')
    ->name('pembimbing_lapangan.')
    ->group(function () {
        Route::get('/', [PembimbingLapanganController::class, 'dashboard'])->name('dashboard');
        Route::get('/mahasiswa', [PembimbingLapanganController::class, 'mahasiswa'])->name('mahasiswa.index');
        Route::get('/pengajuan', [PembimbingLapanganController::class, 'pengajuan'])->name('pengajuan.index');
        Route::get('/pengajuan/{id}', [PembimbingLapanganController::class, 'show'])->name('pengajuan.show');
        Route::get('/logbook', [PembimbingLapanganController::class, 'logbook'])->name('logbook.index');
        Route::get('/notifikasi', [PembimbingLapanganController::class, 'notifikasi'])->name('notifikasi.index');
    });

require __DIR__ . '/auth.php';