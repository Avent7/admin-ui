@props([
    'label',
    'value',
    'icon' => 'fa-solid fa-chart-simple',
    'tone' => 'sky',
    'hint' => null,
    'progress' => null,
])

@php
    // [fundo/cor do ícone, cor da barra de progresso]
    $tones = [
        'sky'     => ['bg-sky-100 text-sky-600 dark:bg-sky-500/15 dark:text-sky-300', 'bg-sky-500'],
        'indigo'  => ['bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-300', 'bg-indigo-500'],
        'teal'    => ['bg-teal-100 text-teal-600 dark:bg-teal-500/15 dark:text-teal-300', 'bg-teal-500'],
        'emerald' => ['bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-300', 'bg-emerald-500'],
        'amber'   => ['bg-amber-100 text-amber-600 dark:bg-amber-500/15 dark:text-amber-300', 'bg-amber-500'],
        'rose'    => ['bg-rose-100 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300', 'bg-rose-500'],
    ];
    $toneClasses = $tones[$tone] ?? $tones['sky'];
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900']) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="truncate text-sm font-medium text-slate-500 dark:text-slate-400">{{ __($label) }}</p>
            <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ is_numeric($value) ? number_format($value, 0, ',', '.') : $value }}</p>
        </div>
        <span class="inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl {{ $toneClasses[0] }}">
            <i class="{{ $icon }}"></i>
        </span>
    </div>

    @if(!is_null($progress))
        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
            <div class="h-full rounded-full {{ $toneClasses[1] }}" style="width: {{ max(0, min(100, (int) $progress)) }}%"></div>
        </div>
    @endif

    @if($hint)
        <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">{{ __($hint) }}</p>
    @endif
</div>
