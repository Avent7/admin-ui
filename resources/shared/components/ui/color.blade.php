{{--
    Cor com opacidade (substitui o minicolors). Grava no campo hidden `name` no formato "rgba(r, g, b, a)".
    Uso: <x-ui.color name="title_color" label="Título" :value="$valor" x-show="isClassic" />
    Enquanto o usuário não mexe, o valor original salvo é reenviado intacto.
--}}
@props(['name', 'label', 'value' => 'rgba(255, 255, 255, 1)'])

@once
    <script>
        function colorField(initial) {
            return {
                hex: '#000000',
                alpha: 100,
                touched: false,
                initial: initial,
                init: function () { this.parse(initial); },
                parse: function (v) {
                    v = String(v || '').trim();
                    var m = v.match(/^rgba?\(\s*(\d+)\s*,\s*(\d+)\s*,\s*(\d+)\s*(?:,\s*([\d.]+)\s*)?\)$/i);
                    if (m) {
                        this.hex = '#' + [m[1], m[2], m[3]].map(function (n) {
                            return ('0' + Math.min(255, parseInt(n, 10)).toString(16)).slice(-2);
                        }).join('');
                        this.alpha = m[4] === undefined ? 100 : Math.round(parseFloat(m[4]) * 100);
                        return;
                    }
                    m = v.match(/^#([0-9a-f]{6})$/i);
                    if (m) { this.hex = '#' + m[1].toLowerCase(); this.alpha = 100; return; }
                    m = v.match(/^#([0-9a-f])([0-9a-f])([0-9a-f])$/i);
                    if (m) { this.hex = ('#' + m[1] + m[1] + m[2] + m[2] + m[3] + m[3]).toLowerCase(); this.alpha = 100; }
                },
                get value() {
                    if (!this.touched && this.initial) { return this.initial; }
                    var h = this.hex;
                    return 'rgba(' + parseInt(h.substr(1, 2), 16) + ', ' + parseInt(h.substr(3, 2), 16) + ', ' + parseInt(h.substr(5, 2), 16) + ', ' + (this.alpha / 100) + ')';
                }
            };
        }
    </script>
@endonce

<div x-data="colorField({{ json_encode($value) }})" {{ $attributes->merge(['class' => 'space-y-1']) }}>
    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __($label) }}</label>

    <div class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white p-2 dark:border-slate-700 dark:bg-slate-800">
        <div class="relative h-10 w-12 flex-shrink-0 overflow-hidden rounded-lg border border-slate-200 dark:border-slate-600"
             style="background-image: conic-gradient(#cbd5e1 25%, #fff 0 50%, #cbd5e1 0 75%, #fff 0); background-size: 12px 12px;">
            <div class="absolute inset-0" :style="{ backgroundColor: value }"></div>
            <input type="color" x-model="hex" @input="touched = true" class="absolute inset-0 h-full w-full cursor-pointer opacity-0" aria-label="{{ __('Escolher cor') }}" />
        </div>

        <div class="min-w-0 flex-1">
            <input type="range" min="0" max="100" step="1" x-model.number="alpha" @input="touched = true" class="w-full accent-brand" aria-label="{{ __('Opacidade') }}" />
            <p class="mt-0.5 flex items-center justify-between text-[11px] text-slate-500 dark:text-slate-400">
                <span x-text="hex.toUpperCase()"></span>
                <span><span x-text="alpha"></span>% {{ __('opacidade') }}</span>
            </p>
        </div>
    </div>

    <input type="hidden" name="{{ $name }}" id="{{ $name }}" value="{{ $value }}" :value="value" />
</div>
