@extends('layout.template')

@section('content')
<div class="d-flex">
    {{-- Content --}}
    <div class="flex-grow-1 p-4">
        <h3>Dashboard</h3>

        <div class="card mt-4">
            <div class="card-body">
                <h5>Proses Pengajuan Surat</h5>
                <p>
                    <strong>Nama Surat:</strong> Surat Perpanjangan Masa Studi <br>
                    <strong>Tanggal Pengajuan:</strong> 10 Februari 2025
                </p>

                <div class="d-flex justify-content-between align-items-center flex-wrap text-center">
                    @php
                        $steps = [
                            ['title' => 'Pengiriman Form Surat', 'desc' => 'Selesai Pengisian Form Surat'],
                            ['title' => 'Verifikasi Data', 'desc' => 'Selesai di Verifikasi oleh Unit Kerja'],
                            ['title' => 'Proses Tanda Tangan', 'desc' => 'Oleh Pejabat Yang Berwenang'],
                            ['title' => 'Finish', 'desc' => 'Dikirimkan kembali ke yang bersangkutan'],
                        ];
                    @endphp

                    @foreach ($steps as $step)
                        <div class="bg-light p-3 rounded shadow-sm mx-2 mb-3" style="min-width: 200px;">
                            <div class="mb-2">
                                <i class="far fa-circle fa-lg"></i>
                            </div>
                            <strong>{{ $step['title'] }}</strong>
                            <p class="text-muted mb-0" style="font-size: 0.875rem;">{{ $step['desc'] }}</p>
                        </div>
                        @if (!$loop->last)
                            <i class="fas fa-arrow-right fa-lg mx-2 text-secondary"></i>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection