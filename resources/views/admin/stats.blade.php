@extends('layouts.admin')

@section('content')
<div class="container mx-auto mt-6">
    <!-- En Popüler 5 Oyun Başlık ve İçerik -->
    <h2 class="text-2xl font-bold mb-6 text-center">En Popüler 5 Oyun</h2>
    <div class="flex flex-wrap justify-center gap-4">
        @forelse ($popularGames as $index => $game)
            <div class="bg-white border border-gray-200 shadow-md rounded-lg w-60 p-4 flex flex-col items-center">
                <div class="text-sm bg-blue-500 text-white px-2 py-1 rounded-full self-start mb-2">
                    #{{ $index + 1 }}
                </div>
                <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full h-36 object-cover rounded mb-3">
                <h3 class="text-lg font-semibold text-center">{{ $game->title ?? 'İsimsiz Oyun' }}</h3>
                <p class="text-gray-600 mt-1">Favori Sayısı: {{ $game->users_who_favorited_count }}</p>
            </div>
        @empty
            <p class="text-gray-500 text-center">Hiç favori eklenmiş oyun bulunamadı.</p>
        @endforelse
    </div>

    <!-- Yorum Dağılımı -->
    <h2 class="text-2xl font-bold mt-12 mb-4 text-center">Yorum Dağılımı</h2>
    <div class="flex justify-center items-center" style="height: 400px;">
        <canvas id="reviewPieChart"></canvas>
    </div>

    <!-- İstatistikler -->
    <div class="mt-12">
        <h2 class="text-2xl font-bold mb-4 text-center">İstatistikler</h2>
        <table class="min-w-full table-auto bg-white border border-gray-200 rounded-lg shadow-md mx-auto">
            <thead>
                <tr>
                    <th class="px-6 py-3 text-left text-gray-600">İstatistik</th>
                    <th class="px-6 py-3 text-left text-gray-600">Değer</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="px-6 py-3 border-t">Toplam Oyun Sayısı</td>
                    <td class="px-6 py-3 border-t">{{ $totalGameCount }}</td>
                </tr>
                <tr>
                    <td class="px-6 py-3 border-t">Toplam Kullanıcı Sayısı</td>
                    <td class="px-6 py-3 border-t">{{ $totalUserCount }}</td>
                </tr>
                <tr>
                    <td class="px-6 py-3 border-t">Toplam Şirket Sayısı</td>
                    <td class="px-6 py-3 border-t">{{ $totalCompanyCount }}</td>
                </tr>
                <tr>
                    <td class="px-6 py-3 border-t">Toplam Onaylı Kullanıcı Yorum Sayısı</td>
                    <td class="px-6 py-3 border-t">{{ $userReviewCount }}</td>
                </tr>
                <tr>
                    <td class="px-6 py-3 border-t">Toplam Onaylı Şirket Yorum Sayısı</td>
                    <td class="px-6 py-3 border-t">{{ $companyReviewCount }}</td>
                </tr>
                <tr>
                    <td class="px-6 py-3 border-t">Toplam Onaylı Yorum Sayısı</td>
                    <td class="px-6 py-3 border-t">{{ $totalReviewCount }}</td>
                </tr>
                <tr>
                    <td class="px-6 py-3 border-t">Ortalama Kullanıcı Yorum Puanı</td>
                    <td class="px-6 py-3 border-t">{{ number_format($averageUserRating, 2) }}</td>
                </tr>
                <tr>
                    <td class="px-6 py-3 border-t">Ortalama Şirket Yorum Puanı</td>
                    <td class="px-6 py-3 border-t">{{ number_format($averageCompanyRating, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- En Yüksek Puan Alan Oyunlar -->
    <h2 class="text-2xl font-bold mt-12 mb-4 text-center">En Yüksek Puan Alan Oyunlar</h2>
    <div class="swiper highestRatedSwiper">
    <div class="swiper-wrapper">
        @forelse ($highestRatedGames as $game)
        <div class="swiper-slide bg-white border border-gray-200 shadow-md rounded-lg w-60 p-4 flex flex-col items-center">
            <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full h-36 object-cover rounded mb-3">
            <h3 class="text-lg font-semibold text-center">{{ $game->title ?? 'İsimsiz Oyun' }}</h3>
            <p class="text-gray-600 mt-1">Ortalama Puan: {{ number_format($game->average_rating, 2) }}</p>
        </div>
        @empty
        <p class="text-gray-500 text-center">Hiç yüksek puanlı oyun bulunamadı.</p>
        @endforelse
    </div>

    <!-- Navigasyon okları -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
    </div>


    <!-- Son 30 Günde Eklenen Oyunlar -->
    <h2 class="text-2xl font-bold mt-12 mb-4 text-center">Son 30 Günde Eklenen Oyunlar</h2>
    <div class="swiper recentGamesSwiper">
    <div class="swiper-wrapper">
        @foreach ($recentGames as $game)
        <div class="swiper-slide bg-white border border-gray-200 shadow-md rounded-lg w-60 p-4 flex flex-col items-center">
            <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->title }}" class="w-full h-36 object-cover rounded mb-3">
            <h3 class="text-lg font-semibold text-center">{{ $game->title ?? 'İsimsiz Oyun' }}</h3>
            <p class="text-gray-600 mt-1 text-center">{{ $game->created_at->format('d-m-Y') }}</p>
        </div>
        @endforeach
    </div>

    <!-- Navigasyon okları -->
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
    </div>


</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const reviewPieChart = new Chart(document.getElementById('reviewPieChart'), {
        type: 'pie',
        data: {
            labels: ['Kullanıcı Yorumları', 'Şirket Yorumları'],
            datasets: [{
                data: [{{ $userReviewCount }}, {{ $companyReviewCount }}],
                backgroundColor: ['#4ade80', '#f87171'],
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                }
            }
        }
    });

    const highestRatedSwiper = new Swiper('.highestRatedSwiper', {
    slidesPerView: 5,
    spaceBetween: 20,
    navigation: {
      nextEl: '.highestRatedSwiper .swiper-button-next',
      prevEl: '.highestRatedSwiper .swiper-button-prev',
    },
    breakpoints: {
      1024: { slidesPerView: 5 },
      768: { slidesPerView: 3 },
      320: { slidesPerView: 1 },
    },
  });

  const recentGamesSwiper = new Swiper('.recentGamesSwiper', {
    slidesPerView: 5,
    spaceBetween: 20,
    navigation: {
      nextEl: '.recentGamesSwiper .swiper-button-next',
      prevEl: '.recentGamesSwiper .swiper-button-prev',
    },
    breakpoints: {
      1024: { slidesPerView: 5 },
      768: { slidesPerView: 3 },
      320: { slidesPerView: 1 },
    },
  });
</script>

@endsection

