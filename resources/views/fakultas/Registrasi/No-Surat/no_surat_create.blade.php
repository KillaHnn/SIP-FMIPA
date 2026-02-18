@extends('layout.template')

@section('content')
<div class="container">
    <form action="{{ route('fakultas.surat_keluar.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>No Surat</label>
            <input type="text" name="no_surat" class="form-control" value="{{ $nextNoSurat }}" readonly>
        </div>
        <div class="mb-3">
            <label>Tanggal Surat</label>
            <input type="date" name="tanggal_surat" value="{{ now()->format('Y-m-d') }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Hal</label>
            <input type="text" name="hal_surat" class="form-control">
        </div>
        <div class="mb-3">
            <label>Kode Klasifikasi</label>
            <input type="text" name="kode_surat" class="form-control">
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ Auth::user()->name }}" readonly>
        </div>

        <input type="hidden" name="jenis_surat" value="Umum">

        <button type="submit" class="btn btn-success">Save</button>
        <a href="{{ route('fakultas.surat_keluar.index') }}" class="btn btn-danger">Close</a>
    </form>
</div>
@endsection