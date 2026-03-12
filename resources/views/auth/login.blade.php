@extends('layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="bg-white text-black shadow-lg position-relative mx-3"
         style="max-width: 100%; width: 100%; max-width: 650px; padding: 2rem; border-radius: 2rem; border: 5px solid #9ca3af;">
         
        <!-- (Buradaki oyun konsolu görünümü ve form içeriği aynı) -->
        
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
               filter: drop-shadow(0 0 5px rgba(255,255,255,0.07));
               ">
               <!-- Oyun içeriği buraya -->
            </div>
        </div>

        <h2 class="text-center fw-bold mb-4">Giriş Yap</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">E-posta</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="form-control bg-light text-dark border-secondary" style="font-size: 1.1rem; padding: 0.6rem;">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Şifre</label>
                <input type="password" name="password" id="password" required
                       class="form-control bg-light text-dark border-secondary" style="font-size: 1.1rem; padding: 0.6rem;">
            </div>

            <div class="form-check d-flex justify-content-center mb-4">
                <input class="form-check-input me-2 bg-light border-secondary" type="checkbox" name="remember" id="remember_me" style="width: 1.4rem; height: 1.4rem;">
                <label class="form-check-label" for="remember_me" style="font-size: 1rem;">Beni Hatırla</label>
            </div>

            <div class="d-grid mb-4">
                <button type="submit" class="btn btn-success fw-bold py-3" style="font-size: 1.2rem;">Giriş Yap</button>
            </div>

            <div class="d-flex justify-content-between small" style="font-size: 0.95rem;">
                <a href="{{ route('password.request') }}" class="text-info">Şifremi Unuttum?</a>
                <div>
                    <span>Hesabınız yok mu? </span>
                    <a href="{{ route('register') }}" class="text-info">Kayıt Ol</a>
                </div>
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
