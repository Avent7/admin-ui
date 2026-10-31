@props(['tone' => 'success', 'timeout' => 10000])

@php
    $alertTones = [
        'success' => ['fa-circle-check', 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-200'],
        'danger'  => ['fa-circle-xmark', 'border-red-200 bg-red-50 text-red-800 dark:border-red-900 dark:bg-red-950 dark:text-red-200'],
        'warning' => ['fa-triangle-exclamation', 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-900 dark:bg-amber-950 dark:text-amber-200'],
    ];
    $alertTone = $alertTones[$tone] ?? $alertTones['success'];
@endphp

{{-- Alerta com botão fechar e fechamento automático (padrão: 10s). Pausa o timer enquanto o mouse estiver sobre ele. --}}
<div x-data="{ show: true, timer: null,
               start() { this.timer = setTimeout(() => { this.show = false }, {{ (int) $timeout }}) },
               stop() { clearTimeout(this.timer) } }"
     x-init="start()"
     x-show="show"
     x-transition.opacity.duration.300ms
     x-on:mouseenter="stop()"
     x-on:mouseleave="start()"
     class="mb-4 flex items-start gap-3 rounded-2xl border px-4 py-3 text-sm {{ $alertTone[1] }}"
     role="alert">
    <i class="fa-solid {{ $alertTone[0] }} mt-0.5"></i>
    <div class="flex-1">{{ $slot }}</div>
    <button type="button" x-on:click="show = false; stop()" class="opacity-60 transition-opacity hover:opacity-100" aria-label="{{ __('Fechar') }}">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
