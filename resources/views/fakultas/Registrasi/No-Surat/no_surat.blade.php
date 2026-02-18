@extends('layout.template')

@section('content')
<div class="container">
    <h4 class="mb-4">Data No Surat Keluar</h4>

    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('fakultas.surat_keluar.add')}}" class="btn btn-success">Add</a>
        <a href="{{ route('fakultas.surat_keluar.addSKDekan')}}" class="btn btn-success">Add (SK Dekan)</a>
        <a href="{{ route('fakultas.dashboard')}}" class="btn btn-danger">Home</a>
        <a href="#" class="btn btn-info text-white">Export</a>
        <a href="#" class="btn btn-warning text-white">No Surat Keluar yang belum upload arsip</a>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('fakultas.surat_keluar.index') }}">
        <div class="row mb-3 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari Hal Surat" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select class="form-select" name="jenis_surat" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="Umum" {{ request('jenis_surat') == 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="SK" {{ request('jenis_surat') == 'SK' ? 'selected' : '' }}>SK</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="tahun" class="form-control" value="{{ $tahun }}" placeholder="Cari Tahun">
            </div>
            <!-- <div class="col-md-2">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div> -->
        </div>
    </form>

    <!-- Tabel Surat Keluar -->
    <table class="table table-striped table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th>Select</th>
                <th>Tgl Surat</th>
                <th>No Surat</th>
                <th>Kode Surat</th>
                <th>Hal Surat</th>
                <th>PIC</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suratKeluar as $surat)
            <tr>
                <td><button class="btn btn-sm btn-primary">Select</button></td>
                <td>{{ $surat->tanggal_surat }}</td>
                <td>{{ $surat->no_surat }}</td>
                <td>{{ $surat->kode_surat }}</td>
                <td>{{ $surat->hal_surat }}</td>
                <td>{{ $surat->user->name }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada data surat keluar</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
