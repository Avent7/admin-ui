@props(['variant' => 'neutral'])

@php
    $variants = [
        'neutral' => 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300',
        'brand'   => 'bg-brand/10 text-brand dark:bg-brand/30 dark:text-white',
        'success' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
        'warning' => 'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
        'danger'  => 'bg-red-100 text-red-700 dark:bg-red-500/15 dark:text-red-300',
        'info'    => 'bg-sky-100 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium ' . ($variants[$variant] ?? $variants['neutral'])]) }}>{{ $slot }}</span>
