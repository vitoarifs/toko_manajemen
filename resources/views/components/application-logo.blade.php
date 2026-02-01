@if($store && $store->logo)
    <img src="{{ asset('storage/' . $store->logo) }}" {{ $attributes->merge(['class' => 'h-9 w-auto']) }} alt="{{ $store->store_name }}">
@else
    {{-- Logo Default jika belum upload --}}
    <svg viewBox="0 0 316 316" xmlns="http://www.w3.org/2000/svg" {{ $attributes }}>
        <path d="M305.8 81.125C305.77 80.2092 305.275 79.3547 304.47 78.8605L154.558 0.151186C153.308 -0.0503953 152.016 -0.0503953 150.766 0.151186L0.853911 78.8605C0.0486805 79.3547 -0.446183 80.2092 -0.476029 81.125V234.776C-0.446183 235.692 0.0486805 236.546 0.853911 237.04L150.766 315.75C152.016 315.951 153.308 315.951 154.558 315.75L304.47 237.04C305.275 236.546 305.77 235.692 305.8 234.776V81.125Z" fill="currentColor"/>
    </svg>
@endif
