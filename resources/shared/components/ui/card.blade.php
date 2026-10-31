@props([
    'title' => null,
    'subtitle' => null,
    'flush' => false,
])

<section {{ $attributes->merge(['class' => 'flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900']) }}>
    @if($title || isset($actions))
        <header class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
            <div class="min-w-0">
                <h2 class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">{{ __($title) }}</h2>
                @if($subtitle)
                    <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ __($subtitle) }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex flex-shrink-0 items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div class="flex-1 {{ $flush ? '' : 'p-5' }}">
        {{ $slot }}
    </div>
</section>
