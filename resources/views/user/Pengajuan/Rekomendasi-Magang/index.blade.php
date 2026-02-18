@extends('layout.template')

@section('content')
<div class="container py-4">
    <h5 class="fw-semibold mb-4">Pengajuan Surat Rekomendasi Magang Kampus Merdeka</h5>

    <div class="card p-4">
        <a href="{{ route('surat.rekomenMagang.create') }}" class="btn btn-success mb-3">Buat Pengajuan Baru</a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <label for="search">Cek Status Pengajuan Surat, Tuliskan NIM</label>
        <div class="d-flex mb-3">
            <input type="text" id="search" class="form-control me-2" placeholder="Masukkan NIM">
            <button class="btn btn-primary">Search</button>
        </div>

        <table class="table table-bordered">
            <thead class="table-primary">
                <tr>
                    <th>NIM</th>
                    <th>Tgl Pengajuan</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratRekomenMagang as $surat)
                <tr>
                    <td>{{ $surat->nim }}</td>
                    <td>{{ $surat->created_at->format('d/m/Y') }}</td>
                    <td>{{ $surat->catatan ?? '-' }}</td>
                    <td class="{{ $surat->status == 'ditolak' ? 'text-danger' : ($surat->status == 'disetujui' ? 'text-success' : '') }}">
                        {{ ucfirst($surat->status) }}
                    </td>
                    <td><a href="">View Detail</a></td>
                    <!-- <td><a href="">View Detail</a></td> -->
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data pengajuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
