@extends('layouts.app')

@section('content')
<div class="min-h-screen py-6 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-semibold text-cyan-400 mb-8 text-center">Favori Oyunlarınız</h1>
    
        <!-- Sayfalama ve Sayfa Başına Gösterme Seçeneklerini Sağ Üste Yerleştiriyoruz -->
        <div class="flex justify-end mb-3">
            <form method="GET" action="{{ route('favorites.show') }}" class="flex items-center">
                <label for="per_page" class="text-gray-300 mr-3">Sayfa Başına Göster:</label>
                <select name="per_page" class="bg-gray-700 text-gray-200 py-2 px-4 rounded-lg focus:outline-none" onchange="this.form.submit()">
                    <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                    <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
                </select>
            </form>
        </div>

    @if($favorites->isEmpty())
        <p class="text-center text-gray-400">Henüz favori oyun eklemediniz.</p>
    @else
        <div>
            @foreach($favorites as $game)
                <div class="bg-gray-800 rounded-xl shadow-lg p-6 mb-6 hover:bg-gray-700 transition duration-300">
                    <div class="flex space-x-10 items-start">
                        <!-- Oyun Resmi -->
                        <div class="bg-gray-800 text-gray-100 rounded-lg shadow-lg p-2 hover:bg-gray-700 transition duration-300 flex items-center justify-center w-32 h-32">
                            @if ($game->image)
                                <img src="{{ asset('storage/'.$game->image) }}" alt="{{ $game->title }}" 
                                    class="h-full rounded-lg" 
                                    style="object-fit: contain; background-color: #1f2937;">
                            @else
                                <img src="https://via.placeholder.com/150" alt="Placeholder" 
                                    class="h-full rounded-lg" 
                                    style="object-fit: contain; background-color: #1f2937;">
                            @endif
                        </div>

                        <!-- Oyun Bilgileri Sağ Tarafa Yerleştiriliyor -->
                        <div class="flex-1 flex flex-col">
                            <h3 class="text-2xl font-semibold mb-4 text-cyan-400">
                                <a href="{{ route('games.show', $game->id) }}" class="no-underline hover:underline">
                                    {{ $game->title }}
                                </a>
                            </h3>
                            <p class="text-lg mb-4 text-gray-300">{{ $game->description }}</p>
                            <div class="flex justify-between items-center">
                                <!-- Favoriye ekleme veya kaldırma butonu -->
                                <form action="{{ route('favorites.toggle', $game->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="bg-red-600 hover:bg-red-700 py-2 px-4 rounded-lg shadow-md transition duration-300 text-white">
                                        @if($user->favoriteGames()->where('game_id', $game->id)->exists())
                                            Favorilerden Kaldır
                                        @else
                                            Favorilere Ekle
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>


        <!-- Sayfalama bağlantısını sağ üst köşeye yerleştiriyoruz -->
        <div class="flex justify-end mt-6 relative" style="z-index: 10;">
            <div class="text-gray-400">
                {{ $favorites->links() }}
            </div>
        </div>
    @endif
</div>
@endsection

