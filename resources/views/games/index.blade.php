@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row" style="margin-top: 30px;">
        <!-- Filtreler -->
         <div class="col-md-3 ms-auto" style="padding-left: 120px;">
            <form method="GET" action="{{ route('games.index') }}">
                <h5><i class="bi bi-filter-circle me-1"></i> Türler</h5>
                @php $showLimit = 5; @endphp
                @foreach ($allGenres->take($showLimit) as $genre)
                    <div class="form-check">
                        <input type="checkbox" name="genres[]" value="{{ $genre }}" id="genre_{{ $loop->index }}"
                            class="form-check-input"
                            {{ in_array($genre, request()->input('genres', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="genre_{{ $loop->index }}">{{ $genre }}</label>
                    </div>
                @endforeach

                <div id="more-genres" class="d-none">
                    @foreach ($allGenres->slice($showLimit) as $genre)
                        <div class="form-check">
                            <input type="checkbox" name="genres[]" value="{{ $genre }}" id="genre_more_{{ $loop->index }}"
                                class="form-check-input"
                                {{ in_array($genre, request()->input('genres', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="genre_more_{{ $loop->index }}">{{ $genre }}</label>
                        </div>
                    @endforeach
                </div>

                @if ($allGenres->count() > $showLimit)
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-1" id="toggle-genres-btn"
                            onclick="toggleList('more-genres', 'toggle-genres-btn')">
                        Daha Fazla <i class="bi bi-chevron-down"></i>
                    </button>
                @endif

                <h5><i class="bi bi-person-video3 me-1"></i> Geliştiriciler</h5>
                @php $showLimit = 5; @endphp
                @foreach ($allDevelopers->take($showLimit) as $dev)
                    <div class="form-check">
                        <input type="checkbox" name="developers[]" value="{{ $dev }}" id="dev_{{ $loop->index }}"
                            class="form-check-input"
                            {{ in_array($dev, request()->input('developers', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="dev_{{ $loop->index }}">{{ $dev }}</label>
                    </div>
                @endforeach

                <div id="more-developers" class="d-none">
                    @foreach ($allDevelopers->slice($showLimit) as $dev)
                        <div class="form-check">
                            <input type="checkbox" name="developers[]" value="{{ $dev }}" id="dev_more_{{ $loop->index }}"
                                class="form-check-input"
                                {{ in_array($dev, request()->input('developers', [])) ? 'checked' : '' }}>
                            <label class="form-check-label" for="dev_more_{{ $loop->index }}">{{ $dev }}</label>
                        </div>
                    @endforeach
                </div>

                @if ($allDevelopers->count() > $showLimit)
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-1" id="toggle-developers-btn"
                            onclick="toggleList('more-developers', 'toggle-developers-btn')">
                        Daha Fazla <i class="bi bi-chevron-down"></i>
                    </button>
                @endif

                <h5><i class="bi bi-calendar3 me-1"></i> Yayın Yılı</h5>
                <div class="mb-2 w-50">
                    <input type="number" name="release_year_min" class="form-control" placeholder="Min Yıl" value="{{ request('release_year_min') }}">
                </div>
                <div class="mb-2 w-50">
                    <input type="number" name="release_year_max" class="form-control" placeholder="Max Yıl" value="{{ request('release_year_max') }}">
                </div>

                <h5><i class="bi bi-currency-dollar me-1"></i> Fiyat</h5>
                <div class="mb-2 w-50">
                    <input type="number" name="price_min" class="form-control" placeholder="Min Fiyat" value="{{ request('price_min') }}">
                </div>
                <div class="mb-2 w-50">
                    <input type="number" name="price_max" class="form-control" placeholder="Max Fiyat" value="{{ request('price_max') }}">
                </div>

                <button type="submit" class="btn btn-primary mt-3">Filtrele</button>
                <a href="{{ route('games.index') }}" class="btn btn-secondary mt-3 ms-2">Temizle</a>
            </form>
        </div>

        <!-- Oyunlar -->
        <div class="col-md-9">
            <div class="d-flex justify-content-end mb-3">
                <form method="GET" action="{{ route('games.index') }}" class="d-flex align-items-center">
                    {{-- Mevcut filtreleri gizli input olarak koruyalım --}}
                    @foreach(request()->except('sort', 'page') as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $v)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $v }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach

                    <label for="sort" class="me-2">Sırala:</label>
                    <select name="sort" id="sort" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                        <option value="created_at_desc" {{ request('sort') == 'created_at_desc' ? 'selected' : '' }}>Son Eklenenler</option>
                        <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>A - Z</option>
                        <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Z - A</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Fiyat: Düşükten Yükseğe</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Fiyat: Yüksekten Düşüğe</option>
                        <option value="release_date_asc" {{ request('sort') == 'release_date_asc' ? 'selected' : '' }}>Çıkış Tarihi: Eskiden Yeniye</option>
                        <option value="release_date_desc" {{ request('sort') == 'release_date_desc' ? 'selected' : '' }}>Çıkış Tarihi: Yeniden Eskiye</option>
                        <option value="average_rating_desc" {{ request('sort') == 'average_rating_desc' ? 'selected' : '' }}>Puan: Yüksekten Düşüğe</option>
                        <option value="average_rating_asc" {{ request('sort') == 'average_rating_asc' ? 'selected' : '' }}>Puan: Düşükten Yükseğe</option>
                    </select>

                    <label for="per_page" class="mb-0">Göster:</label>
                    <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
                        @foreach ([12, 18, 24] as $option)
                            <option value="{{ $option }}" {{ request('per_page') == $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="row">
                @forelse($games as $game)
                <div class="col-md-4 mb-4">
                    <div class="card">
                        @if ($game->image)
                            <img src="{{ asset('storage/' . $game->image) }}" class="card-img-top" alt="{{ $game->title }}">
                        @else
                            <img src="https://via.placeholder.com/150" class="card-img-top" alt="Placeholder">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title" data-bs-toggle="tooltip" data-bs-placement="bottom" title="{{ $game->title }}">
                                {{ Str::limit($game->title, 40) }} <!-- Başlık uzunluğu sınırlama -->
                            </h5>

                            <!-- Puanı sağa hizalayalım -->
                            <div class="game-rating mt-2 d-flex justify-content-end">
                                <span class="badge rounded-circle" style="background-color: 
                                    {{ 
                                        $game->average_rating >= 1 && $game->average_rating < 5 ? '#dc3545' : 
                                        ($game->average_rating >= 5 && $game->average_rating < 7 ? '#0d6efd' : 
                                        ($game->average_rating >= 7 && $game->average_rating <= 10 ? '#198754' : '#6c757d'))
                                    }}; 
                                    font-size: 1.2rem; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; 
                                    text-align: center;">
                                    @if ($game->average_rating)
                                        <!-- Puan virgüllü ise 1 ondalıklı, virgülsüzse tam sayı olarak gösterilsin -->
                                        @if (floor($game->average_rating) != $game->average_rating)
                                            {{ number_format($game->average_rating, 1) }}
                                        @else
                                            {{ (int) $game->average_rating }}
                                        @endif
                                    @else
                                        0
                                    @endif
                                </span>
                            </div>
                            <a href="{{ route('games.show', $game->id) }}" class="stretched-link"></a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Filtreye uygun oyun bulunamadı.</p>
            @endforelse
            </div>

            <!-- Pagination Ortala -->
            <div class="d-flex justify-content-center">
                {{ $games->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

<script>
    function toggleList(listId, btnId) {
        const list = document.getElementById(listId);
        const btn = document.getElementById(btnId);
        const icon = btn.querySelector('i');

        list.classList.toggle('d-none');

        if (list.classList.contains('d-none')) {
            btn.innerHTML = 'Daha Fazla <i class="bi bi-chevron-down"></i>';
        } else {
            btn.innerHTML = 'Daha Az <i class="bi bi-chevron-up"></i>';
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        var tooltipTriggerList = Array.from(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>

<style>
    /* Kart başlık stili */
    .card-title {
        font-size: 1.2rem; /* Başlık büyüklüğü */
        font-weight: bold; /* Kalın yazı */
        color: #333; /* Yazı rengi */
        margin-bottom: 10px; /* Başlık ile içerik arasına boşluk */
        white-space: nowrap;  /* Satır kaydırmayı engeller */
        overflow: hidden;     /* Taşan metni gizler */
        text-overflow: ellipsis; /* Taşan metni "..." ile gösterir */
        max-width: 100%; /* Maksimum genişlik sınırlaması */
        position: relative; /* Z-index'in çalışabilmesi için position ekleyelim */
        z-index: 10; /* Tooltip'in görünür olması için z-index artırılabilir */
    }

    /* Kart stiline gölgelendirme ve köşe yuvarlama ekleyelim */
    .card {
        border-radius: 8px; /* Yuvarlatılmış köşeler */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Hafif gölge */
        transition: transform 0.2s, box-shadow 0.2s; /* Hover efektine geçiş */
        position: relative; /* Daha fazla kontrol için */
        display: flex;
        flex-direction: column; /* Kartların içeriğini dikeyde hizalar */
        height: 100%; /* Kartın tüm yüksekliğini kapsar */
    }

    /* Kart üzerine gelindiğinde efekt */
    .card:hover {
        transform: translateY(-5px); /* Yüksekliğe hafif kaydırma */
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15); /* Gölgenin büyümesi */
        z-index: 5; /* Hover efekti sırasında z-index değerini değiştirebilirsiniz */
    }

    /* Kart içindeki resimlerin boyutlandırılması ve hizalanması */
    .card-img-container {
        display: flex;
        justify-content: center; /* Yatayda ortalama */
        align-items: center; /* Dikeyde ortalama */
        height: 200px; /* Sabit yükseklik */
        overflow: hidden; /* Taşma olmaması için */
        border-top-left-radius: 8px; /* Yuvarlatılmış köşe */
        border-top-right-radius: 8px; /* Yuvarlatılmış köşe */
    }
    
    .card-img-top {
        width: 100%;
        height: 250px; /* Yüksekliği artırdık, görseller daha büyük olacak */
        object-fit: cover; /* Resmi kapsar, ancak orantısız kesilmez */
        object-position: top center; /* Resmi üstten ve ortadan başlatır */
        background-color: #f8f9fa; /* Placeholder için arka plan */
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        display: block;
        margin: 0;
        max-width: 100%;
        max-height: 100%;
        overflow: hidden; /* Taşan kısmı gizler */
    }


    .card-body {
        display: flex;
        flex: 1;
        flex-direction: column; /* İçerikleri dikeyde hizalar */
        justify-content: space-between; /* Başlık ve diğer içerikleri düzenler */
    }
    .card.filter-card {
        background-color: #f9f9f9;
        border-radius: 12px;
    }
    
    /* Tıklanabilir alanın tamamını kapsaması için */
    .stretched-link {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .tooltip-inner {
        background-color: #333 !important; /* Tooltip'in arka plan rengini değiştirebilirsiniz */
        color: #fff; /* Yazı rengini beyaz yapalım */
    }

    .tooltip.bs-tooltip-top .arrow::before {
        border-top-color: #333 !important; /* Tooltip oklarının rengini de değiştirebilirsiniz */
    }
    
    /* Ortalama puan için yuvarlak badge */
    .average-rating-badge {
        background-color: #f0ad4e;
        color: white;
        padding: 5px 15px;
        border-radius: 50%;
        font-size: 1rem;
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 5;
        font-weight: bold;
    }

    /* Puan badge rengi için stil */
    .badge {
        border-radius: 50%;
        padding: 5px 15px;
        font-weight: bold;
        font-size: 1rem;
        color: white;
        margin-left: 10px;
    }
</style>
