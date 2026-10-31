{{-- <x-ui.btn variant="primary|success|danger|neutral" size="sm|md" icon="fa-plus" href="...">Texto</x-ui.btn> (sem href vira <button>) --}}
@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'type' => 'button', 'icon' => null])

@php
    $variants = [
        'primary' => 'bg-brand text-white hover:opacity-90',
        'success' => 'bg-emerald-700 text-white hover:bg-emerald-800',
        'danger'  => 'bg-red-600 text-white hover:bg-red-700',
        'neutral' => 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700',
    ];
    $sizes = [
        'sm' => 'px-3 py-1.5 text-xs',
        'md' => 'px-4 py-2 text-sm',
    ];
    $btnClasses = 'inline-flex items-center justify-center gap-2 rounded-xl font-medium transition disabled:cursor-not-allowed disabled:opacity-50 '
        . ($variants[$variant] ?? $variants['primary']) . ' '
        . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $btnClasses]) }}>@if($icon)<i class="fa-solid {{ $icon }}"></i>@endif{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $btnClasses]) }}>@if($icon)<i class="fa-solid {{ $icon }}"></i>@endif{{ $slot }}</button>
@endif
