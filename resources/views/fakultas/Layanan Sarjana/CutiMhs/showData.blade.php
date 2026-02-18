@extends('layout.template')

@section('content')
<h4>Data Surat Keterangan Cuti Mahasiswa</h4>

<form action="{{ route('fakultas.suratCuti.update', $data->id) }}" method="POST">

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

            <label>Thn Akademik Cuti</label>
            <input type="text" value="{{ $data->tahun_akademik_cuti }}" class="form-control" readonly>

            <label>Alasan Cuti</label>
            <input type="text" value="{{ $data->alasan_cuti }}" class="form-control" readonly>

            <label>Catatan Verifikasi</label>
            <input type="text" name="catatan" class="form-control">
        </div>

        <div class="col-md-6">
            <label>NIM</label>
            <input type="text" value="{{ $data->nim }}" class="form-control" readonly>

            <label>Strata</label>
            <input type="text" value="{{ $data->strata }}" class="form-control" readonly>

            <label>Semester Cuti</label>
            <input type="text" value="{{ $data->semester_cuti }}" class="form-control" readonly>

            <label>Email</label>
            <input type="email" value="{{ $data->email }}" class="form-control" readonly>

            <label for=""></label>
            <select name="status" id="" class="form-control" required>
                <option value="Diterima" {{ $data->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="Ditolak" {{ $data->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                <option value="Pending" {{ $data->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            </select>
        </div>
    </div>

    <br>
    <a href="{{ route('fakultas.suratCuti.index') }}" class="btn btn-secondary">Kembali</a>
    <button type="submit" class="btn btn-success">Simpan Verifikasi</button>
</form>
@endsection