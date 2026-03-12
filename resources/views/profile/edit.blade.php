@extends('layouts.app')

@section('content')
<div class="py-12 sm:px-6 lg:px-8"> 
    <div class="max-w-7xl mx-auto space-y-6">
        <!-- Profil Bilgilerini Güncelleme Formu -->
                <div class="px-4 py-5 sm:px-6">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>
        </div>

        <!-- Şifreyi Güncelleme Formu -->
        <div class="py-12 sm:px-6 lg:px-8"> 
            <div class="max-w-7xl mx-auto space-y-6"> 
                <div class="px-4 py-5 sm:px-6">
                    @include('profile.partials.update-password-form')
                </div>
            </div>
        </div>

        <!-- Kullanıcıyı Silme Formu -->
        <div class="py-12 sm:px-6 lg:px-8"> 
            <div class="max-w-7xl mx-auto space-y-6">
                <div class="px-4 py-5 sm:px-6">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
