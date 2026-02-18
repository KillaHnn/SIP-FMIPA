@extends('layout.template')

@section('content')
<div class="container py-4">
    <h5 class="fw-semibold mb-4">Form Pengajuan Surat Keterangan Aktif setelah Cuti Mahasiswa</h5>

    <div class="card p-4">
        <form action="{{ route('surat.ketAktif.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="alert alert-info" role="alert" style=" background-color: #FBF9F1; color: black; border: none;">
                <p style="color: red; font-weight: bold;">Sebelum mengisi pengajuan surat pastikan persyaratan sudah tersedia untuk diunggah (ukuran maks 3 MB), yaitu :</p>
                <ol>
                    <li><a href="#" style="color: blue;">File Surat Pengantar Departemen</a></li>
                    <li><a href="#" style="color: blue;">File Surat Cuti</a></li>
                    <li><a href="#" style="color: blue;">File Bukti Bayar SPP</a></li>
                </ol>
            </div>

            <div class="mb-3">
                <label for="nim" class="form-label">NIM</label>
                <input type="text" name="nim" id="nim" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Mahasiswa</label>
                <input type="text" name="nama" id="nama" value="" class="form-control" required readonly>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label">No HP</label>
                <input type="text" name="no_hp" id="no_hp" value="" class="form-control" required readonly>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" value="" class="form-control" required readonly>
            </div>

            <div class="mb-3">
                <label for="departemen" class="form-label">Departemen</label>
                <select name="departemen" id="departemen" value="" class="form-select" required readonly>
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
                <select name="strata" id="strata" value="" class="form-select" required readonly>
                    <option value="">Pilih Strata</option>
                    <option value="S1">S1</option>
                    <option value="S2">S2</option>
                    <option value="S3">S3</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="program_studi" class="form-label">Program Studi</label>
                <input type="text" name="program_studi" id="program_studi" value="" class="form-control" required readonly>
            </div>

            <div class="mb-3">
                <label for="semester" class="form-label">Semester</label>
                <select name="semester" id="semester" value="" class="form-select" required readonly>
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
                <label for="tahun_akademik_cuti" class="form-label">Tahun Akademik Cuti</label>
                <input type="text" name="tahun_akademik_cuti" id="tahun_akademik_cuti" class="form-control" value="" required readonly>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">Semester Cuti</label>
                <input type="text" name="semester_cuti" id="semester_cuti" class="form-control" value="" required readonly>
            </div>

            <div class="mb-3">
                <label for="alasan_cuti" class="form-label">Alasan Cuti </label>
                <input type="text" name="alasan_cuti" id="alasan_cuti" class="form-control" value="" required readonly>
            </div>

            <div class="mb-3">
                <label for="tanggal_lapor" class="form-label">Tanggal Lapor</label>
                <input type="date" name="tanggal_lapor" id="tanggal_lapor" class="form-control" value="" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Waktu Aktif dari Cuti :</label>
                <br>
                <label for="tahun_akademik_aktif" class="form-label">- Tahun Akademik </label>
                <input type="text" name="tahun_akademik_aktif" class="form-control" required>
                <br>
                <label for="semester_aktif" class="form-label">- Semester </label>
                <select name="semester_aktif" class="form-select" required>
                    <option value="">Pilih Semester</option>
                    <option value="Ganjil">Ganjil</option>
                    <option value="Genap">Genap</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="file_pengantar" class="form-label">Surat Pengantar</label>
                <input type="file" name="file_pengantar" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="file_surat_cuti" class="form-label">Surat Cuti</label>
                <input type="file" name="file_surat_cuti" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="file_bukti_spp" class="form-label">Bukti Bayar SPP</label>
                <input type="file" name="file_bukti_spp" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
            <a href="{{ route('surat.ketAktif.index') }}" class="btn btn-secondary ms-2">Close</a>
        </form>
    </div>
</div>

<script>
    document.getElementById('nim').addEventListener('change', function() {
        const nim = this.value;
        const url = "{{ url('/surat/ketAktif/get-data-cuti') }}/" + nim;

        fetch(url)
            .then(response => {
                if (!response.ok) throw new Error('Data tidak ditemukan');
                return response.json();
            })
            .then(data => {
                document.getElementById('nama').value = data.nama;
                document.getElementById('email').value = data.email;
                document.getElementById('no_hp').value = data.no_hp;
                document.getElementById('departemen').value = data.departemen;
                document.getElementById('strata').value = data.strata;
                document.getElementById('program_studi').value = data.program_studi;
                document.getElementById('semester').value = data.semester;
                document.getElementById('tahun_akademik_cuti').value = data.tahun_akademik_cuti;
                document.getElementById('alasan_cuti').value = data.alasan_cuti;
                document.getElementById('semester_cuti').value = data.semester_cuti;
            })
            .catch(error => {
                alert(error.message);
            });
    });
    </script>

    <script>
        document.getElementById('tanggal_lapor').addEventListener('focus', function() {
            if (!this.value) {
                const today = new Date().toISOString().split('T')[0];
                this.value = today;
            }
        });
    </script>
@endsection
