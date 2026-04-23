<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="./vendor/bs/bs.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Retensi Arsip</title>
    <link rel="icon" href="{{ asset('image/logo2.png') }}">
    <style>
    .hero-section {
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                    url('https://secondnewsupdate.co.id/wp-content/uploads/2025/03/IMG-20250326-WA0157.jpg');
        
        background-size: cover;
        background-position: center;
        
        height: 100vh; 
        width: 100%;

        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .text-white {
        color: white !important;
    }
</style>

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <!--judul navbar-->
      <a class="navbar-brand" href="#"> <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/b4/BPJS_Kesehatan_logo.svg/960px-BPJS_Kesehatan_logo.svg.png" alt="bootstrap " width="100px" height="auto"></a>
      <h3 class="display-9 fw-bold mb-0">Selamat Datang Disini</h3>
    <!--end-->
    <!--tombol tampilan-->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <!--end-->
    <!--isi navbar-->
    <div class="collapse navbar-collapse" id="navbarNav">
      
    </div>
  </div>
</nav>

<div class="hero-section">
    <div class="content-tengah">
        <h1 class="text-white display-4 fw-bold">Selamat Datang</h1>
        
        <div class="mt-4">
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg me-2">Log in</a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg me-2">Register</a>
            @endif
        </div>
    </div>
</div>


    </body>
    </html>
                   