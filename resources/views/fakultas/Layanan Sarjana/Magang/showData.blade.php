@extends('layout.template')

@section('content')
<h4>Data Surat Keterangan Cuti Mahasiswa</h4>

<form action="{{ route('fakultas.rekomenMagang.update', $data->id) }}" method="POST">

    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-md-6">
            <label>Nama Mhs</label>
            <input type="text" value="{{ $data->nama }}" class="form-control" readonly>

            <label>Departemen</label>
            <input type="text" value="{{ $data->departemen }}" class="form-control" readonly>

            <label>Nama Program Studi</label>
            <input type="text" value="{{ $data->program_studi }}" class="form-control" readonly>

            <label>Semester</label>
            <input type="text" value="{{ $data->semester }}" class="form-control" readonly>

            <label>No. HP</label>
            <input type="text" value="{{ $data->no_hp }}" class="form-control" readonly>

            <label>Jumlah SKS</label>
            <input type="text" value="{{ $data->jumlah_sks }}" class="form-control" readonly>

            <label>Lokasi Kegiatan</label>
            <input type="text" value="{{ $data->lokasi_kegiatan }}" class="form-control" readonly>

            <label>Catatan Verifikasi</label>
            <input type="text" name="catatan" class="form-control">
        </div>

        <div class="col-md-6">
            <label>NIM</label>
            <input type="text" value="{{ $data->nim }}" class="form-control" readonly>

            <label>Strata</label>
            <input type="text" value="{{ $data->strata }}" class="form-control" readonly>

            <label>Tahun Akademik</label>
            <input type="text" value="{{ $data->tahun_akademik }}" class="form-control" readonly>

            <label>Email</label>
            <input type="email" value="{{ $data->email }}" class="form-control" readonly>

            <label>IPK</label>
            <input type="text" value="{{ $data->ipk }}" class="form-control" readonly>

            <label>Jenis Kegiatan</label>
            <input type="text" value="{{ $data->jenis_kegiatan }}" class="form-control" readonly>

            <label for=""></label>
            <select name="status" id="" class="form-control" required>
                <option value="Diterima" {{ $data->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Ditolak" {{ $data->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="Pending" {{ $data->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </div>
    </div>

    <br>
    <a href="{{ route('fakultas.rekomenMagang.index') }}" class="btn btn-secondary">Kembali</a>
    <button type="submit" class="btn btn-success">Simpan Verifikasi</button>
</form>
@endsection