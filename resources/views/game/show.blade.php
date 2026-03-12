@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-4 display-2">{{ $game->title }}</h1>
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
    <div class="row mb-4">
        <!-- Trailer Bölümü -->
        <div class="col-md-6 mb-3">
            @if($game->trailer_url)
                <div class="title-frame">
                    <h3>🏆 Oyun Tanıtım Videosu</h3>
                </div>
                <div class="video-container">
                    @php
                        $trailerUrl = $game->trailer_url;
                        if (strpos($trailerUrl, 'youtube.com/watch?v=') !== false) {
                            $videoId = explode('v=', $trailerUrl)[1];
                            $trailerUrl = "https://www.youtube.com/embed/{$videoId}?enablejsapi=1&autoplay=1&mute=1&rel=0&enablejsapi=1";
                        }
                    @endphp
                    <iframe width="100%" height="400" src="{{ $trailerUrl }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen style="border-radius: 15px;"></iframe>
                </div>
            @else
                <p class="text">Bu oyunun tanıtım videosu bulunmamaktadır.</p>
            @endif
        </div>

        <!-- Fotoğraflar Bölümü -->
        <div class="col-md-6">
            @if($game->images && json_decode($game->images))
                <div class="title-frame">
                    <h3>📸 Oyun Görselleri</h3>
                </div>
                <div class="swiper-container">
                    <div class="swiper-wrapper">
                        @php
                            $images = json_decode($game->images);
                        @endphp
                        @foreach($images as $image)
                            <div class="swiper-slide">
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $game->title }}" class="img-fluid rounded shadow-lg">
                            </div>
                        @endforeach
                    </div>
                    <!-- Navigation buttons for images -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>

                <!-- Fotoğraf altındaki küçük görseller -->
                <div class="mt-3 d-flex align-items-center">
                    <button class="thumb-scroll-btn left"><i class="fas fa-chevron-left"></i></button>
                    <div class="thumb-container">
                        @foreach($images as $image)
                            <div class="thumb-item">
                                <img src="{{ asset('storage/' . $image) }}" alt="{{ $game->title }}" class="thumb img-fluid rounded shadow-lg" data-target="{{ asset('storage/' . $image) }}">
                            </div>
                        @endforeach
                    </div>
                    <button class="thumb-scroll-btn right"><i class="fas fa-chevron-right"></i></button>
                </div>
            @else
                <p class="text">Bu oyunun görselleri bulunmamaktadır.</p>
            @endif
        </div>
    </div>
</div>


<div class="container mt-4">

    <div class="row mb-4">
        <!-- Oyun Bilgileri Bölümü -->
        <div class="col-md-12">
            <div class="game-details-container mb-4 position-relative">
                <!-- Oyun Bilgileri -->
                <div class="game-details">
                    <p><strong>Tür:</strong> <span>{{ $game->genre }}</span></p>
                    <p><strong>Yayın Tarihi:</strong> <span>{{ $game->release_date }}</span></p>
                    <p><strong>Açıklama:</strong> <span>{{ $game->description }}</span></p>
                    <p><strong>Geliştirici:</strong> <span>{{ $game->developer }}</span></p>
                    <p><strong>Fiyat:</strong> 
                        <span>
                            @if ($game->price == 0)
                                Ücretsiz
                            @else
                                ₺{{ $game->price }}
                            @endif
                        </span>
                    </p>
                </div>

                <!-- PEGI En Altta ve Sağda -->
                @if($game->pegi)
                    <div style="position: absolute; bottom: 10px; right: 10px;">
                        <img src="{{ asset('images/pegi/pegi-' . $game->pegi . '.png') }}"
                            alt="PEGI {{ $game->pegi }}"
                            style="width: 60px; height: auto;">
                    </div>
                @endif

    <div class="d-flex gap-3 mt-3 text-start align-items-center">
        {{-- Favori Butonu --}}
        @auth
            @if(auth()->user()->role !== 'admin')
                <div>
                    <form action="{{ route('favorites.toggle', $game->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning btn-lg btn-floating shadow-lg"
                            data-bs-toggle="tooltip"
                            title="{{ auth()->user()->favoriteGames->contains($game) ? 'Favorilerden Kaldır' : 'Favorilere Ekle' }}"
                            style="width: 56px; height: 56px; padding: 0;">
                            <i class="fas fa-star {{ auth()->user()->favoriteGames->contains($game) ? 'text-warning' : 'text' }}" style="font-size: 28px;"></i>
                        </button>
                    </form>
                </div>
            @endif
        @endauth


        {{-- Oyun Link Butonu --}}
        @if($game->game_url)
            <a href="{{ $game->game_url }}" target="_blank" rel="noopener noreferrer"
                class="btn btn-primary btn-lg btn-floating shadow-lg d-flex align-items-center justify-content-center"
                style="background-color: #171a21; border-color: #171a21; width: 56px; height: 56px; padding: 0;">
                <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-controller" viewBox="0 0 16 16">
                    <path d="M11.5 6.027a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0m-1.5 1.5a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1m2.5-.5a.5.5 0 1 1-1 0 .5.5 0 0 1 1 0m-1.5 1.5a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1m-6.5-3h1v1h1v1h-1v1h-1v-1h-1v-1h1z"/>
                    <path d="M3.051 3.26a.5.5 0 0 1 .354-.613l1.932-.518a.5.5 0 0 1 .62.39c.655-.079 1.35-.117 2.043-.117.72 0 1.443.041 2.12.126a.5.5 0 0 1 .622-.399l1.932.518a.5.5 0 0 1 .306.729q.211.136.373.297c.408.408.78 1.05 1.095 1.772.32.733.599 1.591.805 2.466s.34 1.78.364 2.606c.024.816-.059 1.602-.328 2.21a1.42 1.42 0 0 1-1.445.83c-.636-.067-1.115-.394-1.513-.773-.245-.232-.496-.526-.739-.808-.126-.148-.25-.292-.368-.423-.728-.804-1.597-1.527-3.224-1.527s-2.496.723-3.224 1.527c-.119.131-.242.275-.368.423-.243.282-.494.575-.739.808-.398.38-.877.706-1.513.773a1.42 1.42 0 0 1-1.445-.83c-.27-.608-.352-1.395-.329-2.21.024-.826.16-1.73.365-2.606.206-.875.486-1.733.805-2.466.315-.722.687-1.364 1.094-1.772a2.3 2.3 0 0 1 .433-.335l-.028-.079zm2.036.412c-.877.185-1.469.443-1.733.708-.276.276-.587.783-.885 1.465a14 14 0 0 0-.748 2.295 12.4 12.4 0 0 0-.339 2.406c-.022.755.062 1.368.243 1.776a.42.42 0 0 0 .426.24c.327-.034.61-.199.929-.502.212-.202.4-.423.615-.674.133-.156.276-.323.44-.504C4.861 9.969 5.978 9.027 8 9.027s3.139.942 3.965 1.855c.164.181.307.348.44.504.214.251.403.472.615.674.318.303.601.468.929.503a.42.42 0 0 0 .426-.241c.18-.408.265-1.02.243-1.776a12.4 12.4 0 0 0-.339-2.406 14 14 0 0 0-.748-2.295c-.298-.682-.61-1.19-.885-1.465-.264-.265-.856-.523-1.733-.708-.85-.179-1.877-.27-2.913-.27s-2.063.091-2.913.27"/>
                </svg>
            </a>
        @endif
        </div>
        </div>
    </div>
</div>
                       
</div>

    <div class="d-flex flex-column flex-md-row justify-content-between gap-3 px-3">
    <!-- Şirket Puanı -->
    <div class="rating-box mb-3">
        <strong>Şirket Puanı:</strong>
        @if($game->averageCompanyRating())
            <span class="badge rounded-circle {{ $game->averageCompanyRating() >= 7 ? 'bg-success' : ($game->averageCompanyRating() >= 4 ? 'bg-primary' : 'bg-danger') }}">
                {{ round($game->averageCompanyRating(), 1) }}
            </span>
        @else
            <span class="text">Henüz yorum yapılmamış</span>
        @endif
    </div>

    <!-- Kullanıcı Puanı -->
    <div class="rating-box mb-3">
        <strong>Kullanıcı Puanı:</strong>
        @if($game->averageUserRating())
            <span class="badge rounded-circle {{ $game->averageUserRating() >= 7 ? 'bg-success' : ($game->averageUserRating() >= 4 ? 'bg-primary' : 'bg-danger') }}">
                {{ round($game->averageUserRating(), 1) }}
            </span>
        @else
            <span class="text">Henüz yorum yapılmamış</span>
        @endif
    </div>
</div>


    @php
        $perPage = request()->get('per_page', 5);  // Varsayılan 5
        $companyReviews = $game->reviews()
                            ->whereHas('user', fn($q) => $q->where('role', 'company'))
                            ->where('is_approved', true)
                            ->paginate($perPage, ['*'], 'company_page');
    @endphp

     @php
        $userReviews = $game->reviews()
                            ->whereHas('user', fn($q) => $q->where('role', 'user'))
                            ->where('is_approved', true)
                            ->paginate($perPage, ['*'], 'user_page');
    @endphp


   {{-- Sayfa Başına Yorum Seçme Formu --}}
    <div class="d-flex justify-content-end px-3 mb-3">
        <form method="GET" class="d-flex align-items-center">
            <label for="per_page" class="me-2">Sayfa Başına Yorum:</label>
            <select name="per_page" id="per_page" class="form-select w-auto" onchange="this.form.submit()">
                <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                <option value="15" {{ $perPage == 15 ? 'selected' : '' }}>15</option>
            </select>
        </form>
    </div>
    
   {{-- Şirket ve Kullanıcı Yorumları Yan Yana --}}
    <div class="row mb-5 px-3">
        {{-- Şirket Yorumları --}}
        <div class="col-md-6 p-3">
            <h4 class="display-6">🏢 Şirket Yorumları</h4>

            @if($companyReviews->count())
                <div class="d-flex flex-column">
                    @foreach($companyReviews as $review)
                        <div class="review-card mb-4 p-3 border rounded shadow-sm">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <span class="badge rounded-circle {{ $review->rating >= 7 ? 'bg-success' : ($review->rating >= 4 ? 'bg-primary' : 'bg-danger') }}">
                                        {{ $review->rating }}
                                    </span>
                                </div>
                                <small>{{ $review->created_at->format('d F Y') }}</small>
                            </div>
                            <p class="mt-2">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-5 mb-5" style="z-index: 10; position: relative;">
                    {{ $companyReviews->appends(['per_page' => $perPage])->links() }}
                </div>
            @else
                <p>Henüz yorum yapılmamış.</p>
            @endif
        </div>

        {{-- Kullanıcı Yorumları --}}
        <div class="col-md-6 p-3">
            <h4 class="display-6">👤 Kullanıcı Yorumları</h4>

            @if($userReviews->count())
                <div class="d-flex flex-column">
                    @foreach($userReviews as $review)
                        <div class="review-card mb-4 p-3 border rounded shadow-sm">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $review->user->name }}</strong>
                                    <span class="badge rounded-circle {{ $review->rating >= 7 ? 'bg-success' : ($review->rating >= 4 ? 'bg-primary' : 'bg-danger') }}">
                                        {{ $review->rating }}
                                    </span>
                                </div>
                                <small>{{ $review->created_at->format('d F Y') }}</small>
                            </div>
                            <p class="mt-2">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-5 mb-5" style="z-index: 10; position: relative;">
                    {{ $userReviews->appends(['per_page' => $perPage])->links() }}
                </div>
            @else
                <p>Henüz yorum yapılmamış.</p>
            @endif
        </div>
    </div>

    <!-- Yorum Formu -->
    @auth
        @if(auth()->user()->role != 'admin')
            <div class="d-flex flex-column align-items-center mt-4">
                <!-- Rating Bar -->
                <div class="c-ratingBar mb-4">
                    <div class="c-ratingBar_scoreContainer">
                        <span id="rating-score" class="g-text-bold g-color-gray80">Henüz Puan Verilmedi</span>
                    </div>
                    <div>
                        <span class="c-ratingBar_text g-text-bold g-color-gray80">
                            Puan Verin ve Yorum Yapın.
                        </span>
                    </div>
                    <div class="c-ratingBar_container u-grid-full-row">
                        <div class="c-ratingBar_ratings">
                            <!-- Puan kutularına sayılar ekledik -->
                            @for ($i = 1; $i <= 10; $i++)
                                <div class="c-ratingBar_rating" data-rating="{{ $i }}">
                                    <span class="rating-number">{{ $i }}</span> <!-- Sayı eklendi -->
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Yorum Formu -->
                <form action="{{ route('reviews.store', $game->id) }}" method="POST" class="w-100 mt-4" id="reviewForm" style="display: none;">
                    @csrf

                    <input type="hidden" name="rating" id="selectedRating">

                    <div class="mb-3">
                        <textarea name="comment" id="comment" rows="4" required class="form-control" placeholder="Yorumunuzu buraya yazın..."></textarea>
                    </div>

                    <div class="d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary d-flex align-items-center">
                            <i class="bi bi-chat-square-text-fill fs-4 me-2"></i> Yorum Yap
                        </button>
                    </div>
                </form>
            </div>
        @endif
    @else
        <div class="alert alert-warning mt-4 text-center" role="alert">
            Yorum yapabilmek için <a href="{{ route('login') }}?redirect={{ urlencode(url()->current()) }}" class="text-decoration-underline">giriş yapmalısınız</a>.
        </div>
    @endauth


<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper('.swiper-container', {
        slidesPerView: 1,
        spaceBetween: 0,
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev'
        },
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        effect: 'fade',
    });

    // Fotoğraflara tıklandığında büyük görseli değiştirme
    document.querySelectorAll('.thumb').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            var targetImage = thumb.getAttribute('data-target');
            var activeSlide = swiper.slides.find(slide => slide.querySelector('img').src === targetImage);
            swiper.slideTo(swiper.slides.indexOf(activeSlide));
        });
    });

    // Kaydırma için sağ ve sol ok tuşları
    document.querySelector('.thumb-scroll-btn.left').addEventListener('click', function () {
        document.querySelector('.thumb-container').scrollBy({ left: -100, behavior: 'smooth' });
    });

    document.querySelector('.thumb-scroll-btn.right').addEventListener('click', function () {
        document.querySelector('.thumb-container').scrollBy({ left: 100, behavior: 'smooth' });
    });

</script>

<script>
    // Puan kutularını seç
    const ratingBarItems = document.querySelectorAll('.c-ratingBar_rating');
    let selectedRating = 0; // Başlangıçta hiç puan seçilmedi

    // Rating bar üzerindeki her bir puan elemanına tıklama olayı ekleyelim
    ratingBarItems.forEach(item => {
        item.addEventListener('click', () => {
            // Seçilen puanı kaydet
            selectedRating = item.getAttribute('data-rating');
            document.getElementById('selectedRating').value = selectedRating;

            // Tüm rating bar elemanlarının 'selected' ve renk sınıflarını kaldır
            ratingBarItems.forEach(bar => {
                bar.classList.remove('selected', 'selected-low', 'selected-medium', 'selected-high');
                bar.style.backgroundColor = '#ddd'; // Tüm renkleri resetle
            });
            
            // Seçilen puanı sabitle ve uygun rengi ekle
            item.classList.add('selected');
            if (selectedRating >= 1 && selectedRating <= 4) {
                item.classList.add('selected-low');  // Kırmızı (1-4)
                item.style.backgroundColor = '#dc3545'; // Kırmızı
            } else if (selectedRating >= 5 && selectedRating <= 6) {
                item.classList.add('selected-medium'); // Mavi (5-6)
                item.style.backgroundColor = '#007bff'; // Mavi
            } else if (selectedRating >= 7) {
                item.classList.add('selected-high'); // Yeşil (7+)
                item.style.backgroundColor = '#28a745'; // Yeşil
            }

            // Puan metnini güncelle
            document.getElementById('rating-score').innerText = `Puan: ${selectedRating}`;

            // Yorum formunu gösterelim
            document.getElementById('reviewForm').style.display = 'block';
        });
    });

    // Imleç hareket ettiğinde sadece o puanın rengini değiştirme
    ratingBarItems.forEach(item => {
        item.addEventListener('mouseover', () => {
            // Yalnızca tıklanmamış puanlar için hover efektini uygula
            if (!item.classList.contains('selected')) {
                const ratingValue = item.getAttribute('data-rating');
                if (ratingValue >= 1 && ratingValue <= 4) {
                    item.style.backgroundColor = '#dc3545'; // Kırmızı
                } else if (ratingValue >= 5 && ratingValue <= 6) {
                    item.style.backgroundColor = '#007bff'; // Mavi
                } else if (ratingValue >= 7) {
                    item.style.backgroundColor = '#28a745'; // Yeşil
                }
            }
        });

        // Imleci çektiğimizde, tüm puan kutularını eski haline getirelim
        item.addEventListener('mouseleave', () => {
            // Eğer seçilen puan yoksa, rengi geri normal gri rengine döndür
            if (!item.classList.contains('selected')) {
                item.style.backgroundColor = '#ddd'; // Normal gri
            }
        });
    });

    // Sayfada imlecin hareketini takip ederek, "Henüz puan verilmedi" mesajını tekrar göster
    document.querySelector('.c-ratingBar').addEventListener('mouseleave', () => {
        if (!selectedRating) {
            document.getElementById('rating-score').innerText = 'Henüz Puan Verilmedi';
        }
    });

</script>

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
            showPopupMessage("{{ session('success') }}", '#00c853'); // Yeşil
        @elseif(session('error'))
            showPopupMessage("{{ session('error') }}", '#d32f2f'); // Kırmızı
        @elseif(session('message'))
            showPopupMessage("{{ session('message') }}", '#0288d1'); // Mavi
        @endif
    });
</script>

<!-- CSS -->
<style>    

/* Swiper container'ı için stil iyileştirmesi */
.swiper-container {
    width: 100%;
    height: 400px;
    margin: 5px auto;
    position: relative;
    overflow: hidden;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

/* Swiper slide'larındaki resimler için stil iyileştirmesi */
.swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
}

/* Küçük resimler için container'ı düzenleme */
.thumb-container {
    display: flex;
    overflow-x: auto;
    gap: 10px;
    scroll-behavior: smooth;
    margin: 0 auto;
    padding: 10px 0;
}

/* Küçük görsellerin boyutunu sınırlama */
.thumb-item {
    min-width: 70px; /* Küçük görsellerin boyutu */
    height: 70px;
    overflow: hidden;
    cursor: pointer;
}

/* Thumb görselleri için stil */
.thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 5px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
    transition: opacity 0.3s ease;
}

/* Hover efektiyle küçük görsellerin opaklık değişimi */
.thumb:hover {
    opacity: 0.7;
    transform: scale(1.05);
}

/* Kaydırma okları için stil */
.thumb-scroll-btn {
    background: none;
    border: none;
    padding: 10px;
    cursor: pointer;
    font-size: 24px;
    color: #333;
    transition: opacity 0.3s ease, transform 0.3s ease;
    border-radius: 50%;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Kaydırma okları hover efekti */
.thumb-scroll-btn:hover {
    opacity: 0.7;
    transform: scale(1.1);
}

/* Swiper Navigation okları için stil */
.swiper-button-next, .swiper-button-prev {
    color: #fff;
    background-color: rgba(0, 0, 0, 0.5);
    border-radius: 50%;
    padding: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
}

/* Swiper Navigation okları hover efekti */
.swiper-button-next:hover, .swiper-button-prev:hover {
    background-color: rgba(0, 0, 0, 0.7);
}

/* Puan ve yazıları içeren çerçeve */
.rating-box {
    display: block;  /* Flex yerine blok düzeni kullanıyoruz */
    width: 100%;  /* Her bir kutu tam genişlik alır */
    max-width: 350px;  /* Her kutunun maksimum genişliği */
    margin: 5px 0;  /* Aralarına küçük boşluk ekleriz */
    box-sizing: border-box;
    padding: 10px 15px;  /* Daha küçük padding */
    background-color: #4b5563;  /* Hafif gri arka plan */
    border-radius: 25px;
    border: 2px solid #ddd;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    font-weight: 600;
}

/* Puan badge'inin tasarımı */
.badge.rounded-circle {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    font-size: 1.1rem;
    padding: 8px 18px;
    border-radius: 50%;
    color: white;
    font-weight: 600;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    min-width: 50px;
    height: 50px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

/* Badge renk sınıfları */
.bg-success {
    background-color: #28a745;
}

.bg-primary {
    background-color: #007bff;
}

.bg-danger {
    background-color: #dc3545;
}

/* Badge hover efekti */
.badge.rounded-circle:hover {
    transform: scale(1.1);  /* Hoverda biraz büyür */
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);  /* Hoverda daha belirgin gölge */
}

/* Yazı ve badge arasındaki mesafe */
.rating-box strong {
    margin-right: 15px;  /* Puan ile başlık arasına mesafe */
    font-size: 1.2rem;  /* Başlık biraz daha büyük */
}

.rating-box-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); /* 300px minimum genişlik, auto-fill ile esnek alan */
    gap: 20px; /* Aralarına boşluk ekleriz */
}

/* Yorum kartlarını düzenlemek için */
.review-card {
    flex: 1 1 30%;  /* Her bir yorum için %30 genişlik */
    margin: 15px;  /* Aralarına boşluk bırak */
    background-color: #4b5563;
    padding: 15px;
    border-radius: 15px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

/* Yorum kartları hover efekti */
.review-card:hover {
    transform: translateY(-5px); /* Hoverda yukarı kayma efekti */
}


/* Puan kutularının varsayılan gri rengi */
.c-ratingBar_rating {
    width: 40px;
    height: 40px;
    background-color: #ddd; /* Başlangıçta gri */
    border-radius: 50%;
    cursor: pointer;
    display: inline-block;
    margin-right: 5px;
    transition: background-color 0.3s ease;
    position: relative; /* İçerik için konumlandırma */
    text-align: center;
    line-height: 40px; /* Sayıları ortalamak için */
}

/* Sayıları ortalamak için ek stil */
.c-ratingBar_rating .rating-number {
    font-size: 16px;
    font-weight: bold;
    color: black;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%); /* Sayıyı tam ortalayacak şekilde */
}

/* Seçilen puan rengi sabit */
.c-ratingBar_rating.selected-low {
    background-color: #dc3545; /* Kırmızı */
}

.c-ratingBar_rating.selected-medium {
    background-color: #007bff; /* Mavi */
}

.c-ratingBar_rating.selected-high {
    background-color: #28a745; /* Yeşil */
}

/* Puan değerlerine göre hover renkleri (tıklanmamış puanlar için) */
.c-ratingBar_rating[data-rating="1"]:hover,
.c-ratingBar_rating[data-rating="2"]:hover,
.c-ratingBar_rating[data-rating="3"]:hover,
.c-ratingBar_rating[data-rating="4"]:hover {
    background-color: #dc3545; /* Kırmızı */
}

.c-ratingBar_rating[data-rating="5"]:hover,
.c-ratingBar_rating[data-rating="6"]:hover {
    background-color: #007bff; /* Mavi */
}

.c-ratingBar_rating[data-rating="7"]:hover,
.c-ratingBar_rating[data-rating="8"]:hover,
.c-ratingBar_rating[data-rating="9"]:hover,
.c-ratingBar_rating[data-rating="10"]:hover {
    background-color: #28a745; /* Yeşil */
}


/* Yorum Formu */
textarea.form-control {
    border-radius: 8px;
    font-size: 16px;
    padding: 12px;
    background-color: #4b5563;
    border: 1px solid #ddd;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: background-color 0.3s;
}

textarea.form-control:focus {
    background-color: #fff;
    border-color: #007bff;
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.25);
}

button.btn {
    font-size: 16px;
    padding: 10px 20px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 5px;
    transition: background-color 0.3s;
}

button.btn:hover {
    background-color: #0056b3;
}

/* Popup Mesajı */
#popupMessage {
    background-color: #28a745;
    color: white;
    padding: 15px;
    border-radius: 10px;
    font-size: 16px;
    z-index: 9999;
    position: fixed;
    top: 10%;
    left: 50%;
    transform: translateX(-50%);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    text-align: center;
}

/* Oyun detayları çerçeve */
.game-details-container {
    padding: 20px;
    border: 2px solid #ccc; /* Gri tonunda çerçeve */
    border-radius: 20px; /* Yuvarlak köşeler */
    background-color: #4b5563;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1); /* Hafif gölge */
}

/* Oyun bilgileri metni */
.game-details p {
    font-size: 1rem;
    line-height: 1.6;
}

/* İçerik başlıkları için stil */
.game-details strong {
    font-weight: bold;
}

/* Favori butonunun çerçeve ile uyumlu olması için stil */
.favorite-button-container {
    margin-top: 20px;
    text-align: center;
}

.favorite-button-container .btn {
    border-radius: 50%; /* Yuvarlak buton */
    width: 60px;
    height: 60px;
    font-size: 24px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.favorite-button-container .btn-floating {
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); /* Gölgelendirme */
}

/* Tooltip stil */
[data-bs-toggle="tooltip"] {
    position: relative;
}

.title-frame {
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        border-radius: 10px; /* Çerçeve köşe yuvarlama */
        padding: 10px 20px; /* İçeriğe boşluk ekleme */
        margin-bottom: 20px; /* Altına boşluk ekleme */
        background-color: #4b5563; /* Arka plan rengi */
    }

    .title-frame h3 {
        margin: 0; /* Başlık etrafındaki varsayılan margin'i sıfırla */
        font-size: 1.5rem; /* Başlık font boyutunu biraz büyüt */
        color: white; /* Başlık rengi */
    }

/* Mobil uyumluluk için responsive düzenleme */
@media (max-width: 768px) {
  body, html {
    overflow-x: hidden; /* Taşmayı kesin engelle */
  }

  .thumb-container {
    max-width: 100%;
    overflow-x: auto; /* Yatay scroll sadece burda */
    padding: 0 10px;
  }

  .rating-box-container {
    grid-template-columns: 1fr !important;
    padding: 0 10px;
  }

  .review-card {
    flex: 1 1 100% !important;
    margin: 10px 0 !important;
  }

  .game-details-container {
    padding: 15px 10px !important;
  }
}



</style>

@endsection

