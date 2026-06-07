<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanKp;
use App\Models\DokumenPengajuanKp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengajuanKpController extends Controller
{
    /**
     * Daftar jenis dokumen mahasiswa
     */
    private array $jenisDokumenMahasiswa = [
        'form_pendaftaran' => 'Form Pendaftaran KP',
        'transkrip_nilai' => 'Transkrip Nilai Semester 1 - 5',
        'sertifikat_studi_ekskursi' => 'Sertifikat Studi Ekskursi',
        'ktm' => 'Kartu Tanda Mahasiswa',
    ];

    /**
     * Daftar surat yang diterbitkan admin
     */
    private array $jenisDokumenAdmin = [
        'surat_pengantar_kp' => 'Surat Pengantar Kerja Praktek',
        'surat_keterangan_kp' => 'Surat Keterangan Kerja Praktek',
    ];

    public function index()
    {
        $pengajuans = PengajuanKp::with(['mahasiswa', 'dosenPembimbing'])
            ->latest()
            ->get();

        return view('admin.pengajuan.index', compact('pengajuans'));
    }

    public function detail($id)
    {
        $pengajuan = PengajuanKp::with([
            'mahasiswa.mahasiswaProfile',
            'dosenPembimbing',
            'dokumen',
        ])->findOrFail($id);

        $dokumenMap = $pengajuan->dokumen->keyBy('jenis_dokumen');

        return view('admin.pengajuan.detail', [
            'pengajuan' => $pengajuan,
            'dokumenMap' => $dokumenMap,
            'jenisDokumenMahasiswa' => $this->jenisDokumenMahasiswa,
            'jenisDokumenAdmin' => $this->jenisDokumenAdmin,
        ]);
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui_admin,ditolak_admin',
            'catatan_admin' => 'nullable|string',
        ]);

        $pengajuan = PengajuanKp::findOrFail($id);

        if ($pengajuan->status !== 'pending') {
            return redirect()
                ->route('admin.pengajuan.detail', $pengajuan->id)
                ->with('error', 'Pengajuan ini sudah diverifikasi atau diproses pada tahap berikutnya.');
        }

        $pengajuan->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()
            ->route('admin.pengajuan.detail', $pengajuan->id)
            ->with('success', 'Pengajuan berhasil diverifikasi.');
    }

    /**
     * Verifikasi dokumen mahasiswa
     */
    public function verifikasiDokumen(Request $request, $id)
    {
        $request->validate([
            'status_dokumen' => 'required|in:lengkap,revisi',
            'catatan_dokumen' => 'nullable|string',
        ]);

        $pengajuan = PengajuanKp::with('dokumen')->findOrFail($id);

        $dokumenMahasiswa = $pengajuan->dokumen()
            ->whereIn('jenis_dokumen', array_keys($this->jenisDokumenMahasiswa))
            ->count();

        if ($dokumenMahasiswa === 0) {
            return redirect()
                ->route('admin.pengajuan.detail', $pengajuan->id)
                ->with('error', 'Belum ada dokumen mahasiswa yang diupload.');
        }

        $pengajuan->update([
            'status_dokumen' => $request->status_dokumen,
            'catatan_dokumen' => $request->catatan_dokumen,
        ]);

        return redirect()
            ->route('admin.pengajuan.detail', $pengajuan->id)
            ->with('success', 'Status dokumen berhasil diperbarui.');
    }

    /**
     * Upload surat oleh admin
     */
    public function uploadSurat(Request $request, $id)
    {
        $request->validate([
            'jenis_dokumen' => 'required|in:surat_pengantar_kp,surat_keterangan_kp',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'jenis_dokumen.required' => 'Jenis surat wajib dipilih.',
            'jenis_dokumen.in' => 'Jenis surat tidak valid.',
            'file.required' => 'File wajib diupload.',
            'file.mimes' => 'File harus berformat pdf, jpg, jpeg, atau png.',
            'file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $pengajuan = PengajuanKp::findOrFail($id);

        $jenisDokumen = $request->jenis_dokumen;
        $file = $request->file('file');

        $dokumenLama = DokumenPengajuanKp::where('pengajuan_kp_id', $pengajuan->id)
            ->where('jenis_dokumen', $jenisDokumen)
            ->first();

        if ($dokumenLama && $dokumenLama->file_path && Storage::disk('public')->exists($dokumenLama->file_path)) {
            Storage::disk('public')->delete($dokumenLama->file_path);
        }

        $extension = $file->getClientOriginalExtension();
        $namaFile = time() . '_' . $jenisDokumen . '.' . $extension;
        $filePath = $file->storeAs('dokumen_kp/admin/' . $pengajuan->id, $namaFile, 'public');

        DokumenPengajuanKp::updateOrCreate(
            [
                'pengajuan_kp_id' => $pengajuan->id,
                'jenis_dokumen' => $jenisDokumen,
            ],
            [
                'nama_file' => $namaFile,
                'file_path' => $filePath,
                'uploaded_by' => 'admin',
                'status' => 'published',
                'catatan' => null,
            ]
        );

        return redirect()
            ->route('admin.pengajuan.detail', $pengajuan->id)
            ->with('success', 'Surat berhasil diupload.');
    }

    /**
     * Lihat file dokumen untuk admin
     */
    public function lihatDokumen($dokumenId)
    {
        $dokumen = DokumenPengajuanKp::findOrFail($dokumenId);

        $path = storage_path('app/public/' . $dokumen->file_path);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->file($path);
    }

    /**
     * Download file dokumen untuk admin
     */
    public function downloadDokumen($dokumenId)
    {
        $dokumen = DokumenPengajuanKp::findOrFail($dokumenId);

        $path = storage_path('app/public/' . $dokumen->file_path);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->download($path, $dokumen->nama_file);
    }
}