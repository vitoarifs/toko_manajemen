<x-app-layout>
    <section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Profile Information') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __("Create your shop's profile information.") }}
            </p>
        </header>

        <form method="POST"
            action="{{ route('shops.store') }}"
            enctype="multipart/form-data"
            class="mt-6 space-y-6">

            @csrf

            {{-- NAMA TOKO --}}
            <div>
                <x-input-label value="Nama Toko" />
                <x-text-input
                    name="store_name"
                    type="text"
                    class="w-full"
                    value="{{ old('store_name', $profile?->store_name) }}"
                    required />
            </div>

            {{-- LOGO --}}
            <div>
                <x-input-label value="Logo Toko" />
                <input type="file" name="logo">

                @if($profile?->logo)
                    <img src="{{ asset('storage/'.$profile->logo) }}"
                        class="h-16 mt-2">
                @endif
            </div>

            {{-- EMAIL --}}
            <div>
                <x-input-label value="Email Toko" />
                <x-text-input
                    name="email"
                    type="email"
                    class="w-full"
                    value="{{ old('email', $profile?->email) }}" />
            </div>

            {{-- TELEPON --}}
            <div>
                <x-input-label value="No Telepon" />
                <x-text-input
                    name="phone"
                    type="text"
                    class="w-full"
                    value="{{ old('phone', $profile?->phone) }}" />
            </div>

            {{-- ALAMAT --}}
            <div>
                <x-input-label value="Alamat" />
                <textarea
                    name="address"
                    class="w-full border rounded p-2">{{ old('address', $profile?->address) }}</textarea>
            </div>

            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Simpan Profil Toko
            </button>

        </form>
    </section>
</x-app-layout>