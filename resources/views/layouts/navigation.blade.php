<nav x-data="{ open: false }" class="bg-[rgba(10,10,20,0.95)] backdrop-blur border-b-2 border-[#00d4ff] sticky top-0 z-50 text-[#00e5ff] font-sans">
    <!-- Alpine.js CDN -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <div class="mx-auto px-4 sm:px-12">
        <div class="flex justify-between h-20 items-center">
            <!-- Logo ve Desktop Link -->
            <div class="flex items-center">
                <a href="{{ route('games.index') }}">
                    <img src="{{ asset('images/logo2.png') }}" alt="Logo" class="logo-image block h-20 p-1" />
                </a>
            </div>

            <style>
                img {
                    height: 120px; /* Burada istediğiniz boyutları belirleyebilirsiniz */
                    width: 180px;
                }
            </style>

            <!-- Orta Arama Çubuğu (Desktop) -->
            <div class="w-1/2 flex justify-center">
                <form class="w-full max-w-[450px] d-flex position-relative" id="game-search-form" role="search">
                    <input 
                        id="game-search-input"
                        class="form-control form-control-sm me-2 py-1 px-4 rounded-full bg-[rgba(30,30,40,0.95)] border border-[#00d4ff] text-[#00e5ff] placeholder-[#00e5ff] focus:outline-none focus:border-[#00aaff] focus:shadow-[0_0_8px_#00aaff]"
                        type="search" 
                        placeholder="Oyun Ara..." 
                        aria-label="Search" 
                        autocomplete="off"
                    >
                    <div id="search-results" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
                </form>
            </div>
            
           <!-- Sağ Taraf: Dashboard + Kullanıcı veya Giriş / Kayıt -->
            <div class="hidden sm:flex items-center gap-4 font-sans font-medium text-[#00d4ff]">
                <a href="{{ route('dashboard') }}" 
                    class="no-underline hover:text-[#00aaff] {{ request()->routeIs('dashboard') ? 'underline' : '' }}">
                    {{ __('Kontrol Paneli') }}
                </a>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-[#00e5ff] bg-transparent hover:text-[#00aaff] focus:outline-none transition duration-150 ease-in-out no-underline">
                                <div>{{ Auth::user()->name }}</div>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link href="{{ route('profile.edit') }}">
                                {{ __('Profil') }}
                            </x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Çıkış Yap') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-[#00e5ff] font-medium hover:text-[#00aaff] no-underline">Giriş Yap</a>
                    <a href="{{ route('register') }}" class="text-[#00e5ff] font-medium hover:text-[#00aaff] no-underline">Kayıt Ol</a>
                @endguest
            </div>

            <!-- Hamburger Menü Butonu (Mobilde Göster) -->
            <div class="sm:hidden flex items-center">
                <button @click="open = !open" 
                    class="inline-flex items-center justify-center p-2 rounded-md text-[#00e5ff] hover:text-[#00aaff] hover:bg-[#002233] focus:outline-none focus:bg-[#002233] focus:text-[#00aaff] transition duration-150 ease-in-out"
                    aria-label="Toggle menu"
                    :aria-expanded="open.toString()">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Mobil Menü -->
    <div 
      :class="open ? 'block' : 'hidden sm:hidden'" 
      class="bg-[rgba(10,10,20,0.95)] border-t border-[#00d4ff] text-[#00e5ff] font-sans px-4 pt-4 pb-2"
    >
        <div class="space-y-1">
            <a href="{{ route('dashboard') }}" class="block py-2 hover:underline {{ request()->routeIs('dashboard') ? 'underline' : '' }}">
                Kontrol Paneli
            </a>
        </div>

        <!-- Arama Mobilde de görünmesi için -->
        <div class="my-3">
            <form id="game-search-form-mobile" role="search">
                <input
                    id="game-search-input-mobile"
                    class="form-control form-control-sm me-2 py-1 px-3 rounded-full bg-[rgba(30,30,40,0.95)] border border-[#00d4ff] text-[#00e5ff] placeholder-[#66f0ff] focus:outline-none focus:border-[#00aaff] focus:shadow-[0_0_8px_#00aaff] w-full"
                    type="search"
                    placeholder="Oyun Ara..."
                    aria-label="Search"
                    autocomplete="off"
                >
                <div id="search-results-mobile" class="list-group position-absolute w-100" style="z-index: 1000;"></div>
            </form>
        </div>

        @auth
            <div class="border-t border-[#00d4ff] pt-4 pb-1">
                <div class="font-medium text-base">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-[#66f0ff]">{{ Auth::user()->email }}</div>
                <div class="mt-3 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block py-2 hover:underline">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a href="{{ route('logout') }}" class="block py-2 hover:underline"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Çıkış Yap
                        </a>
                    </form>
                </div>
            </div>
        @else
            <div class="border-t border-[#00d4ff] pt-4 pb-1">
                <a href="{{ route('login') }}" class="block text-[#00e5ff] hover:underline">Giriş Yap</a>
                <a href="{{ route('register') }}" class="block text-[#00e5ff] hover:underline">Kayıt Ol</a>
            </div>
        @endauth
    </div>
</nav>

<script>
// Arama ile ilgili mevcut script (aynı kalabilir)
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('game-search-input');
    const resultsList = document.getElementById('search-results');
    const searchInputMobile = document.getElementById('game-search-input-mobile');
    const resultsListMobile = document.getElementById('search-results-mobile');

    function searchGames(query, resultsContainer) {
        if (query.length === 0) {
            resultsContainer.innerHTML = '';
            return;
        }

        fetch(`/search-games?q=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(data => {
                resultsContainer.innerHTML = '';

                if (data.length === 0) {
                    const li = document.createElement('li');
                    li.className = 'list-group-item text-muted';
                    li.textContent = 'Sonuç bulunamadı';
                    resultsContainer.appendChild(li);
                    return;
                }
                data.forEach(game => {
                    const a = document.createElement('a');
                    a.href = `/games/${game.id}`;
                    a.className = 'list-group-item list-group-item-action d-flex align-items-center gap-2';

                    const img = document.createElement('img');
                    const imageUrl = `/storage/games/${game.image}`;
                    img.src = imageUrl ? imageUrl : 'https://via.placeholder.com/150';
                    img.alt = game.title;
                    img.style.width = '40px';
                    img.style.height = '40px';
                    img.style.objectFit = 'cover';
                    img.className = 'rounded';

                    const span = document.createElement('span');
                    span.textContent = game.title;

                    a.appendChild(img);
                    a.appendChild(span);
                    resultsContainer.appendChild(a);
                });
            });
    }

    searchInput.addEventListener('input', () => {
        searchGames(searchInput.value.trim(), resultsList);
    });
    searchInputMobile.addEventListener('input', () => {
        searchGames(searchInputMobile.value.trim(), resultsListMobile);
    });

    document.addEventListener('click', function (e) {
        if (!searchInput.contains(e.target) && !resultsList.contains(e.target)) {
            resultsList.innerHTML = '';
        }
        if (!searchInputMobile.contains(e.target) && !resultsListMobile.contains(e.target)) {
            resultsListMobile.innerHTML = '';
        }
    });
});
</script>
