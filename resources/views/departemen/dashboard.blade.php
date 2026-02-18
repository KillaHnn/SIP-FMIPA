@extends('layout.template')

@section('content')
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background-color: #f1f6fd;
        }

        .card-box {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .btn-darkblue {
            background-color: #003366;
            color: white;
            font-weight: bold;
        }

        .btn-darkblue:hover {
            background-color: #00284d;
        }

        .red-links a {
            color: red;
            margin-right: 10px;
            text-decoration: none;
        }

        .red-links a:hover {
            text-decoration: underline;
        }

        .footer {
            font-size: 14px;
            color: #6c757d;
            margin-top: 50px;
        }
    </style>
</head>

<body>
<div class="container py-5">
    <div class="card-box">
      <h3 class="fw-semibold mb-4">Selamat Datang</h3>

      <a href="#" class="btn btn-darkblue btn-lg mb-4 px-4">
        SISTEM INFORMASI LAYANAN ADMINISTRASI TERPADU - SSDMI IPB
      </a>

      <div class="my-3">
        <img src="https://ipb.ac.id/assets/images/logo-ipb.png" alt="IPB Logo" width="100">
      </div>
    </div>

    <div class="mt-5 px-2">
      <p><strong>Daftar Usulan Pembuatan Surat S1:</strong></p>
      <div class="red-links mb-3">
        <a href="#">Ket Aktif</a>
        <a href="#">Ket Tunjangan</a>
        <a href="#">Undur Diri</a>
        <a href="#">Rekomendasi Kampus Mengajar</a>
        <a href="#">Perpanjangan Studi</a>
      </div>

      <p><strong>Daftar Usulan Pembuatan Surat S2/S3:</strong></p>
      <div class="red-links mb-3">
        <a href="#">Sidkom</a>
        <a href="#">Ket Aktif</a>
        <a href="#">Aktif Kembali</a>
        <a href="#">SK Komisi</a>
      </div>

      <p><strong>Daftar Usulan Surat Lainnya:</strong></p>
      <div class="red-links mb-3">
        <a href="#">Surat Tugas</a>
        <a href="#">SK Dekan</a>
        <a href="#">Pengesahan</a>
      </div>
    </div>

    <div class="footer text-center">
      &copy; 2022 - SSDMI - IPB
    </div>
  </div>
</body>

</html>
@endsection