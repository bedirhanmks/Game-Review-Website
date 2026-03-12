<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Paneli</title>

    <link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    
    <!-- Bootstrap Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap Icons CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Material Design Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/mdb-ui-kit/css/mdb.min.css" rel="stylesheet" />

    <!-- Font Awesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Swiper CSS -->
    <link href="https://unpkg.com/swiper/swiper-bundle.min.css" rel="stylesheet" />

    <!-- Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    
    <!-- Bootstrap JS (Tooltip için) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    
<style>
    /* Sayfa tamamında boşluk olmaması için flex yapısında ayar */
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Sidebar'ı ekranın sol tarafına sabitlemek ve navbar'dan sonra başlatmak */
    .sidebar {
        position: fixed; /* Ekrana sabitle */
        top: 4rem; /* Navbar'ın yüksekliği (top: 16px gibi) */
        left: 0;
        bottom: 0;
        height: calc(100vh - 4rem); /* Navbar yüksekliğini çıkararak tam ekran boyutu */
    }

    /* Footer'ın en alta sabitlenmesi için */
    footer {
        margin-top: auto;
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
    
    
</head>
<body class="font-sans antialiased bg-gray-100 min-h-screen flex flex-col">
    {{-- Navbar --}}
    @include('layouts.navigation')

    {{-- Sayfa içeriği: Sidebar + Ana İçerik --}}
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="w-64 bg-gray-800 text-white sidebar fixed top-16 left-0 bottom-0"> <!-- Navbar'dan sonra başlasın -->
            <div class="p-4 font-bold text-lg border-b border-gray-700">Admin Paneli</div>
            <ul class="space-y-2 px-4 mt-4">
                <li>
                    <a href="{{ route('admin.reviews.index') }}" class="block py-2 rounded px-2">
                        <i class="bi bi-chat-left-text-fill me-2"></i> Yorumları Yönet
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.games.index') }}" class="block py-2 rounded px-2">
                        <i class="bi bi-controller me-2"></i> Oyunları Yönet
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="block py-2 rounded px-2">
                        <i class="bi bi-person-lines-fill me-2"></i> Kullanıcıları Yönet
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.stats') }}" class="block py-2 rounded px-2">
                        <i class="bi bi-bar-chart-fill me-2"></i> İstatistikler
                    </a>
                </li>
            </ul>
        </aside>

        {{-- Ana içerik --}}
        <main class="flex-1 p-6 ml-64"> <!-- Sidebar'dan 64px kadar margin bırakıyoruz -->
            @yield('content')
        </main>
    </div>

    {{-- Footer --}}
    @include('layouts.footer')
</body>

</html>
