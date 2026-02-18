@extends('layout.template')

@section('content')
<div class="container py-4">
    <h5 class="fw-semibold mb-4">Form Pengajuan Surat Keterangan Tunjangan Anak</h5>

    <div class="card p-4">
        <form action="{{ route('surat.tunjangan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="alert alert-info" role="alert" style=" background-color: #FBF9F1; color: black; border: none;">
                <p style="color: red; font-weight: bold;">Sebelum mengisi pengajuan surat pastikan persyaratan sudah tersedia untuk diunggah (ukuran maks 3 MB), yaitu :</p>
                <ol>
                    <li><a href="#" style="color: blue;">File Scan Kartu Tanda Mahasiswa</a></li>
                    <li><a href="#" style="color: blue;">File Bukti Pembayaran SPP Semester berjalan</a></li>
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
                <label for="nama_ortu" class="form-label">Nama Orang Tua</label>
                <input type="text" name="nama_ortu" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nip_nrp_ortu" class="form-label">NIP/NRP Orang Tua</label>
                <input type="text" name="nip_nrp_ortu" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="pangkat_golongan" class="form-label">Pangkat Golongan</label>
                <input type="text" name="pangkat_golongan" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nama_instansi" class="form-label">Nama Instansi</label>
                <input type="text" name="nama_instansi" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="file_ktm" class="form-label">Upload KTM</label>
                <input type="file" name="file_ktm" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <div class="mb-3">
                <label for="file_spp" class="form-label">Upload SPP</label>
                <input type="file" name="file_spp" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            <a href="{{ route('surat.tunjangan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection