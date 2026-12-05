{{--
    <x-ui.select name="x" id="x"><option>...</option></x-ui.select>

    Mantém o <select> nativo (escondido) como fonte da verdade: name, x-model, onchange,
    old(), required e disabled continuam funcionando. Por cima desenha o dropdown estilizado
    e, com mais de 8 opções, uma busca.
    A função uiSelect() fica em admin-ui::partials.ui-scripts: o layout precisa incluí-la antes do Alpine.
    Com "multiple" fica o select nativo.
--}}
@php
    $nativeClass = 'w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 transition focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30 disabled:cursor-not-allowed disabled:opacity-60 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100';
    $isMultiple = $attributes->has('multiple');
@endphp
@if($isMultiple)
<select {{ $attributes->merge(['class' => $nativeClass]) }}>
    {{ $slot }}
</select>
@else
<div {{ $attributes->only('class')->merge(['class' => 'relative']) }} x-data="uiSelect()"
     x-on:click.outside="close()"
     x-on:keydown.escape.stop="if (open) close(true)">
    <select x-ref="native" tabindex="-1" aria-hidden="true" {{ $attributes->except('class')->merge(['class' => 'pointer-events-none absolute inset-0 h-full w-full opacity-0']) }}>
        {{ $slot }}
    </select>

    <button type="button" x-ref="trigger" aria-haspopup="listbox" x-bind:aria-expanded="open" x-bind:disabled="disabled"
            x-on:click="toggle()"
            x-on:keydown.arrow-down.prevent="move(1)" x-on:keydown.arrow-up.prevent="move(-1)"
            x-on:keydown.enter.prevent="open ? pick(filtered[active]) : show()"
            x-on:keydown.space.prevent="if (!open) show()"
            class="relative flex w-full items-center rounded-xl border border-slate-200 bg-white py-2 pl-3 pr-9 text-left text-sm transition focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30 disabled:cursor-not-allowed disabled:opacity-60 dark:border-slate-700 dark:bg-slate-800"
            x-bind:class="open && 'border-brand ring-2 ring-brand/30'">
        <span class="block truncate" x-bind:class="label ? 'text-slate-900 dark:text-slate-100' : 'text-slate-400 dark:text-slate-500'" x-text="label || placeholder || ' '"></span>
        <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400 transition-transform" x-bind:class="open && 'rotate-180'"></i>
    </button>

    <div x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0"
         class="absolute z-30 mt-1 w-full min-w-[12rem] overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg dark:border-slate-700 dark:bg-slate-800">
        <div x-show="searchable" class="border-b border-slate-100 p-2 dark:border-slate-700">
            <input type="text" x-ref="search" x-model="query" autocomplete="off" placeholder="{{ __('Buscar...') }}"
                   x-on:input="active = 0"
                   x-on:keydown.arrow-down.prevent="move(1)" x-on:keydown.arrow-up.prevent="move(-1)"
                   x-on:keydown.enter.prevent="pick(filtered[active])" x-on:keydown.tab="close()"
                   class="w-full rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-sm text-slate-900 placeholder-slate-400 focus:border-brand focus:outline-none focus:ring-2 focus:ring-brand/30 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
        </div>
        <ul x-ref="list" role="listbox" class="max-h-60 overflow-auto py-1">
            <template x-for="(item, index) in filtered" :key="index + '|' + item.value">
                <li>
                    <p x-show="item.group && (index === 0 || filtered[index - 1].group !== item.group)"
                       class="px-3 pb-1 pt-2 text-xs font-semibold uppercase tracking-wide text-slate-400 dark:text-slate-500" x-text="item.group"></p>
                    <button type="button" role="option" x-bind:aria-selected="item.value === value" x-bind:disabled="item.disabled"
                            x-bind:data-active="index === active"
                            x-on:click="pick(item)" x-on:mouseenter="if (!item.disabled) active = index"
                            class="flex w-full items-center justify-between gap-3 px-3 py-2 text-left text-sm text-slate-700 disabled:cursor-not-allowed disabled:opacity-50 dark:text-slate-200"
                            x-bind:class="[index === active ? 'bg-slate-50 dark:bg-slate-700' : '', item.group ? 'pl-5' : '']">
                        <span class="truncate" x-bind:class="item.value === '' && 'text-slate-500 dark:text-slate-400'" x-text="item.label"></span>
                        <i class="fa-solid fa-check text-xs text-brand" x-show="item.value === value && item.value !== ''"></i>
                    </button>
                </li>
            </template>
            <li x-show="filtered.length === 0" class="px-3 py-2 text-sm text-slate-500 dark:text-slate-400">{{ __('Nada encontrado') }}</li>
        </ul>
    </div>
</div>
@endif
