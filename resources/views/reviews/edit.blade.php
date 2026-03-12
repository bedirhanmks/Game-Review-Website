@extends('layouts.app')

@section('content')
<div class="min-h-screen py-6 sm:px-6 lg:px-8 overflow-auto flex items-center justify-center">
    <div class="max-w-2xl w-full bg-gray-800 p-8 rounded-lg shadow-xl">
        <h2 class="text-4xl font-semibold text-center mb-6 text-white">Yorum Düzenle</h2>

        <form id="editReviewForm">
            @csrf
            @method('PATCH')
            <input type="hidden" id="reviewId" value="{{ $review->id }}">

            <div class="mb-6">
                <label for="comment" class="form-label text-lg font-semibold text-white">Yorum:</label>
                <textarea name="comment" id="comment" class="form-control bg-gray-700 text-black p-4 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-green-500" required>{{ $review->comment }}</textarea>
            </div>

            <div class="mb-6">
                <label for="rating" class="form-label text-lg font-semibold text-white">Puan:</label>
                <div class="c-ratingBar">
                    @for ($i = 1; $i <= 10; $i++)
                        <div class="c-ratingBar_rating" data-rating="{{ $i }}">
                            <span class="rating-number">{{ $i }}</span>
                        </div>
                    @endfor
                </div>
                <input type="hidden" name="rating" id="rating" value="{{ $review->rating }}">
            </div>

            <div class="flex justify-between space-x-4">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white py-2 px-6 rounded-lg shadow-lg transition duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    Yorumu Güncelle
                </button>

                <a href="{{ route('reviews.my') }}" class="bg-gray-600 hover:bg-gray-700 text-white py-2 px-6 rounded-lg shadow-lg transition duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    Geri Dön
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    // Puan kutularını seç
    const ratingBarItems = document.querySelectorAll('.c-ratingBar_rating');
    let selectedRating = {{ $review->rating }}; // Başlangıçta mevcut puan

    // Rating bar üzerindeki her bir puan elemanına tıklama olayı ekleyelim
    ratingBarItems.forEach(item => {
        item.addEventListener('click', () => {
            // Seçilen puanı kaydet
            selectedRating = item.getAttribute('data-rating');
            document.getElementById('rating').value = selectedRating;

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

    // AJAX form gönderimi
    $('#editReviewForm').on('submit', function(e) {
        e.preventDefault();  // Formun normal şekilde gönderilmesini engelle

        var formData = $(this).serialize();  // Form verilerini al
        var reviewId = $('#reviewId').val();  // Yorum ID'si

        $.ajax({
            url: '/reviews/' + reviewId,
            method: 'PATCH',
            data: formData,
            success: function(response) {
                if (response.success) {
                    // Başarılı ise popup mesajı göster
                    $('body').append('<div id="popupMessage" style="position: fixed; top: 10%; left: 50%; transform: translateX(-50%); background-color: green; color: white; padding: 10px; border-radius: 5px; z-index: 9999;">Yorumunuz başarıyla güncellendi!</div>');

                    // Pop-up mesajını 2 saniye sonra gizle ve yönlendir
                    setTimeout(function() {
                        $('#popupMessage').fadeOut();
                        window.location.href = "{{ route('reviews.my') }}";  // 'my_reviews' sayfasına yönlendir
                    }, 2000); // 2000ms = 2 saniye
                }
            },
            error: function(xhr, status, error) {
                alert('Yorum güncellenirken bir hata oluştu.');
            }
        });
    });
</script>

<style>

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

</style>
@endsection
