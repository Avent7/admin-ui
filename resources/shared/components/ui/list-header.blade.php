{{-- Barra de listagem: botão Adicionar + busca. <x-ui.list-header :create="route('x.create')" :index="route('x.index')" /> (slot = botões extras) --}}
@props(['create' => null, 'index'])

<div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800 md:flex-row md:items-center md:justify-between">
    <div class="flex items-center gap-2">
        @if($create)
            <x-ui.btn variant="success" :href="$create" icon="fa-plus">{{ __('Adicionar') }}</x-ui.btn>
        @endif
        {{ $slot }}
    </div>

    <form action="{{ $index }}" method="GET" class="flex w-full items-center gap-2 md:max-w-md">
        <input type="hidden" value="{{ request('field') }}" name="field">
        <input type="hidden" value="{{ request('sort') }}" name="sort">

        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400"></i>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Procurar') }}" autocomplete="off"
                   class="w-full rounded-xl border border-slate-200 bg-white py-2 pl-9 pr-3 text-sm text-slate-900 placeholder-slate-400 transition focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder-slate-500">
        </div>

        <x-ui.btn type="submit" variant="neutral">{{ __('Buscar') }}</x-ui.btn>
        <x-ui.btn-icon :href="$index" icon="fa-xmark" title="Limpar busca" />
    </form>
</div>
