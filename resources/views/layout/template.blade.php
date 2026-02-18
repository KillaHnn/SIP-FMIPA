<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>SIP App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @stack('style')
    <style>
        body {
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
        }
    </style>
</head>

<body class="d-flex">
    {{-- Sidebar --}}
    <div class="bg-dark text-white p-3 sidebar">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-ipb.png') }}" alt="Logo IPB" class="img-fluid" style="max-height: 80px;">
            <small>SSDMI</small>
        </div>

        <div class="mb-3">
            <input type="text" class="form-control" placeholder="🔍 Search" />
        </div>
        @if (Auth::check())
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
                @php
                $dashboardRoute = '#';
                if (Auth::user()->role == 'admin') {
                $dashboardRoute = route('admin.dashboard');
                } elseif (Auth::user()->role == 'fakultas') {
                $dashboardRoute = route('fakultas.dashboard');
                } elseif (Auth::user()->role == 'departemen') {
                $dashboardRoute = route('departemen.dashboard');
                } else {
                $dashboardRoute = route('user.dashboard');
                }
                @endphp
                <a href="{{ $dashboardRoute }}" class="nav-link text-white">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>
                @if (Auth::user()->role == 'admin')
            <!-- ADMIN MENU -->
            <li class="nav-item mb-2">
                <a href="{{ route('template-surat.index') }}" class="nav-link text-white">
                    <i class="fas fa-file-alt me-2"></i> Template Surat
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('daftar-user.index') }}" class="nav-link text-white">
                    <i class="fas fa-user me-2"></i> Daftar User
                </a>
            </li>
            <li class="nav-item mb-2">
                <a href="{{ route('content-welcome.index') }}" class="nav-link text-white">
                    <i class="fas fa-file-alt me-2"></i> Konten Welcome
                </a>
            </li>
            @elseif (Auth::user()->role == 'fakultas' || Auth::user()->role == 'departemen')
            <!-- FAKULTAS & DEPT MENU -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#submenuRegistrasi" role="button" aria-expanded="false" aria-controls="submenuSurat">
                    <span><i class="fas fa-file-alt me-2"></i> Registrasi</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse ps-4" id="submenuRegistrasi">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.surat_keluar.index') }}" class="nav-link text-white">No Surat Keluar</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">KA-JRA-SKKA</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Berkas</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Penerimaan Arsip</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Pembuatan Arsip</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Pembuatan Arsip SK</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#submenuS1" role="button" aria-expanded="false" aria-controls="submenuSurat">
                    <span><i class="fas fa-file-alt me-2"></i> Layanan S1</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse ps-4" id="submenuS1">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.tunjanganAnak.index') }}" class="nav-link text-white">Surat Tunjangan Anak</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.suratKeterangan.index') }}" class="nav-link text-white">Surat Keterangan Aktif</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.suratCuti.index') }}" class="nav-link text-white" data-bs-toggle="" aria-expanded="false">Surat Cuti Mahasiswa</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.perpanjangMS.index') }}" class="nav-link text-white">Surat Perpanjang Masa Studi</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.pengunduranMhs.index') }}" class="nav-link text-white">Surat Pengunduran Diri Mahasiswa</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.ketAktif.index') }}" class="nav-link text-white">Surat Keterangan Aktif Setelah Cuti</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.rekomenMagang.index') }}" class="nav-link text-white">Surat Rekomendasi Magang</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('fakultas.kampusMengajar.index') }}" class="nav-link text-white">Surat Rekomendasi Kampus Mengajar</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('template-surat.download') }}" class="nav-link text-white">Download Template Surat</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#submenuSurat" role="button" aria-expanded="false" aria-controls="submenuSurat">
                    <span><i class="fas fa-file-alt me-2"></i> Layanan S2/S3</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse ps-4" id="submenuSurat">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a href="" class="nav-link text-white">Surat Sidang Komisi</a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link text-white">SK Komisi Pembimbing</a>
                        </li>
                        <li class="nav-item">
                            <a href="" class="nav-link text-white">Surat Cuti Mahasiswa</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Surat Keterangan Aktif Setelah Cuti</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Surat Keterangan Aktif Mahasiswa</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Surat Tunjangan Anak</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#submenuLayanan" role="button" aria-expanded="false" aria-controls="submenuSurat">
                    <span><i class="fas fa-file-alt me-2"></i> Layanan Lainnya</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse ps-4" id="submenuLayanan">
                    <ul class="nav flex-collum">
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Surat Tugas</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">SK Dekan</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Pengesahan Dokumen</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Download Template Surat</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#submenuLaporan" role="button" aria-expanded="false" aria-controls="submenuSurat">
                    <span><i class="fas fa-file-alt me-2"></i> Laporan</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse ps-4" id="submenuLaporan">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Daftar Arsip Aktif</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Daftar Berkas yang Melewati Masa Aktif</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Daftar Usul Penyerahan Arsip Statis</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Daftar Usul Arsip Musnah</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">Rekap Arsip</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#submenuBAP" role="button" aria-expanded="false" aria-controls="submenuSurat">
                    <span><i class="fas fa-file-alt me-2"></i> BAP</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse ps-4" id="submenuBAP">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">BAP Pemindahan Arsip</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">BAP Pemusnahan Arsip</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="" class="nav-link text-white">BAP Penyerahan Arsip</a>
                        </li>
                    </ul>
                </div>
            </li>
            @else
            <!-- USER MENU -->
            <li class="nav-item mb-2">
                <a class="nav-link text-white d-flex justify-content-between align-items-center"
                    data-bs-toggle="collapse" href="#submenuSurat" role="button" aria-expanded="false" aria-controls="submenuSurat">
                    <span><i class="fas fa-file-alt me-2"></i> Pengajuan Surat</span>
                    <i class="fas fa-chevron-down"></i>
                </a>
                <div class="collapse ps-4" id="submenuSurat">
                    <ul class="nav flex-column">
                        <!-- Program Sarjana -->
                        <li class="nav-item">
                            <a class="nav-link text-white d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#submenuSarjana" role="button" aria-expanded="false">
                                <span>Program Sarjana</span>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <div class="collapse ps-4" id="submenuSarjana">
                                <ul class="nav flex-column">
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.tunjangan.index') }}" class="nav-link text-white">Surat Tunjangan Anak</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.keterangan.index') }}" class="nav-link text-white">Surat Keterangan Aktif</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.cuti.index') }}" class="nav-link text-white" data-bs-toggle="" aria-expanded="false">Surat Cuti Mahasiswa</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.perpanjang.index') }}" class="nav-link text-white">Surat Perpanjang Masa Studi</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.pengunduran.index') }}" class="nav-link text-white">Surat Pengunduran Diri Mahasiswa</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.ketAktif.index') }}" class="nav-link text-white">Surat Keterangan Aktif Setelah Cuti</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.rekomenMagang.index') }}" class="nav-link text-white">Surat Rekomendasi Magang</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="{{ route('surat.kampusMengajar.index') }}" class="nav-link text-white">Surat Rekomendasi Kampus Mengajar</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <!-- Program Pascasarjana -->
                        <li class="nav-item">
                            <a class="nav-link text-white d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" href="#submenuPascasarjana" role="button" aria-expanded="false">
                                <span>Program Pascasarjana</span>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <div class="collapse ps-4" id="submenuPascasarjana">
                                <ul class="nav flex-column">
                                    <li class="nav-item">
                                        <a href="" class="nav-link text-white">Surat Sidang Komisi</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="" class="nav-link text-white">SK Komisi Pembimbing</a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="" class="nav-link text-white">Surat Cuti Mahasiswa</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="" class="nav-link text-white">Surat Keterangan Aktif Setelah Cuti</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="" class="nav-link text-white">Surat Keterangan Aktif Mahasiswa</a>
                                    </li>
                                    <li class="nav-item mb-1">
                                        <a href="" class="nav-link text-white">Surat Tunjangan Anak</a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item mb-2">
                <a href="#" class="nav-link text-white">
                    <i class="fas fa-history me-2"></i> History Surat
                </a>
            </li>
            <!-- <li class="nav-item mb-2">
                <a href="#" class="nav-link text-white">
                    <i class="fas fa-user me-2"></i> Profile
                </a>
            </li> -->
            @endif
            <li class="nav-item mt-auto">
                <a href="{{ route('logout') }}" class="nav-link text-white">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
            </li>
        </ul>
        @endif
    </div>

    {{-- Main Content --}}
    <div class="flex-grow-1 p-4">
        @yield('content')
    </div>

    <footer></footer>

    {{-- stack : tidak wajib diisi oleh view yg extends nya (optional), kalau yield wajib diisi oleh view extends nya --}}
    @stack('script')
</body>

</html>