{{-- Comportamento do <x-ui.select>. Incluir no layout ANTES do Alpine: @include('admin-ui::partials.ui-scripts') --}}
<script>
    window.uiSelect = window.uiSelect || function () {
        return {
            open: false,
            query: '',
            active: 0,
            items: [],
            label: '',
            placeholder: '',
            disabled: false,
            value: '',

            init() {
                var self = this;
                var sel = this.$refs.native;
                this.read();
                sel.addEventListener('change', function () { self.sync(); });
                // Opções/disabled podem mudar depois (x-for, x-bind:disabled).
                new MutationObserver(function () { self.read(); }).observe(sel, { childList: true, subtree: true, attributes: true, characterData: true });
                // x-model muda o value sem disparar evento: confere de tempos em tempos.
                setInterval(function () { if (sel.value !== self.value) { self.sync(); } }, 250);
            },

            read() {
                var sel = this.$refs.native;
                var items = [];
                Array.prototype.forEach.call(sel.options, function (opt) {
                    var group = opt.parentNode && opt.parentNode.tagName === 'OPTGROUP' ? opt.parentNode.label : '';
                    items.push({ value: opt.value, label: opt.text.trim(), disabled: opt.disabled, group: group });
                });
                this.items = items;
                this.disabled = sel.disabled;
                var empty = items.find(function (i) { return i.value === ''; });
                this.placeholder = empty ? empty.label : '';
                this.sync();
            },

            sync() {
                var sel = this.$refs.native;
                this.value = sel.value;
                var opt = sel.options[sel.selectedIndex];
                this.label = opt && opt.value !== '' ? opt.text.trim() : '';
            },

            get searchable() { return this.items.length > 8; },

            get filtered() {
                var q = this.query.trim().toLowerCase();
                if (!q) { return this.items; }
                return this.items.filter(function (i) { return i.label.toLowerCase().indexOf(q) !== -1; });
            },

            toggle() { if (this.open) { this.close(); } else { this.show(); } },

            show() {
                if (this.disabled) { return; }
                var current = this.value;
                this.query = '';
                this.open = true;
                this.active = Math.max(0, this.filtered.findIndex(function (i) { return i.value === current; }));
                var self = this;
                this.$nextTick(function () {
                    if (self.$refs.search) { self.$refs.search.focus(); }
                    self.scrollToActive();
                });
            },

            close(refocus) {
                this.open = false;
                this.query = '';
                if (refocus) { this.$refs.trigger.focus(); }
            },

            pick(item) {
                if (!item || item.disabled) { return; }
                var sel = this.$refs.native;
                if (sel.value !== item.value) {
                    sel.value = item.value;
                    sel.dispatchEvent(new Event('input', { bubbles: true }));
                    sel.dispatchEvent(new Event('change', { bubbles: true }));
                }
                this.sync();
                this.close(true);
            },

            move(step) {
                if (!this.open) { this.show(); return; }
                var list = this.filtered;
                var n = list.length;
                if (!n) { return; }
                var i = this.active;
                for (var tries = 0; tries < n; tries++) {
                    i = (i + step + n) % n;
                    if (!list[i].disabled) { break; }
                }
                this.active = i;
                this.scrollToActive();
            },

            scrollToActive() {
                var self = this;
                this.$nextTick(function () {
                    var el = self.$refs.list && self.$refs.list.querySelector('[data-active="true"]');
                    if (el) { el.scrollIntoView({ block: 'nearest' }); }
                });
            },
        };
    };
</script>
