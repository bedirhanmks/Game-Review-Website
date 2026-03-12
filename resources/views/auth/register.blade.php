@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100 position-relative mx-3">
    <div class="bg-white text-black shadow-lg position-relative" 
         style="max-width: 100%; width: 100%; max-width: 650px; padding: 2rem; border-radius: 2rem; border: 5px solid #9ca3af;">

        <div style="
           width: 100%;
           max-width: 380px; 
           height: 300px; 
           background: linear-gradient(145deg, #3a3a3a, #222222);
           border-radius: 0.8rem;
           border: 10px solid #606060;
           box-shadow:
             inset 0 0 15px #4d4d4d,
             4px 4px 15px rgba(0,0,0,0.8);
           position: relative;
           overflow: hidden;
           margin: 0 auto 1.5rem auto;">
            <div style="
               position: absolute;
               top: 12px; left: 12px; right: 12px; bottom: 12px;
               background: radial-gradient(circle at center, #000000 60%, #1c1c1c 100%);
               border-radius: 0.6rem;
               box-shadow:
                 inset 0 0 25px rgba(255,255,255,0.15);
               filter: drop-shadow(0 0 5px rgba(255,255,255,0.07));">
               <!-- Oyun içeriği buraya -->
            </div>
        </div>

        <!-- Başlık -->
        <h2 class="text-center fw-bold mb-4">Kayıt Ol</h2>

        <!-- Hata Mesajları -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Kullanıcı Adı</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="form-control bg-light text-dark border-secondary" style="font-size: 1.1rem; padding: 0.6rem;">
                @error('name')
                    <div class="text-danger mt-1" style="font-size: 0.9rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">E-posta Adresi</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="form-control bg-light text-dark border-secondary" style="font-size: 1.1rem; padding: 0.6rem;">
                @error('email')
                    <div class="text-danger mt-1" style="font-size: 0.9rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Şifre</label>
                <input id="password" type="password" name="password" required
                       class="form-control bg-light text-dark border-secondary" style="font-size: 1.1rem; padding: 0.6rem;">
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 0.9rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Şifreyi Onayla</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="form-control bg-light text-dark border-secondary" style="font-size: 1.1rem; padding: 0.6rem;">
                @error('password_confirmation')
                    <div class="text-danger mt-1" style="font-size: 0.9rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Kullanıcı Tipi</label>
                <select id="role" name="role" required
                        class="form-select bg-light text-dark border-secondary" style="font-size: 1.1rem; padding: 0.6rem;">
                    <option value="user">Kullanıcı</option>
                    <option value="company">Şirket</option>
                </select>
            </div>

            <div class="d-grid mb-4">
                <button type="submit" class="btn btn-success fw-bold py-3" style="font-size: 1.2rem;">
                    Kayıt Ol
                </button>
            </div>

            <div class="d-flex justify-content-center small" style="font-size: 0.95rem;">
                <span>Zaten hesabınız var mı? </span>
                <a href="{{ route('login') }}" class="text-info ms-2">Giriş Yap</a>
            </div>
        </form>

        <!-- Konsol alt dekorları -->
        <div class="position-relative w-100 mt-5" style="height: 110px;">
            <div class="position-absolute start-0 ps-4" style="bottom: 0;">
                <img src="{{ asset('images/dpad-icon.png') }}" alt="D-pad" style="width: 100px; height: 100px;">
            </div>

            <div class="position-absolute end-0 pe-4 d-flex gap-3" style="bottom: 0;">
                <button class="btn btn-success rounded-circle" style="width: 60px; height: 60px;" disabled>1</button>
                <button class="btn btn-success rounded-circle" style="width: 60px; height: 60px;" disabled>2</button>
            </div>

            <div class="position-absolute start-50 translate-middle-x" style="bottom: 10px;">
                <div class="bg-dark rounded" style="width: 80px; height: 15px; transform: rotate(-45deg);"></div>
            </div>
        </div>

    </div>
</div>
@endsection
