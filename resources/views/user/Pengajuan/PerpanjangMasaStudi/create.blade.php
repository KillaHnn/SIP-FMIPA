@extends('layout.template')

@section('content')
<div class="container py-4">
    <h5 class="fw-semibold mb-4">Form Pengajuan Surat Perpanjang Masa Studi</h5>

    <div class="card p-4">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('surat.perpanjang.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="alert alert-info" role="alert" style=" background-color: #FBF9F1; color: black; border: none;">
                <p style="color: red; font-weight: bold;">Sebelum mengisi pengajuan surat pastikan persyaratan sudah tersedia untuk diunggah (ukuran maks 3 MB), yaitu :</p>
                <ol>
                    <li><a href="#" style="color: blue;">File Scan Tabel Rencana Penyelesaian Studi yang sudah ditandatangani Mahasiswa, Pembimbing, dan Ketua Departemen </a></li>
                </ol>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="departemen" class="form-label">Departemen</label>
                <select name="departemen" class="form-select" required>
                    <option value="">Pilih Departemen</option>
                    <option value="Statistika">Statistika</option>
                    <option value="Geofisika dan Meteorologi">Geofisika dan Meteorologi</option>
                    <option value="Biologi">Biologi</option>
                    <option value="Kimia">Kimia</option>
                    <option value="Matematika">Matematika</option>
                    <option value="Ilmu Komputer">Ilmu Komputer</option>
                    <option value="Fisika">Fisika</option>
                    <option value="Biokimia">Biokimia</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="strata" class="form-label">Strata</label>
                <select name="strata" class="form-select" required>
                    <option value="">Pilih Strata</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="program_studi" class="form-label">Program Studi</label>
                <input type="text" name="program_studi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="tahun_akademik" class="form-label">Tahun Akademik</label>
                <input type="text" name="tahun_akademik" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="semester" class="form-label">Semester</label>
                <select name="semester" class="form-select" required>
                    <option value="">Pilih Semester</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="dosen_pembimbing" class="form-label">Dosen Pembimbing (Ketua)</label>
                <input type="text" name="dosen_pembimbing" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="tahun_akhir_perpanjang" class="form-label">Tahun Akhir Perpanjang</label>
                <input type="text" name="tahun_akhir_perpanjang" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label for="file_tabel" class="form-label">Tabel Rancana Penyelesaian Studi</label>
                <input type="file" name="file_tabel" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            <a href="{{ route('surat.perpanjang.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection
