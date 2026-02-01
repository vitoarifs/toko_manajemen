<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">
                            {{ __('Informasi Profil Toko') }}
                        </h2>

                        <p class="mt-1 text-sm text-gray-600">
                            {{ __("Lengkapi detail profil toko Anda untuk memudahkan pelanggan mengenali bisnis Anda.") }}
                        </p>
                    </header>

                    <form method="POST"
                        action="{{ route('shops.store') }}"
                        enctype="multipart/form-data"
                        class="mt-6 space-y-6">

                        @csrf

                        <div>
                            <x-input-label for="store_name" value="Nama Toko" />
                            <x-text-input
                                id="store_name"
                                name="store_name"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('store_name', $profile?->store_name)"
                                required
                                autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('store_name')" />
                        </div>

                        <div>
                            <x-input-label for="logo" value="Logo Toko" />
                            
                            <div class="mt-2 flex items-center gap-4">
                                <div id="preview-container">
                                    @if($profile?->logo)
                                        <img id="logo-preview" src="{{ asset('storage/'.$profile->logo) }}"
                                            class="h-16 w-16 object-cover rounded-md border shadow-sm">
                                    @else
                                        <div id="placeholder-preview" class="h-16 w-16 bg-gray-100 flex items-center justify-center rounded-md border border-dashed border-gray-300">
                                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <img id="logo-preview" class="hidden h-16 w-16 object-cover rounded-md border shadow-sm">
                                    @endif
                                </div>

                                <input type="file" 
                                    name="logo" 
                                    id="logo"
                                    accept="image/*"
                                    onchange="previewImage(this)"
                                    class="block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-indigo-50 file:text-indigo-700
                                    hover:file:bg-indigo-100 cursor-pointer">
                            </div>
                            <x-input-error class="mt-2" :messages="$errors->get('logo')" />
                        </div>

                        <div>
                            <x-input-label for="email" value="Email Toko" />
                            <x-text-input
                                id="email"
                                name="email"
                                type="email"
                                class="mt-1 block w-full"
                                :value="old('email', $profile?->email)" />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div>
                            <x-input-label for="phone" value="No Telepon" />
                            <x-text-input
                                id="phone"
                                name="phone"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('phone', $profile?->phone)" />
                            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                        </div>

                        <div>
                            <x-input-label for="address" value="Alamat" />
                            <textarea
                                id="address"
                                name="address"
                                rows="3"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                >{{ old('address', $profile?->address) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('address')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>
                                {{ __('Simpan Profil Toko') }}
                            </x-primary-button>

                            @if (session('status') === 'profile-updated')
                                <p
                                    x-data="{ show: true }"
                                    x-show="show"
                                    x-transition
                                    x-init="setTimeout(() => show = false, 2000)"
                                    class="text-sm text-gray-600"
                                >{{ __('Tersimpan.') }}</p>
                            @endif
                        </div>

                    </form>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    function previewImage(input) {
        const preview = document.getElementById('logo-preview');
        const placeholder = document.getElementById('placeholder-preview');
        const file = input.files[0];
        const reader = new FileReader();

        reader.onload = function(e) {
            preview.src = e.target.result;
            
            preview.classList.remove('hidden');
            
            if (placeholder) {
                placeholder.classList.add('hidden');
            }
        }

        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>