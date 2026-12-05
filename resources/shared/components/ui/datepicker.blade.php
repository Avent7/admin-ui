{{--
    Campo de data (e hora) com Air Datepicker, no visual do admin.
    <x-ui.datepicker name="event_start_date" :value="old(...)" />            data e hora (d/m/Y H:i)
    <x-ui.datepicker name="birthday" :time="false" :value="..." />           só data (d/m/Y)
    <x-ui.datepicker name="x" min="now" />                                  não deixa escolher o passado
    <x-ui.datepicker name="x" iso />                                        envia aaaa-mm-dd[Thh:mm] (como o input date/datetime-local)
    Sem iso, o valor enviado é d/m/Y ou d/m/Y H:i. O campo sempre mostra dd/mm/aaaa [hh:mm].
    Precisa de --brand-rgb (o layout do admin-ui já define).
--}}
@props(['name', 'id' => null, 'value' => null, 'time' => true, 'min' => null, 'placeholder' => null, 'iso' => false])
@php
    $id = $id ?: $name;
    $config = [
        'time' => (bool) $time,
        'min' => $min,
        'locale' => app()->getLocale() === 'en' ? 'en' : 'pt',
        'iso' => $iso ? $id . '__iso' : null,
    ];
    $display = $value;
    // iso: o valor vem do backend como aaaa-mm-dd[Thh:mm]; o campo visível mostra dd/mm/aaaa.
    if ($iso && $value && preg_match('/^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2}))?/', (string) $value, $m)) {
        $display = "{$m[3]}/{$m[2]}/{$m[1]}" . ($time && isset($m[4]) ? " {$m[4]}:{$m[5]}" : '');
    }
@endphp
@once
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/air-datepicker@3.6.0/air-datepicker.css">
    <script src="https://cdn.jsdelivr.net/npm/air-datepicker@3.6.0/air-datepicker.js"></script>
    <style>
        .air-datepicker {
            --adp-font-family: inherit;
            --adp-font-size: 14px;
            --adp-width: 268px;
            --adp-padding: 8px;
            --adp-border-radius: 16px;
            --adp-border-color: rgb(226 232 240);
            --adp-border-color-inner: rgb(241 245 249);
            --adp-background-color: #fff;
            --adp-background-color-hover: rgb(var(--brand-rgb) / .08);
            --adp-background-color-active: rgb(var(--brand-rgb) / .14);
            --adp-color: rgb(30 41 59);
            --adp-color-secondary: rgb(100 116 139);
            --adp-color-other-month: rgb(203 213 225);
            --adp-color-disabled: rgb(203 213 225);
            --adp-accent-color: rgb(var(--brand-rgb));
            --adp-color-current-date: rgb(var(--brand-rgb));
            --adp-cell-border-radius: 10px;
            --adp-cell-background-color-hover: rgb(var(--brand-rgb) / .08);
            --adp-cell-background-color-selected: rgb(var(--brand-rgb));
            --adp-cell-background-color-selected-hover: rgb(var(--brand-rgb) / .9);
            --adp-day-name-color: rgb(var(--brand-rgb) / .75);
            --adp-nav-arrow-color: rgb(100 116 139);
            --adp-btn-color: rgb(var(--brand-rgb));
            --adp-btn-color-hover: rgb(var(--brand-rgb));
            --adp-btn-background-color-hover: rgb(var(--brand-rgb) / .08);
            --adp-btn-border-radius: 10px;
            --adp-time-track-color: rgb(var(--brand-rgb) / .2);
            --adp-time-track-color-hover: rgb(var(--brand-rgb) / .35);
            --adp-time-thumb-size: 14px;
            box-shadow: 0 12px 32px -8px rgb(15 23 42 / .18);
        }
        .air-datepicker-cell.-current- { font-weight: 600; }
        .air-datepicker-cell.-selected-, .air-datepicker-cell.-selected-.-current- { color: #fff; font-weight: 600; }
        .air-datepicker-nav--title { font-weight: 600; }
        .air-datepicker-nav--title i { color: rgb(var(--brand-rgb)); }
        .air-datepicker-time--current { font-weight: 600; color: rgb(var(--brand-rgb)); }
        .air-datepicker-time--row input[type=range]::-webkit-slider-thumb { background: rgb(var(--brand-rgb)); border-color: rgb(var(--brand-rgb)); }
        .air-datepicker-time--row input[type=range]::-moz-range-thumb { background: rgb(var(--brand-rgb)); border-color: rgb(var(--brand-rgb)); }
        .dark .air-datepicker {
            --adp-background-color: rgb(15 23 42);
            --adp-border-color: rgb(30 41 59);
            --adp-border-color-inner: rgb(30 41 59);
            --adp-color: rgb(226 232 240);
            --adp-color-secondary: rgb(148 163 184);
            --adp-color-other-month: rgb(71 85 105);
            --adp-color-disabled: rgb(71 85 105);
            --adp-background-color-hover: rgb(var(--brand-rgb) / .18);
            --adp-cell-background-color-hover: rgb(var(--brand-rgb) / .18);
            --adp-btn-background-color-hover: rgb(var(--brand-rgb) / .18);
            --adp-nav-arrow-color: rgb(148 163 184);
            box-shadow: 0 12px 32px -8px rgb(0 0 0 / .6);
        }
    </style>
    <script>
        window.uiDatepicker = window.uiDatepicker || (function () {
            var locales = {
                pt: {
                    days: ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'],
                    daysShort: ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'],
                    daysMin: ['D', 'S', 'T', 'Q', 'Q', 'S', 'S'],
                    months: ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
                    monthsShort: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'],
                    today: 'Hoje', clear: 'Limpar', dateFormat: 'dd/MM/yyyy', timeFormat: 'HH:mm', firstDay: 0
                },
                en: {
                    days: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                    daysShort: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                    daysMin: ['S', 'M', 'T', 'W', 'T', 'F', 'S'],
                    months: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                    monthsShort: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    today: 'Today', clear: 'Clear', dateFormat: 'dd/MM/yyyy', timeFormat: 'HH:mm', firstDay: 0
                }
            };

            function pad(n) { return (n < 10 ? '0' : '') + n; }
            function toIso(d, withTime) {
                if (!d) { return ''; }
                var day = d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
                return withTime ? day + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes()) : day;
            }

            // "dd/mm/aaaa" ou "dd/mm/aaaa hh:mm" -> Date.
            function parse(text) {
                var m = /^(\d{2})\/(\d{2})\/(\d{4})(?:\s+(\d{2}):(\d{2}))?$/.exec((text || '').trim());
                return m ? new Date(+m[3], +m[2] - 1, +m[1], +(m[4] || 0), +(m[5] || 0)) : null;
            }

            return function (el, cfg) {
                var initial = parse(el.value);
                var hidden = cfg.iso ? document.getElementById(cfg.iso) : null;
                function syncHidden(date) { if (hidden) { hidden.value = toIso(date, cfg.time); } }
                var picker = new AirDatepicker(el, {
                    locale: locales[cfg.locale] || locales.pt,
                    timepicker: !!cfg.time,
                    dateFormat: 'dd/MM/yyyy',
                    timeFormat: 'HH:mm',
                    minutesStep: 5,
                    minDate: cfg.min === 'now' ? new Date() : (parse(cfg.min) || ''),
                    selectedDates: initial ? [initial] : [],
                    buttons: ['today', 'clear'],
                    autoClose: !cfg.time,
                    position: 'bottom left',
                    onSelect: function (info) { syncHidden(info.date || null); el.dispatchEvent(new Event('input', { bubbles: true })); el.dispatchEvent(new Event('change', { bubbles: true })); }
                });
                // Digitado na mão: aplica quando sair do campo.
                el.addEventListener('blur', function () {
                    var typed = parse(el.value);
                    if (typed) { picker.selectDate(typed, { silent: true }); picker.setViewDate(typed); }
                    if (!el.value.trim()) { picker.clear({ silent: true }); }
                    syncHidden(typed);
                });
                return picker;
            };
        })();
    </script>
@endonce
<div {{ $attributes->only('class')->merge(['class' => 'relative']) }}>
    @if($iso)
        <input type="hidden" name="{{ $name }}" id="{{ $id }}__iso" value="{{ $value }}">
    @endif
    <x-ui.input :name="$iso ? null : $name" :id="$id" :value="$display" autocomplete="off" inputmode="numeric"
                placeholder="{{ $placeholder ?? ($time ? __('dd/mm/aaaa hh:mm') : __('dd/mm/aaaa')) }}"
                {{ $attributes->except('class')->merge(['class' => 'pr-9']) }} />
    <i class="fa-regular fa-calendar pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-sm text-slate-400"></i>
    <script>uiDatepicker(document.getElementById(@js($id)), @js($config));</script>
</div>
