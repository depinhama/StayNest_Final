@props(['facilities'])

<div x-data="{ open: false }">
    <!-- Mobile toggle -->
    <div class="lg:hidden mb-4">
        <button type="button" @click="open = true" class="w-full flex items-center justify-center gap-2 border border-neutral-100 rounded-md px-4 py-2.5 text-sm font-medium text-neutral-900 bg-white shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 8h12M10 12h4" />
            </svg>
            Filter
        </button>
    </div>

    <!-- Desktop sidebar -->
    <aside class="hidden lg:block bg-white border border-neutral-100 rounded-xl p-5 shadow-sm">
        <x-filter-panel-form :facilities="$facilities" id-prefix="desktop" />
    </aside>

    <!-- Mobile bottom sheet -->
    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-50 lg:hidden"
        style="display: none;"
    >
        <div class="absolute inset-0 bg-black/40" @click="open = false"></div>
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-2xl p-5 max-h-[85vh] overflow-y-auto">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-neutral-900">Filter</h2>
                <button type="button" @click="open = false" aria-label="Tutup filter" class="h-9 w-9 flex items-center justify-center rounded-full hover:bg-neutral-100">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <x-filter-panel-form :facilities="$facilities" id-prefix="mobile" />
        </div>
    </div>
</div>
