<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Penyuratan - Welcome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            padding: 0;
            background: url("{{ asset('images/Gedung_SSDMI.jpeg') }}") no-repeat center center;
            background-size: cover;
            font-family: sans-serif;
            overflow-y: auto;
        }

        .content-container {
            background: rgba(255, 255, 255, 0.80);
            margin: 2rem auto;
            max-width: 900px;
            padding: 2rem;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
            max-height: 90vh;
        }

	.logo-container {
	    display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 2rem;
            margin-bottom: 1rem;
            align-items: center;
	}

	.logo {
	    height: 75px;
	}

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }
	
	.custom-button-container {
            text-align: center;
            margin-top: 1.5rem; /* mt-6 */
            display: flex;
            justify-content: center;
            gap: 1rem; /* space-x-4 */
        }
        .custom-button {
            background-color: #6b46c1; /* bg-purple-700 */
            color: white;
            padding: 0.5rem 1.5rem; /* py-2 px-6 */
            border-radius: 0.375rem; /* rounded */
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-family: sans-serif;
            font-size: 1rem;
        }
        .custom-button:hover {
            background-color: #5a3ea1; /* bg-purple-800 */
            text-decoration: none;
            color: white;
        }

	.footer {
	    text-align: center;
            margin-top: 2rem;
            color: #6b7280; /* text-gray-500 */
	}

    </style>
</head>

<body>

    <div class="logo-container">
	<img src="{{ asset('images/ipb.png') }}" alt="IPB Logo" class="logo">
	<img src="{{ asset('images/SSDMI.png') }}" alt="SSDM Logo" class="logo">
    </div>

    <div class="content-container">
        <!-- Bagian Header (hanya sekali) -->
        <div class="header">
            <h2>SELAMAT DATANG</h2>
            <h1>SISTEM INFORMASI PERSURATAN</h1>
            <h3>SSDMI IPB</h3>
        </div>

        <!-- Ambil data pertama (asumsi jadwal hanya dari satu item pertama) -->
        @if($content->count() > 0)
        @php
        $jadwal = $content->first();
        @endphp

        <div class="info-section mb-4">
            <h2 class="text-center mb-3">INFORMASI</h2>

            <!-- Jadwal Buka -->
            <div class="p-4 bg-gray-100 rounded mb-4">
                <strong>Jadwal Buka</strong><br>
                Hari : {{ $jadwal->jadwal_hari ?? '-' }}<br>
                Jam : {{ $jadwal->jadwal_jam ?? '-' }}<br>
                <span class="text-sm text-gray-500">Libur menyesuaikan</span>
            </div>
        </div>
        @endif

        <!-- Loop untuk semua konten informasi -->
        @foreach($content as $item)
        <div class="p-4 bg-gray-200 rounded mb-4">
            @if(!empty($item->Judul))
            @foreach(explode("\n", $item->Judul) as $titleLine)
            <strong>{{ $titleLine }}</strong><br>
            @endforeach
            @else
            <strong>Belum ada informasi</strong><br>
            @endif

            @if(!empty($item->deskripsi))
            @foreach(explode("\n", $item->deskripsi) as $line)
            <p>{{ $line }}</p>
            @endforeach
            @else
            <p>Belum ada informasi</p>
            @endif
        </div>
        @endforeach
    </div>

	<div class="custom-button-container">
        	<button type="button" class="custom-button"><a href="{{ url('/login') }}" style="color: inherit; text-decoration: none;">Login</a></button>
        	<button type="button" class="custom-button"><a href="{{ url('/register') }}" style="color: inherit; text-decoration: none;">SignUp</a></button>
    	</div>

    	<!-- Footer -->
    	<div class="footer">
        	&copy; 2026 - SSDMI IPB
    	</div>


</body>

</html>
