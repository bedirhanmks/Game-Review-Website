<section class="space-y-6 bg-gray-800 p-6 rounded-lg shadow-xl mt-16"> <!-- Navbar ile çakışmayı engellemek için margin-top ekledik -->
    <header class="bg-transparent"> 
        <h2 class="text-2xl font-semibold text-white">
            {{ __('Profil Bilgileri') }}
        </h2>

        <p class="mt-2 text-lg text-gray-400">
            {{ __("Hesabınızın profil bilgilerini ve e-posta adresini güncelleyebilirsiniz.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('İsim')" class="text-white" />
            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full bg-gray-700 text-white p-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error class="mt-2 text-red-500" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('E-posta')" class="text-white" />
            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-1 block w-full bg-gray-700 text-white p-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
            />
            <x-input-error class="mt-2 text-red-500" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4">
                    <p class="text-sm text-gray-400">
                        {{ __('E-posta adresiniz doğrulanmamış.') }}

                        <button
                            form="send-verification"
                            class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500"
                        >
                            {{ __('Doğrulama e-postasını yeniden gönderin.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('Yeni bir doğrulama bağlantısı e-posta adresinize gönderildi.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex justify-end space-x-4">
            <x-primary-button class="bg-green-600 hover:bg-green-700 text-white py-2 px-6 rounded-lg shadow-lg transition duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                {{ __('Kaydet') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-400"
                >{{ __('Kaydedildi.') }}</p>
            @endif
        </div>
    </form>
</section>
