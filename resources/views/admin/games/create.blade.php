@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Oyun Ekle</h1>

    <form action="{{ route('admin.games.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Başlık Alanı -->
        <div class="mb-3">
            <label for="title" class="form-label">Başlık</label>
            <input type="text" class="form-control" id="title" name="title" required>
        </div>

        <!-- Açıklama Alanı -->
        <div class="mb-3">
            <label for="description" class="form-label">Açıklama</label>
            <textarea class="form-control" id="description" name="description" required></textarea>
        </div>

        <!-- Tür Alanı -->
        <div class="mb-3">
            <label for="genre" class="form-label">Tür</label>
            <input type="text" class="form-control" id="genre" name="genre" required>
        </div>

        <!-- Çıkış Tarihi Alanı -->
        <div class="mb-3">
            <label for="release_date" class="form-label">Çıkış Tarihi</label>
            <input type="date" class="form-control" id="release_date" name="release_date" required>
        </div>

        <!-- Geliştirici Alanı -->
        <div class="mb-3">
            <label for="developer" class="form-label">Geliştirici</label>
            <input type="text" class="form-control" id="developer" name="developer" required>
        </div>

        <!-- Fiyat Alanı -->
        <div class="mb-3">
            <label for="price" class="form-label">Fiyat</label>
            <input type="number" class="form-control" id="price" name="price" required min="0">
        </div>

       <!-- Resim Alanı -->
        <div class="mb-3">
            <label for="image" class="form-label">Resim</label>
            
            <!-- Eğer mevcut bir resim varsa, bu resmi göster -->
            @if(isset($game->image))
            <div class="mb-2">
                <label class="form-label">Mevcut Resim</label>
                <img src="{{ asset('storage/' . $game->image) }}" alt="Mevcut Oyun Resmi" class="img-fluid" width="150">
            </div>
            @endif
            
            <!-- Resim için dosya yükleme alanı -->
            <input type="file" class="form-control" id="image" name="image" accept="image/*">
        </div>

        <!-- Resim Alanı (Birden fazla resim için) -->
        <div class="mb-3">
            <label for="images" class="form-label">Resimler</label>
            <input type="file" class="form-control" id="images" name="images[]" multiple>
        </div>

        <!-- Trailer URL (YouTube linki) Alanı -->
        <div class="mb-3">
            <label for="trailer_url" class="form-label">Trailer URL (YouTube)</label>
            <input type="text" class="form-control" id="trailer_url" name="trailer_url">
            <small class="form-text text-muted">YouTube linki giriniz.</small>
        </div>
        
        <div class="mb-3">
            <label for="pegi" class="form-label">PEGI Derecelendirmesi</label>
            <select name="pegi" id="pegi" class="form-control">
                <option value="">Seçiniz</option>
                <option value="3" {{ old('pegi', $game->pegi ?? '') == 3 ? 'selected' : '' }}>3+</option>
                <option value="7" {{ old('pegi', $game->pegi ?? '') == 7 ? 'selected' : '' }}>7+</option>
                <option value="12" {{ old('pegi', $game->pegi ?? '') == 12 ? 'selected' : '' }}>12+</option>
                <option value="16" {{ old('pegi', $game->pegi ?? '') == 16 ? 'selected' : '' }}>16+</option>
                <option value="18" {{ old('pegi', $game->pegi ?? '') == 18 ? 'selected' : '' }}>18+</option>
            </select>
            @error('pegi')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="game_url" class="form-label">Oyun Sayfası URL'si</label>
            <input type="url" name="game_url" id="game_url" class="form-control" value="{{ old('game_url', $game->game_url ?? '') }}" placeholder="https://store.gamepowered.com/app/XXXXXX/">
            @error('game_url')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <!-- Gönder Butonu -->
        <button type="submit" class="btn btn-primary">Oyun Ekle</button>
    </form>
</div>
@endsection
