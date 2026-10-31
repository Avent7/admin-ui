{{-- Seletor de idioma. Config: admin-ui.languages + admin-ui.routes.lang_switch (rota com 1 parâmetro {locale}). Sem rota, não renderiza. --}}
@php
    $uiManager = app('admin-ui');
    $uiLanguages = $uiManager->get('languages', []);
    $uiLocale = app()->getLocale();
@endphp
@if($uiManager->get('routes.lang_switch') && count($uiLanguages))
    <div {{ $attributes->merge(['class' => 'flex h-9 flex-shrink-0 items-center overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700']) }} role="group" aria-label="Idioma / Language">
        @foreach($uiLanguages as $code => $language)
            <a href="{{ $uiManager->route('lang_switch', [$code]) }}"
               title="{{ $language['title'] ?? $code }}"
               @if($uiLocale === $code) aria-current="true" @endif
               class="inline-flex h-full items-center gap-1.5 px-2.5 text-[11px] font-semibold uppercase tracking-wider transition-colors {{ !$loop->first ? 'border-l border-slate-200 dark:border-slate-700' : '' }} {{ $uiLocale === $code ? 'bg-brand/10 text-brand' : 'text-slate-500 hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800' }}">
                @if(!empty($language['flag']))
                    <img src="{{ $uiManager->assetUrl($language['flag']) }}" alt="" class="h-3 w-4 rounded-[2px] object-cover">
                @endif
                <span>{{ $language['label'] ?? strtoupper($code) }}</span>
            </a>
        @endforeach
    </div>
@endif
