{{-- <x-ui.btn-icon icon="fa-pen" tone="neutral|info|success|danger" href="..." title="Editar" :disabled="false" /> (sem href vira <button>; disabled vira <span> apagado) --}}
@props(['icon', 'tone' => 'neutral', 'href' => null, 'title' => null, 'disabled' => false, 'iconStyle' => 'fa-solid'])

@php
    $title = $title ? __($title) : $title;
    $tones = [
        'neutral' => 'text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800',
        'info'    => 'text-sky-600 hover:bg-sky-50 dark:text-sky-400 dark:hover:bg-sky-500/10',
        'success' => 'text-emerald-600 hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-emerald-500/10',
        'danger'  => 'text-red-500 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10',
    ];
    $iconClasses = 'inline-flex h-8 w-8 items-center justify-center rounded-lg text-sm transition-colors ' . ($tones[$tone] ?? $tones['neutral']);
@endphp

@if($disabled)
    <span title="{{ $title }}" aria-disabled="true" class="inline-flex h-8 w-8 cursor-not-allowed items-center justify-center rounded-lg text-sm text-slate-300 dark:text-slate-600"><i class="{{ $iconStyle }} {{ $icon }}"></i></span>
@elseif($href)
    <a href="{{ $href }}" title="{{ $title }}" {{ $attributes->merge(['class' => $iconClasses]) }}><i class="{{ $iconStyle }} {{ $icon }}"></i></a>
@else
    <button type="button" title="{{ $title }}" {{ $attributes->merge(['class' => $iconClasses]) }}><i class="{{ $iconStyle }} {{ $icon }}"></i></button>
@endif
