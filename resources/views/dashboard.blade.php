@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
        <div class="bg-gradient-to-r from-gray-1200 to-gray-600 p-8 rounded-lg shadow-lg text-center mb-6 font-bold">
            <h1 class="text-3xl mb-2">Hoş Geldiniz!</h1>
            <p class="text-xl font-light">Favori oyunlarınızı keşfedin ve yorumlarınızı paylaşın!</p>
        </div>

        <!-- Dashboard Cards Container -->
        <div class="flex flex-wrap gap-6 justify-center">
            <!-- Favori Oyunlar Kartı -->
            <div class="card flex-1 min-w-[280px] max-w-[400px] cursor-pointer border border-gray-500 bg-transparent" onclick="location.href='{{ route('favorites.show') }}'">
                <h3 class="text-[#00aaff] text-2xl font-semibold mb-4">Favori Oyunlar</h3>
                <p class="text-lg mb-4 text-gray-300">Favori oyunlarınızı görmek ve yeni oyunlar eklemek için tıklayın.</p>
                <a href="{{ route('favorites.show') }}" class="btn-primary inline-block no-underline">
                    Favori Oyunları Görüntüle
                </a>
            </div>

            <!-- Yorumlar Kartı -->
            <div class="card flex-1 min-w-[280px] max-w-[400px] cursor-pointer border border-gray-500 bg-transparent" onclick="location.href='{{ route('reviews.my') }}'">
                <h3 class="text-[#00aaff] text-2xl font-semibold mb-4">Yorumlar</h3>
                <p class="text-lg mb-4 text-gray-300">Yorumlarınızı gözden geçirin ve yeni yorumlar ekleyin.</p>
                <a href="{{ route('reviews.my') }}" class="btn-primary inline-block no-underline">
                    Yorumlarımı Görüntüle
                </a>
            </div>
        </div>
    </div>
@endsection
