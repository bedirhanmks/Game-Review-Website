@extends('layouts.app')

@section('content')
    <div class="min-h-screen flex items-center justify-center" style="background: linear-gradient(to right, #121212, #4b5563); padding: 2rem;">
        <div class="bg-white p-6 rounded shadow-md w-full max-w-md text-gray-800">

            <div class="mb-4 text-sm">
                {{ __('Kaydolduğunuz için teşekkürler! Başlamadan önce, lütfen e-posta adresinizi doğrulamak için size gönderdiğimiz bağlantıya tıklayın. E-postayı almadıysanız, size memnuniyetle yenisini gönderebiliriz.') }}
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ __('Yeni bir doğrulama bağlantısı, kayıt sırasında belirttiğiniz e-posta adresine gönderildi.') }}
                </div>
            @endif

            <div class="mt-4 flex items-center justify-between">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf

                    <x-primary-button>
                        {{ __('Doğrulama E-postasını Tekrar Gönder') }}
                    </x-primary-button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        {{ __('Çıkış Yap') }}
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
