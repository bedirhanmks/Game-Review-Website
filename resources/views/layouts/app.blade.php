<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>{{ config('app.name', 'Oyun Yorumlama ve Değerlendirme') }}</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
    
    <!-- Bootstrap 5.3 -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap Icons -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
      rel="stylesheet"
    />

    <!-- Font Awesome Icons -->
    <link
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
      rel="stylesheet"
    />

    <!-- Swiper CSS -->
    <link href="https://unpkg.com/swiper/swiper-bundle.min.css" rel="stylesheet" />
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <!-- Laravel Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
      /* Animasyonlu Gradient Arka Plan */
      @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
      }

      body.animated-bg {
        /* mevcut gradient animasyonun */
        margin: 0;
        height: 100vh;
        position: relative;
        background: linear-gradient(270deg, #0c0e1a, #1a203d, #2a3058);
        background-size: 600% 600%;
        animation: gradientShift 25s ease infinite;
        background-attachment: fixed;
        background-repeat: no-repeat;

        color: #e0e0e0;
        font-family: 'Montserrat', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
        z-index: 1;
      }

      body.animated-bg::before {
        content: "";
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        pointer-events: none;
        z-index: -1; /* Arka planda kalması için */
        opacity: 1;
        background-image: url("/images/arcade.png");
        background-size: 250px 250px;
        filter: drop-shadow(0 0 1.5px rgba(0, 0, 0, 0.07)) brightness(1);
      }

      @keyframes bgSlide {
        0% {
          background-position: 0 0;
        }
        50% {
          background-position: 450px 450px; /* Daha uzun hareket mesafesi */
        }
        100% {
          background-position: 0 0;
        }
      }

      @keyframes pulseFade {
        0%, 100% {
          opacity: 0.1; /* Daha belirgin görünürlük */
        }
        50% {
          opacity: 0.2; /* Görünürlüğü artır */
        }
      }


      /* Video container önceliği */
      .video-container {
        position: relative;
        z-index: 10;
      }

      .video-container iframe {
        position: relative;
        z-index: 10;
        border-radius: 15px;
      }



      /* Linkler */
      a {
        color: #00d4ff; /* canlı mavi */
        font-weight: 600;
        text-decoration: none;
        transition: color 0.3s ease;
      }

      a:hover {
        color: rgba(23, 119, 148, 0.74);
        text-decoration: underline;
      }

      /* Navbar & Header */
      nav {
        background-color: rgba(18, 18, 18, 0.8);
        backdrop-filter: blur(10px);
        border-bottom: 2px solid #00aaff99; /* neon mavinin yarısı şeffaflık */
        color: #e0e0e0;
        box-shadow: 0 2px 8px rgba(0, 170, 255, 0.15); /* neonun yarısı opacity */
        position: sticky;
        top: 0;
        z-index: 100;
      }

      /* Butonlar */
      .btn-primary {
        background: linear-gradient(135deg, #00aaffcc, #33cfff66); /* neonun şeffaf hali */
        color: rgb(223, 223, 223);
        font-weight: 700;
        padding: 10px 24px;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        box-shadow: 0 6px 12px rgba(0, 170, 255, 0.2); /* opacity azaltıldı */
        transition: all 0.3s ease;
      }

      .btn-primary:hover {
        background: linear-gradient(135deg, #33cfff66, #00aaffcc);
        color: #fff;
        box-shadow: 0 8px 18px rgba(0, 170, 255, 0.15);
      }

      /* Kartlar */
      .card {
        background-color: rgba(20, 30, 40, 0.85);
        color: #cde7f0;
        border-radius: 14px;
        padding: 18px;
        box-shadow: 0 0 4px #33cfff66, 0 0 10px #33cfff44; /* neonun opacity azaltıldı */
        border: 1.2px solid #33cfff66;
        transition: box-shadow 0.25s ease, transform 0.25s ease;
      }

      .card:hover {
        box-shadow: 0 6px 14px rgba(0, 170, 255, 0.15);
        transform: translateY(-5px);
      }

      .card h3 {
        color: #00aaff;
      }

      /* Form alanları */
      input,
      textarea,
      select {
        background-color: rgba(50, 50, 50, 0.6);
        color: #fff;
        border: 1px solid #00aaff99;
        border-radius: 8px;
        padding: 10px 14px;
        transition: 0.3s ease;
      }

      input:focus {
        border-color: #33cfff66;
        box-shadow: 0 0 6px rgba(0, 170, 255, 0.15);
        outline: none;
      }

      /* Scrollbar */
      ::-webkit-scrollbar-thumb {
        background: #00aaff99;
        border-radius: 10px;
        border: 2px solid #121212;
      }
    </style>
</head>
<body class="font-sans antialiased animated-bg">
    <div class="min-vh-100 d-flex flex-column">
        {{-- Navigation --}}
        @include('layouts.navigation')

        {{-- Header --}}
        @isset($header)
        <header class="bg-white shadow-sm">
            <div class="container py-4">
                {{ $header }}
            </div>
        </header>
        @endisset

        <!-- Page Content -->
        <main class="flex-grow-1">
            @yield('content')
        </main>

        {{-- Footer --}}
        @include('layouts.footer')
    </div>
</body>
<!-- Popup mesaj kutusu -->
<div id="popupMessage" class="popup-message" style="display: none;"></div>

<style>
    .popup-message {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #00c853;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: bold;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.3s ease-in-out;
    }

    .popup-message.show {
        display: block;
        opacity: 1;
    }

    #alert-flash {
        position: fixed;
        top: 40px;
        right: 20px;
        z-index: 1050; /* Bootstrap modal vs üstünde olması için */
        width: auto;
        max-width: 350px;
    }
</style>

<script>
    function showPopupMessage(message, bgColor = '#00c853') {
        const popup = document.getElementById('popupMessage');
        popup.textContent = message;
        popup.style.backgroundColor = bgColor;
        popup.classList.add('show');

        setTimeout(() => {
            popup.classList.remove('show');
            setTimeout(() => {
                popup.style.display = 'none';
            }, 300);
        }, 3000);
    }

    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            showPopupMessage("{{ session('success') }}", '#00c853');
        @elseif(session('error'))
            showPopupMessage("{{ session('error') }}", '#d32f2f');
        @elseif(session('message'))
            showPopupMessage("{{ session('message') }}", '#0288d1');
        @endif
    });
</script>



<script>
    document.addEventListener('DOMContentLoaded', function () {
        const alertFlash = document.getElementById('alert-flash');
        if(alertFlash){
            setTimeout(() => {
                // Bootstrap 5 alert fade out için
                const alert = bootstrap.Alert.getOrCreateInstance(alertFlash.querySelector('.alert'));
                alert.close();
            }, 4000); // 4 saniye sonra kaybolur
        }
    });
</script>

</body>
</html>
