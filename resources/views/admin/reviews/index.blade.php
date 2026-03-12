@extends('layouts.admin')

@section('content')
<div class="container-fluid" style="padding-top: 60px;">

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


    <!-- Sayfa başına yorum sayısını seçme formu sağ üstte -->
    <div class="d-flex justify-content-end mb-4">
        <form method="GET" action="{{ route('admin.reviews.index') }}" class="d-flex align-items-center">
            <label for="perPage" class="me-2 mb-0">Sayfa başına yorum sayısı:</label>
            <select name="perPage" id="perPage" onchange="this.form.submit()" class="form-select" style="min-width: 80px;">
                <option value="5" {{ request('perPage') == 5 ? 'selected' : '' }}>5</option>
                <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                <option value="15" {{ request('perPage') == 15 ? 'selected' : '' }}>15</option>
                <option value="20" {{ request('perPage') == 20 ? 'selected' : '' }}>20</option>
            </select>
        </form>
    </div>

    <!-- Yorumlar -->
    <div class="row">
        
        <!-- Onay Bekleyen Yorumlar -->
        <div class="col-12 col-md-6 mb-4">
            <h2>Onay Bekleyen Yorumlar</h2>
            @foreach($pendingReviews as $review)
                <div class="border p-3 mb-3">
                    <strong>{{ $review->user->name ?? 'Kullanıcı yok' }}</strong> 
                    <span>({{ $review->reviewer_type }})</span> <br>
                    <strong>Oyun:</strong> {{ $review->game->title }} <br>
                    <strong>Puan:</strong> {{ $review->rating }} <br>
                    <p>{{ $review->comment }}</p>

                    <form action="{{ route('admin.reviews.approve', $review->id) }}" method="POST" class="d-inline-block">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Onayla</button>
                    </form>

                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline-block ms-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Bu yorumu silmek istediğinize emin misiniz?')" class="btn btn-danger btn-sm">Sil</button>
                    </form>
                </div>
            @endforeach
        </div>

        <!-- Onaylanmış Yorumlar -->
        <div class="col-12 col-md-6 mb-4">
            <h2>Onaylanmış Yorumlar</h2>
            @foreach($approvedReviews as $review)
                <div class="border p-3 mb-3">
                    <strong>{{ $review->user->name ?? 'Kullanıcı yok' }}</strong> 
                    <span>({{ $review->reviewer_type }})</span> <br>
                    <strong>Oyun:</strong> {{ $review->game->title }} <br>
                    <strong>Puan:</strong> {{ $review->rating }} <br>
                    <p>{{ $review->comment }}</p>

                    <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST" class="d-inline-block ms-2">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Bu yorumu silmek istediğinize emin misiniz?')" class="btn btn-danger btn-sm">Sil</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Sayfalama (Mobilde de düzgün yerleşim) -->
    <div class="d-flex justify-content-between mt-3">
        <div class="w-50">
            {{ $pendingReviews->links() }}
        </div>
        <div class="w-50 text-end">
            {{ $approvedReviews->links() }}
        </div>
    </div>
</div>

@endsection
