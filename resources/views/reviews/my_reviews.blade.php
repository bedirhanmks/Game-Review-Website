@extends('layouts.app')

@section('content')
<div class="min-h-screen py-6 sm:px-6 lg:px-8">
    <h2 class="text-4xl font-semibold mb-6 text-center text-blue-400">Yorumlarım</h2>

    <!-- Sayfalama -->
    <div class="flex justify-end mb-3">
        <form method="GET" action="{{ route('reviews.my') }}" class="flex items-center">
            <label for="per_page" class="mr-3 text-gray-300">Sayfa Başına Göster:</label>
            <select name="per_page" class="bg-gray-700 text-white py-2 px-4 rounded-lg focus:outline-none" onchange="this.form.submit()">
                <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15</option>
            </select>
        </form>
    </div>    
    @if (session('success') || session('error'))
        <div id="alert-flash">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show w-100 text-center mt-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show w-100 text-center mt-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Kapat"></button>
                </div>
            @endif
        </div>
    @endif

    @foreach($reviews as $review)
        <div class="bg-gray-800 rounded-xl shadow-lg p-6 mb-6 hover:bg-gray-700 transition duration-300">
            <div class="flex space-x-10 items-start">
                <!-- Oyun Resmi -->
                <div class="bg-gray-800 text-gray-100 rounded-lg shadow-lg p-2 hover:bg-gray-700 transition duration-300 flex items-center justify-center w-32 h-32">
                    @if ($review->game->image)
                        <img src="{{ asset('storage/'.$review->game->image) }}" 
                            class="max-w-full max-h-full object-contain rounded-lg" 
                            alt="{{ $review->game->title }}">
                    @else
                        <img src="https://via.placeholder.com/150" 
                            class="max-w-full max-h-full object-contain rounded-lg" 
                            alt="Placeholder">
                    @endif
                </div>

                <div class="flex-1 flex flex-col">
                    <!-- Oyun ismi ve puan üstte -->
                    @php
                        $score = $review->rating;
                        if ($score >= 7) {
                            $badgeClass = 'selected-high';  // yeşil
                        } elseif ($score >= 5) {
                            $badgeClass = 'selected-medium';  // mavi
                        } else {
                            $badgeClass = 'selected-low';  // kırmızı
                        }
                    @endphp

                    <div class="flex items-center mb-4 space-x-4">
                        <strong class="text-2xl font-semibold">
                            <a href="{{ route('games.show', $review->game->id) }}" class="text-blue-400 hover:text-blue-500 no-underline transition">
                                {{ $review->game->title }}
                            </a>
                        </strong>
                        <div class="c-ratingBar_rating {{ $badgeClass }}">
                            <span class="rating-number">{{ $score }}</span>
                        </div>
                    </div>

                    <!-- Yorum kutusu -->
                    <div class="ml-10 border border-gray-600 rounded-md p-4 bg-gray-700 text-gray-100 max-w-full">
                        <p class="text-lg">{{ $review->comment }}</p>
                    </div>

                    <!-- Yorum onayı -->
                    <p class="ml-10 mt-4 font-semibold text-lg">
                        @if(!$review->is_approved)
                            <span class="text-yellow-400">Yorumunuz admin onayına bekliyor.</span>
                        @else
                            <span class="text-green-500">Yorumunuz onaylandı!</span>
                        @endif
                    </p>

                    <div class="mt-6 flex justify-between items-center">
                        <a href="{{ route('reviews.edit', $review->id) }}" class="btn-primary text-white py-2 px-6 rounded-lg shadow-md transition duration-300 no-underline">
                            Düzenle
                        </a>

                        <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" onsubmit="return confirm('Yorumu silmek istediğinizden emin misiniz?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white py-2 px-6 rounded-lg shadow-md transition duration-300">
                                Sil
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    @if($reviews->isEmpty())
        <p class="text-center text-gray-300">Henüz bir yorum yapmadınız.</p>
    @endif


    <div class="flex justify-end mt-6 relative" style="z-index: 10;">
        <div class="text-gray-400">
            {{ $reviews->links() }}
        </div>
    </div>
</div>

@push('styles')
<style>
.selected-high, .selected-medium, .selected-low {
    color: white;
    font-weight: bold;
    border-radius: 9999px;
    min-width: 2.5rem;
    height: 2.5rem;
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 0;
    text-align: center;
}

.selected-high {
    background-color: #22c55e; /* yeşil */
}

.selected-medium {
    background-color: #3b82f6; /* mavi */
}

.selected-low {
    background-color: #ef4444; /* kırmızı */
}

.c-ratingBar_rating {
    margin-left: 0.5rem;
}

.btn-primary {
    background: linear-gradient(135deg, #00aaffcc, #33cfff66); /* neonun şeffaf hali */
    color:rgb(223, 223, 223);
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
</style>
@endpush

@endsection
