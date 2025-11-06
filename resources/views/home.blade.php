<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frame Layout Lengkap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .frame {
            border: 1px solid #fff;
            padding: 15px;
            text-align: center;
            background-color: #FFE4D6; /* warna peach muda */
            min-height: 120px;
        }
        .header-frame {
            background-color: #F97316; /* oranye terang */
            color: white;
            font-weight: bold;
        }
        /* Animasi teks berkedip */
        .blink {
            animation: blink 1s infinite;
        }
        @keyframes blink {
            0% { opacity: 1; }
            50% { opacity: 0; }
            100% { opacity: 1; }
        }
    </style>
</head>
<body class="p-4">

<div class="container text-center">
    {{-- Baris 1: Header --}}
    <div class="row mb-2">
        <div class="col-12 frame header-frame">
            First Frame: Name and address <br>
            <strong>Nama:</strong> Pramadhan Dwiki <br>
            <strong>Alamat:</strong> MercuBuana
        </div>
    </div>

    {{-- Baris 2 --}}
    <div class="row mb-2">
        <div class="col-md-6 frame">
            <strong>Second frame</strong><br>
            <ul class="text-start d-inline-block">
                <li>HTML, CSS, JavaScript</li>
                <li>Bootstrap Framework</li>
                <li>Laravel & PHP</li>
                <li>Database MySQL</li>
            </ul>
        </div>

        <div class="col-md-6 frame">
    <strong>Third frame</strong><br>
    <p class="mb-2">Links to favourite sites:</p>
    <div class="d-flex flex-wrap justify-content-center gap-2">
        <a href="https://www.google.com" target="_blank" class="btn btn-outline-primary btn-sm">🌐 Google</a>
        <a href="https://www.github.com" target="_blank" class="btn btn-outline-dark btn-sm">💻 GitHub</a>
        <a href="https://getbootstrap.com" target="_blank" class="btn btn-outline-info btn-sm">🎨 Bootstrap</a>
        <a href="https://laravel.com" target="_blank" class="btn btn-outline-danger btn-sm">🔥 Laravel</a>
    </div>
</div>


 {{-- Baris 3 --}}
<div class="row">
    <!-- Fourth Frame -->
    <div class="col-md-4 frame d-flex flex-column justify-content-center align-items-center">
        <strong class="mb-2">Fourth frame</strong>
        <marquee behavior="scroll" direction="left" scrollamount="4" width="90%">
            Selamat datang di halaman latihan Bootstrap & Blade Laravel! <br>
            Belajar membuat layout modern dan responsif. <br>
            Nikmati pengalaman coding yang menyenangkan 🚀
        </marquee>
    </div>

    <!-- Fifth Frame -->
<div class="col-md-4 frame d-flex justify-content-center align-items-center">
    <div class="card shadow-lg border-0" style="background-color:#FFF7ED; width:100%; max-width:280px; border-radius:15px;">
        <div class="card-body text-center">
            <h5 class="card-title text-warning fw-bold mb-3">⏰ Reminder</h5>
            <p class="card-text text-danger fw-semibold blink mb-2">
                Jangan lupa submit tugas tepat waktu!
            </p>
            <p class="card-text text-secondary mb-2">
                Selalu periksa kembali hasil pekerjaanmu.
            </p>
            <p class="card-text text-success fw-medium">
                Konsistensi adalah kunci keberhasilan 💪
            </p>
        </div>
    </div>
</div>


    <!-- Sixth Frame -->
    <div class="col-md-4 frame d-flex flex-column justify-content-center align-items-center">
        <strong class="mb-2">Sixth frame</strong>
        <img src="images/Cuplikan layar 2025-11-01 164016.png" 
             alt="Image" 
             class="img-fluid rounded shadow-sm" 
             style="max-height: 180px; object-fit: cover;">
    </div>


    <div class="d-flex justify-content-between align-items-center mt-4">
    <a href="#" class="btn btn-outline-secondary px-4 disabled">← Previous</a>
    <a href="{{ route('page2') }}" class="btn btn-warning text-white px-4">Next →</a>
</div>


</div>


</body>
</html>
