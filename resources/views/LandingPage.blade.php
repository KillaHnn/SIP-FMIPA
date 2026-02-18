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
      font-family: 'Segoe UI', sans-serif;
    }
    .hero-box {
      background-color: #ffffff;
      border-radius: 12px;
      padding: 50px 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.05);
      text-align: center;
    }
    .btn-darkblue {
      background-color: #003366;
      color: white;
    }
    .btn-darkblue:hover {
      background-color: #00274d;
    }
    .footer {
      font-size: 14px;
      color: #6c757d;
      margin-top: 40px;
    }
  </style>
</head>

<body>
    <div class="container min-vh-100 d-flex flex-column justify-content-center align-items-center">
        <div class="hero-box w-100 w-md-75 w-lg-50">
            <a href="#" class="btn btn-darkblue btn-lg mb-4 px-5 fw-bold">
                SISTEM PERSURATAN ONLINE
            </a>
            <h3 class="mb-1 fw-semibold">Selamat Datang</h3>
            <p class=" fw-bold mb-4">{{ Auth::user()->username }}</p>
            <h4 class="fw-bold">SSDMI - IPB UNIVERSITY</h4>
        </div>
        <div class="footer mt-4">
            &copy; 2026 - SSDMI - IPB
        </div>
    </div>
</body>

</html>

@endsection