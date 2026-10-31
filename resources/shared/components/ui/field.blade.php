{{-- Label + controle. Uso: <x-ui.field label="Nome" name="name" tip="Explicação curta (opcional)"> <x-ui.input name="name" /> <x-slot name="hint">Texto de ajuda</x-slot> </x-ui.field> --}}
@props(['label', 'name' => null, 'tip' => null])

<div {{ $attributes->merge(['class' => 'space-y-1']) }}>
    <label @if($name) for="{{ $name }}" @endif class="block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __($label) }}</label>
    {{ $slot }}
    @if($tip)
        <p class="mt-1.5 flex items-start gap-1.5 rounded-lg bg-sky-50 px-2.5 py-1.5 text-xs leading-snug text-sky-800 dark:bg-sky-500/10 dark:text-sky-200">
            <i class="fa-solid fa-circle-info mt-0.5 flex-shrink-0"></i>
            <span>{!! nl2br(e(__($tip))) !!}</span>
        </p>
    @endif
    @isset($hint)
        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $hint }}</p>
    @endisset
</div>
