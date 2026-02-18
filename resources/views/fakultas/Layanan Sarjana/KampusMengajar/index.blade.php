@extends('layout.template')

@section('content')
<div class="container">
    <h4 class="mb-3">Data Pengajuan Surat</h4>

    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari NIM...">
        </div>
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari Nama...">
        </div>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="bg-primary text-white">
            <tr>
                <th></th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Program Studi</th>
                <th>Semester</th>
                <th>Tanggal Pengajuan</th>
                <th>Tanggal Verifikasi</th>
                <th>Catatan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suratKampusMengajar as $item)
                <tr>
                    <td>
                        <a href="{{ route('fakultas.kampusMengajar.show', $item->id) }}" class="btn btn-info btn-sm">Select</a>
                    </td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->program_studi }}</td>
                    <td>{{ $item->semester }}</td>
                    <td>{{ $item->created_at->format('Y-m-d') }}</td>
                    <td>{{ $item->tanggal_verifikasi}}</td>
                    <td>{{ $item->catatan }}</td>
                    <td>
                        @if($item->status == 'Diterima')
                            <span class="badge bg-success">Diterima</span>
                        @elseif($item->status == 'Ditolak')
                            <span class="badge bg-danger">Ditolak</span>
                        @else
                            <span class="badge bg-warning">Pending</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection