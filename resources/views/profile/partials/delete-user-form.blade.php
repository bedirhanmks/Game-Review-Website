<section class="space-y-6 bg-gray-800 p-6 rounded-lg shadow-xl">
    <header class="bg-transparent py-4">
        <div class="container mx-auto">
            <h2 class="text-2xl font-semibold text-white">
                {{ __('Hesap Silme') }}
            </h2>

            <p class="mt-2 text-lg text-gray-400">
                {{ __('Hesabınız silindiğinde, tüm kaynakları ve verileri kalıcı olarak silinecektir. Hesabınızı silmeden önce, saklamak istediğiniz verileri veya bilgileri indirmeniz gerekmektedir.') }}
            </p>
        </div>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700 text-white py-2 px-6 rounded-lg shadow-lg transition duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
    >{{ __('Hesabı Sil') }}</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 rounded-lg bg-gray-800 shadow-xl">
            @csrf
            @method('delete')

            <h2 class="text-2xl font-semibold text-white">
                {{ __('Hesabınızı silmek istediğinizden emin misiniz?') }}
            </h2>

            <p class="mt-2 text-lg text-white">
                {{ __('Hesabınız silindiğinde, tüm verileriniz kalıcı olarak silinecektir. Hesabınızı kalıcı olarak silmek istediğinizi onaylamak için lütfen şifrenizi girin.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Şifre') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full bg-gray-700 text-white p-4 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                    placeholder="{{ __('Şifre') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2 text-red-500" />
            </div>

            <div class="mt-6 flex justify-end">
                <x-secondary-button x-on:click="$dispatch('close')" class="bg-gray-300 hover:bg-gray-400 text-gray-900 py-2 px-6 rounded-lg shadow-lg transition duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                    {{ __('İptal') }}
                </x-secondary-button>

                <x-danger-button class="ms-3 bg-red-600 hover:bg-red-700 text-white py-2 px-6 rounded-lg shadow-lg transition duration-300 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2">
                    {{ __('Hesabı Sil') }}
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
