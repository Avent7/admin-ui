{{--
    Modal de confirmação (Alpine). Abre ao receber o evento da window com { form: 'id-do-form' } e, ao confirmar, faz submit desse form.
    Disparo: @click="$dispatch('confirm-remove', { form: 'remove12', message: 'texto opcional' })"
    Props (title, message, confirm, cancel) são traduzidas aqui dentro; a `message` do $dispatch deve chegar já traduzida.
--}}
@props([
    'event'   => 'confirm-remove',
    'title'   => 'Remover',
    'message' => 'Tem certeza que deseja remover?',
    'confirm' => 'Sim, remover',
    'cancel'  => 'Cancelar',
])

<div x-data="{ open: false, formId: null, loading: false, msg: null }"
     x-on:{{ $event }}.window="formId = $event.detail.form; msg = $event.detail.message || null; loading = false; open = true"
     @keydown.escape.window="if (!loading) open = false">
    <div x-show="open" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div x-show="open" x-transition.opacity class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="if (!loading) open = false"></div>

        <div x-show="open" x-transition class="relative w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-start gap-4">
                <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-500/15 dark:text-red-300">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </span>
                <div class="min-w-0">
                    <h3 class="text-base font-semibold text-slate-900 dark:text-slate-100">{{ __($title) }}</h3>
                    <p x-show="!loading" x-text="msg || {{ json_encode(__($message)) }}" class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __($message) }}</p>
                    <p x-show="loading" x-cloak class="mt-1 text-sm text-slate-600 dark:text-slate-400"><i class="fa-solid fa-spinner fa-spin mr-1"></i> {{ __('Enviando, aguarde...') }}</p>
                </div>
            </div>

            <div class="mt-6 flex justify-end gap-2">
                <button type="button" :disabled="loading" @click="open = false" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __($cancel) }}</button>
                <button type="button" :disabled="loading" @click="loading = true; document.getElementById(formId).submit()" class="inline-flex items-center justify-center rounded-xl bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">{{ __($confirm) }}</button>
            </div>
        </div>
    </div>
</div>
