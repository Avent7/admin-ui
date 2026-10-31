{{-- <x-ui.input type="text|email|color|file|..." name="x" id="x" /> (id = name por padrão) --}}
@props(['type' => 'text'])

@php
    $inputBase = 'w-full rounded-xl border border-slate-200 bg-white text-sm text-slate-900 placeholder-slate-400 transition focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30 disabled:cursor-not-allowed disabled:opacity-60 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder-slate-500';
    $inputKinds = [
        'color' => 'h-10 cursor-pointer p-1',
        'file'  => 'px-3 py-1.5 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-medium file:text-slate-700 dark:file:bg-slate-700 dark:file:text-slate-200',
    ];
@endphp

<input type="{{ $type }}" {{ $attributes->merge(['class' => $inputBase . ' ' . ($inputKinds[$type] ?? 'px-3 py-2')]) }} />
