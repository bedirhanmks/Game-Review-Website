@extends('layouts.admin')

@section('content')
<div class="container">
    <h1 class="mb-4">Oyun Düzenle</h1>

    <form action="{{ route('admin.games.update', $game->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')  <!-- Burada PUT metodunu belirtmek için bu satır kullanılmalıdır. -->

        <!-- Başlık Alanı -->
        <div class="mb-3">
            <label for="title" class="form-label">Başlık</label>
            <input type="text" class="form-control" name="title" id="title" value="{{ old('title', $game->title) }}" required>
        </div>

        <!-- Açıklama Alanı -->
        <div class="mb-3">
            <label for="description" class="form-label">Açıklama</label>
            <textarea class="form-control" name="description" id="description" required>{{ old('description', $game->description) }}</textarea>
        </div>

        <!-- Tür Alanı -->
        <div class="mb-3">
            <label for="genre" class="form-label">Tür</label>
            <input type="text" class="form-control" name="genre" id="genre" value="{{ old('genre', $game->genre) }}" required>
        </div>

        <!-- Çıkış Tarihi Alanı -->
        <div class="mb-3">
            <label for="release_date" class="form-label">Çıkış Tarihi</label>
            <input type="date" class="form-control" name="release_date" id="release_date" value="{{ old('release_date', $game->release_date) }}" required>
        </div>

        <!-- Geliştirici Alanı -->
        <div class="mb-3">
            <label for="developer" class="form-label">Geliştirici</label>
            <input type="text" class="form-control" name="developer" id="developer" value="{{ old('developer', $game->developer) }}" required>
        </div>

        <!-- Fiyat Alanı -->
        <div class="mb-3">
            <label for="price" class="form-label">Fiyat</label>
            <input type="number" class="form-control" name="price" id="price" value="{{ old('price', $game->price) }}" required>
        </div>

        <!-- Mevcut Resim -->
        @if($game->image)
        <div class="mb-3">
            <label class="form-label">Mevcut Resim</label>
            <img src="{{ asset('storage/' . $game->image) }}" alt="Mevcut Oyun Resmi" class="img-fluid" width="150">
        </div>
        @endif

        <!-- Yeni Resim Alanı -->
        <div class="mb-3">
            <label for="image" class="form-label">Yeni Resim</label>
            <input type="file" class="form-control" name="image" id="image" accept="image/*">
        </div>

        <!-- Trailer URL Alanı -->
        <div class="mb-3">
            <label for="trailer_url" class="form-label">Trailer URL</label>
            <input type="url" class="form-control" name="trailer_url" id="trailer_url" value="{{ old('trailer_url', $game->trailer_url) }}">
        </div>

        <!-- Diğer Resimler -->
        <div class="mb-3">
            <label for="images" class="form-label">Diğer Resimler</label>
            <input type="file" class="form-control" name="images[]" id="images" accept="image/*" multiple>

            @if ($game->images)
                <div class="mt-3 row">
                    @foreach (json_decode($game->images) as $image)
                        <div class="col-md-3 mb-3 text-center">
                            <img src="{{ asset('storage/' . $image) }}" alt="Ek Resim" class="img-fluid mb-2" width="100">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="delete_images[]" value="{{ $image }}" id="delete_{{ $loop->index }}">
                                <label class="form-check-label" for="delete_{{ $loop->index }}">
                                    Sil
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>


        <!-- Hata Mesajı (Eğer resim yükleme hatası varsa) -->
        @if ($errors->has('image'))
            <div class="alert alert-danger mt-3">
                <strong>{{ $errors->first('image') }}</strong>
            </div>
        @endif
        @if ($errors->has('images'))
            <div class="alert alert-danger mt-3">
                <strong>{{ $errors->first('images') }}</strong>
            </div>
        @endif
        @if ($errors->has('trailer_url'))
            <div class="alert alert-danger mt-3">
                <strong>{{ $errors->first('trailer_url') }}</strong>
            </div>
        @endif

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

        <!-- Güncelle Butonu -->
        <button type="submit" class="btn btn-primary">Güncelle</button>
    </form>
</div>
@endsection
