<?php

namespace App\Http\Controllers;

use App\Models\PengajuanKp;
use App\Models\DokumenPengajuanKp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MahasiswaDokumenController extends Controller
{
    private array $jenisDokumenMahasiswa = [
        'form_pendaftaran' => 'Form Pendaftaran KP',
        'transkrip_nilai' => 'Transkrip Nilai Semester 1 - 5',
        'sertifikat_studi_ekskursi' => 'Sertifikat Studi Ekskursi',
        'ktm' => 'Kartu Tanda Mahasiswa',
    ];

    public function index()
{
    $user = Auth::user();

    $pengajuan = PengajuanKp::with('dokumen')
        ->where('user_id', $user->id)
        ->latest()
        ->first();

    if (!$pengajuan) {
        return redirect()
            ->route('mahasiswa.pengajuan.create')
            ->with('error', 'Silakan buat pengajuan KP terlebih dahulu sebelum mengakses dokumen.');
    }

    $dokumenMap = $pengajuan->dokumen->keyBy('jenis_dokumen');

    return view('mahasiswa.dokumen.index', [
        'pengajuan' => $pengajuan,
        'jenisDokumenMahasiswa' => $this->jenisDokumenMahasiswa,
        'dokumenMap' => $dokumenMap,
    ]);
}

    public function upload(Request $request)
    {
        $request->validate([
            'jenis_dokumen' => 'required|in:form_pendaftaran,transkrip_nilai,sertifikat_studi_ekskursi,ktm',
            'file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'jenis_dokumen.required' => 'Jenis dokumen wajib dipilih.',
            'jenis_dokumen.in' => 'Jenis dokumen tidak valid.',
            'file.required' => 'File wajib diupload.',
            'file.mimes' => 'File harus berformat pdf, jpg, jpeg, atau png.',
            'file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $user = Auth::user();

        $pengajuan = PengajuanKp::where('user_id', $user->id)
            ->latest()
            ->first();

        if (!$pengajuan) {
            return redirect()->back()->with('error', 'Pengajuan KP tidak ditemukan.');
        }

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
        $filePath = $file->storeAs('dokumen_kp/' . $pengajuan->id, $namaFile, 'public');

        DokumenPengajuanKp::updateOrCreate(
            [
                'pengajuan_kp_id' => $pengajuan->id,
                'jenis_dokumen' => $jenisDokumen,
            ],
            [
                'nama_file' => $namaFile,
                'file_path' => $filePath,
                'uploaded_by' => 'mahasiswa',
                'status' => 'uploaded',
                'catatan' => null,
            ]
        );

        $pengajuan->update([
            'status_dokumen' => 'menunggu_verifikasi',
            'catatan_dokumen' => null,
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diupload.');
    }

    public function destroy($id)
    {
        $user = Auth::user();

        $dokumen = DokumenPengajuanKp::where('id', $id)
            ->whereHas('pengajuanKp', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->firstOrFail();

        if ($dokumen->file_path && Storage::disk('public')->exists($dokumen->file_path)) {
            Storage::disk('public')->delete($dokumen->file_path);
        }

        $pengajuanId = $dokumen->pengajuan_kp_id;
        $dokumen->delete();

        $sisaDokumen = DokumenPengajuanKp::where('pengajuan_kp_id', $pengajuanId)->count();

        if ($sisaDokumen === 0) {
            PengajuanKp::where('id', $pengajuanId)->update([
                'status_dokumen' => 'belum_upload',
                'catatan_dokumen' => null,
            ]);
        }

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }

    public function view($id)
    {
        $user = Auth::user();

        $dokumen = DokumenPengajuanKp::where('id', $id)
            ->whereHas('pengajuanKp', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->firstOrFail();

        $path = storage_path('app/public/' . $dokumen->file_path);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->file($path);
    }

    public function download($id)
    {
        $user = Auth::user();

        $dokumen = DokumenPengajuanKp::where('id', $id)
            ->whereHas('pengajuanKp', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->firstOrFail();

        $path = storage_path('app/public/' . $dokumen->file_path);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return response()->download($path, $dokumen->nama_file);
    }
}