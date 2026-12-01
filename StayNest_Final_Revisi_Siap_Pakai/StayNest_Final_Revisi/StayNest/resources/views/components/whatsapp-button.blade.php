
@props(['unit'])

@auth
    @php
        $message = "Halo, saya tertarik dengan unit {$unit->name} di {$unit->properti->name}. Lihat detail: " . route('unit.show', $unit);

        // Nomor WhatsApp StayNest
        $phone = '6285143740312';
    @endphp

    <a
        href="https://wa.me/{{ $phone }}?text={{ urlencode($message) }}"
        target="_blank"
        rel="noopener noreferrer"
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 bg-success hover:bg-success/90 text-white text-sm font-semibold rounded-md px-4 py-3 min-h-[44px]']) }}
    >
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-current" aria-hidden="true">
            <path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 1.75.46 3.45 1.32 4.95L2 22l5.29-1.39a9.9 9.9 0 0 0 4.75 1.21h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.85 9.85 0 0 0 12.04 2zm0 18.13h-.01a8.2 8.2 0 0 1-4.19-1.15l-.3-.18-3.14.82.84-3.06-.2-.31a8.22 8.22 0 0 1-1.26-4.39c0-4.54 3.7-8.24 8.25-8.24 2.2 0 4.27.86 5.83 2.42a8.18 8.18 0 0 1 2.41 5.82c0 4.55-3.7 8.24-8.24 8.24zm4.52-6.16c-.25-.12-1.47-.72-1.7-.81-.23-.08-.4-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.04-.38-1.99-1.22-.73-.65-1.23-1.46-1.37-1.7-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.15.16-.25.25-.42.08-.17.04-.31-.02-.44-.06-.12-.56-1.34-.76-1.84-.2-.48-.4-.42-.56-.42h-.48c-.17 0-.44.06-.67.31-.23.25-.87.85-.87 2.08 0 1.23.89 2.42 1.02 2.58.12.17 1.75 2.67 4.24 3.74.59.26 1.05.41 1.41.52.59.19 1.13.16 1.56.1.48-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.14-1.18-.06-.11-.23-.17-.48-.29z"/>
        </svg>

        Kontak via WhatsApp
    </a>

@else

    <a
        href="{{ route('login') }}"
        {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 bg-neutral-100 hover:bg-neutral-100/70 text-neutral-900 text-sm font-semibold rounded-md px-4 py-3 min-h-[44px] border border-neutral-100']) }}
    >
        Login untuk Kontak WhatsApp
    </a>

@endauth
