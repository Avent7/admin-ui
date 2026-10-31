{{-- Toast de sucesso: Session::flash('toast-success', 'texto') --}}
@if(session('toast-success'))
<style>
.mf-toast{position:fixed;top:1rem;right:1rem;z-index:99999;max-width:22rem;display:flex;align-items:flex-start;gap:.75rem;padding:.875rem 1rem;border-radius:.75rem;border:1px solid #a7f3d0;background:#ecfdf5;color:#065f46;box-shadow:0 10px 25px rgba(0,0,0,.15);font-size:.875rem;line-height:1.25rem;opacity:0;transform:translateY(-.5rem);transition:opacity .3s,transform .3s}
.mf-toast.show{opacity:1;transform:translateY(0)}
html.dark .mf-toast{border-color:#064e3b;background:#022c22;color:#a7f3d0}
.mf-toast button{background:none;border:0;color:inherit;cursor:pointer;font-size:1.125rem;line-height:1;opacity:.6;padding:0}
.mf-toast button:hover{opacity:1}
</style>
<div id="mf-toast" class="mf-toast" role="status" aria-live="polite">
    <span style="font-weight:700">&#10003;</span>
    <span>{{ __(session('toast-success')) }}</span>
    <button type="button" aria-label="{{ __('Fechar') }}" onclick="mfToastClose()">&times;</button>
</div>
<script>
    function mfToastClose() {
        var t = document.getElementById('mf-toast');
        if (!t) { return; }
        t.classList.remove('show');
        setTimeout(function () { if (t.parentNode) { t.parentNode.removeChild(t); } }, 350);
    }
    window.addEventListener('load', function () {
        var t = document.getElementById('mf-toast');
        if (!t) { return; }
        setTimeout(function () { t.classList.add('show'); }, 50);
        setTimeout(mfToastClose, 6000);
    });
</script>
@endif
