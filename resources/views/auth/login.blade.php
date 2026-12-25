<x-guest-layout>
    <div class="mb-6">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-indigo-600">SIPATEN</p>
        <p class="mt-2 text-sm leading-6 text-gray-500">Masukkan nama pengguna dan kata sandi admin untuk melanjutkan.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" data-turbo="false" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama Pengguna')" class="font-medium text-gray-700" />
            <x-text-input id="name" class="mt-2 block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500" type="text" name="name" :value="old('name')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" class="font-medium text-gray-700" />
            <x-text-input id="password" class="mt-2 block w-full rounded-xl border-gray-200 bg-gray-50 px-4 py-3 text-sm focus:border-indigo-500 focus:bg-white focus:ring-indigo-500"
                type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center rounded-xl bg-indigo-700 py-3 text-sm font-semibold hover:bg-indigo-800 focus:bg-indigo-800 active:bg-indigo-900">
                {{ __('Masuk') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
