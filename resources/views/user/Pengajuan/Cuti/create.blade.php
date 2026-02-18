@extends('layout.template')

@section('content')
<div class="container py-4">
    <h5 class="fw-semibold mb-4">Form Pengajuan Surat Keterangan Cuti Mahasiswa</h5>

    <div class="card p-4">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('surat.cuti.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="alert alert-info" role="alert" style=" background-color: #FBF9F1; color: black; border: none;">
                <p style="color: red; font-weight: bold;">Sebelum mengisi pengajuan surat pastikan persyaratan sudah tersedia untuk diunggah (ukuran maks 3 MB), yaitu :</p>
                <ol>
                    <li><a href="#" style="color: blue;">File Pengajuan Cuti yang sudah ditandatangani Mahasiswa dan Ortu/Wali</a></li>
                    <li><a href="#" style="color: blue;">File Surat Pengantar dari Departemen</a></li>
                    <li><a href="#" style="color: blue;">File Surat Keterangan Dokter (jika alasan sakit)</a></li>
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
                <label for="semester" class="form-label">Semester</label>
                <select name="semester" class="form-select" required>
                    <option value="">Pilih Semester</option>
                    <option value="1 (satu)">1 (satu)</option>
                    <option value="2 (dua)">2 (dua)</option>
                    <option value="3 (tiga)">3 (tiga)</option>
                    <option value="4 (empat)">4 (empat)</option>
                    <option value="5 (lima)">5 (lima)</option>
                    <option value="6 (enam)">6 (enam)</option>
                    <option value="7 (tujuh)">7 (tujuh)</option>
                    <option value="8 (delapan)">8 (delapan)</option>
                    <option value="9 (sembilan)">9 (sembilan)</option>
                    <option value="10 (sepuluh)">10 (sepuluh)</option>
                    <option value="11 (sebelas)">11 (sebelas)</option>
                    <option value="12 (dua belas)">12 (dua belas)</option>
                    <option value="13 (tiga belas)">13 (tiga belas)</option>
                    <option value="14 (empat belas)">14 (empat belas)</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Waktu Cuti :</label>
                <br>
                <label for="tahun_akademik_cuti" class="form-label">Tahun Akademik Cuti </label>
                <input type="text" name="tahun_akademik_cuti" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="semester_cuti" class="form-label">Semester Cuti</label>
                <select name="semester_cuti" class="form-select" required>
                    <option value="">Pilih Semester</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="alasan_cuti" class="form-label">Alasan Cuti</label>
                <input type="text" name="alasan_cuti" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="file_pengajuan" class="form-label">Surat Pengajuan Mahasiswa</label>
                <input type="file" name="file_pengajuan" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <div class="mb-3">
                <label for="file_pengantarDept" class="form-label">Surat Pengantar Departemen</label>
                <input type="file" name="file_pengantarDept" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <div class="mb-3">
                <label for="file_suKet" class="form-label">Surat Keterangan Dokter</label>
                <input type="file" name="file_suKet" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <small class="form-text text-muted">Opsional, hanya jika alasan cuti karena sakit</small>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            <a href="{{ route('surat.cuti.index') }}" class="btn btn-secondary ms-2">Close</a>
        </form>
    </div>
</div>
@endsection
