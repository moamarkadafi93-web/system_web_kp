@extends('layouts.app-shell')

@section('title', 'Penilaian Mahasiswa')
@section('page_title', 'Penilaian Mahasiswa')
@section('page_subtitle', 'Input penilaian dosen pembimbing untuk mahasiswa bimbingan')

@section('content')

@php
    $mahasiswa = $data->mahasiswa ?? $data->user;
@endphp

<div class="grid">

    @if(session('success'))
        <div class="alert success col-12">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert danger col-12">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mt-2">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Data Mahasiswa</h3>
                <p>Informasi mahasiswa yang akan diberikan penilaian.</p>
            </div>

            <a href="{{ route('dosen_pembimbing.bimbingan.index') }}" class="btn secondary">
                Kembali
            </a>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Nama Mahasiswa</span>
                <strong>{{ $mahasiswa->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Judul KP</span>
                <strong>{{ $data->judul_kp ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Perusahaan</span>
                <strong>{{ $data->nama_perusahaan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Status</span>
                <strong>{{ ucfirst(str_replace('_', ' ', $data->status ?? '-')) }}</strong>
            </div>
        </div>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Form Penilaian</h3>
                <p>Masukkan nilai angka dan catatan untuk mahasiswa bimbingan.</p>
            </div>

            @if($data->nilai_huruf)
                <span class="badge success">
                    Nilai Saat Ini: {{ $data->nilai_angka }} / {{ $data->nilai_huruf }}
                </span>
            @else
                <span class="badge warning">
                    Belum Dinilai
                </span>
            @endif
        </div>

        <form action="{{ route('dosen_pembimbing.bimbingan.penilaian.simpan', $data->id) }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="nilai_angka">Nilai Angka</label>
                <input
                    type="number"
                    name="nilai_angka"
                    id="nilai_angka"
                    min="0"
                    max="100"
                    value="{{ old('nilai_angka', $data->nilai_angka) }}"
                    class="input"
                    placeholder="Masukkan nilai 0 - 100"
                    required
                >
            </div>

            <div class="form-group">
                <label for="nilai_huruf_preview">Nilai Huruf</label>
                <input
                    type="text"
                    id="nilai_huruf_preview"
                    value="{{ $data->nilai_huruf ?? '-' }}"
                    class="input"
                    readonly
                >
                <p class="form-help">
                    Nilai huruf otomatis dihitung setelah data disimpan.
                </p>
            </div>

            <div class="form-group">
                <label for="catatan_dosen">Catatan Dosen</label>
                <textarea
                    name="catatan_dosen"
                    id="catatan_dosen"
                    rows="5"
                    class="input"
                    placeholder="Masukkan catatan atau komentar dosen"
                >{{ old('catatan_dosen', $data->catatan_dosen) }}</textarea>
            </div>

            <div class="actions">
                <button type="submit" class="btn primary">
                    Simpan Penilaian
                </button>

                <a href="{{ route('dosen_pembimbing.bimbingan.index') }}" class="btn secondary">
                    Batal
                </a>
            </div>
        </form>
    </div>

</div>

<script>
    const nilaiInput = document.getElementById('nilai_angka');
    const hurufPreview = document.getElementById('nilai_huruf_preview');

    function hitungHuruf(nilai) {
        nilai = parseInt(nilai);

        if (isNaN(nilai)) return '-';
        if (nilai >= 85) return 'A';
        if (nilai >= 75) return 'B';
        if (nilai >= 65) return 'C';
        if (nilai >= 50) return 'D';
        return 'E';
    }

    if (nilaiInput && hurufPreview) {
        nilaiInput.addEventListener('input', function () {
            hurufPreview.value = hitungHuruf(this.value);
        });
    }
</script>

@endsection