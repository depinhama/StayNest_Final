@props(['steps', 'current'])

@php
    $currentIndex = array_search($current, array_column($steps, 'value'));
    $isTerminalNegative = in_array($current, ['ditolak', 'dibatalkan'], true);
@endphp

<div class="w-full">
    <ol class="flex flex-col sm:flex-row sm:items-start gap-4 sm:gap-0">
        @foreach ($steps as $index => $step)
            @php
                $isDone = $currentIndex !== false && $index < $currentIndex;
                $isActive = $index === $currentIndex;
                $isPending = $currentIndex === false || $index > $currentIndex;

                $circleClasses = match(true) {
                    $isActive && $isTerminalNegative => 'bg-danger border-danger text-white',
                    $isActive => 'bg-primary border-primary text-white',
                    $isDone => 'bg-success border-success text-white',
                    default => 'bg-white border-neutral-500/30 text-neutral-500',
                };
            @endphp
            <li class="flex-1 flex sm:flex-col items-center sm:text-center gap-3 sm:gap-2 relative">
                @if (!$loop->last)
                    <div class="hidden sm:block absolute top-4 left-1/2 w-full h-0.5 {{ $isDone ? 'bg-success' : 'bg-neutral-500/20' }}" style="z-index:0;"></div>
                @endif
                <div class="relative z-10 h-8 w-8 shrink-0 rounded-full border-2 flex items-center justify-center text-xs font-bold {{ $circleClasses }}">
                    @if ($isDone)
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                    @else
                        {{ $index + 1 }}
                    @endif
                </div>
                <span class="text-sm {{ $isActive ? 'font-semibold text-neutral-900' : ($isPending ? 'text-neutral-500' : 'text-neutral-900') }}">
                    {{ $step['label'] }}
                </span>
            </li>
        @endforeach
    </ol>
</div>
