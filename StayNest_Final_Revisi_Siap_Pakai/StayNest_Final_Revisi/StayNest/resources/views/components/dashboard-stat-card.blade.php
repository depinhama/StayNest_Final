@props(['label', 'value', 'href' => null])

@if ($href)
    <a href="{{ $href }}" class="block bg-white rounded-xl border border-neutral-100 shadow-sm p-5 hover:shadow-md transition">
        <p class="text-3xl font-extrabold text-primary">{{ $value }}</p>
        <p class="mt-1 text-sm text-neutral-500">{{ $label }}</p>
    </a>
@else
    <div class="bg-white rounded-xl border border-neutral-100 shadow-sm p-5">
        <p class="text-3xl font-extrabold text-primary">{{ $value }}</p>
        <p class="mt-1 text-sm text-neutral-500">{{ $label }}</p>
    </div>
@endif
