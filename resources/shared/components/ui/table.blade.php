{{-- Uso: <x-ui.table><x-slot name="head"><th>...</th></x-slot> <tr>...</tr></x-ui.table> --}}
<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="w-full text-left text-sm">
        @isset($head)
            <thead class="text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">
                <tr class="border-b border-slate-100 dark:border-slate-800 [&>th]:px-5 [&>th]:py-3 [&>th]:font-semibold">{{ $head }}</tr>
            </thead>
        @endisset
        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 [&>tr>td]:px-5 [&>tr>td]:py-3 [&>tr]:transition-colors [&>tr:hover]:bg-slate-50 dark:[&>tr:hover]:bg-slate-800/40">
            {{ $slot }}
        </tbody>
    </table>
</div>
