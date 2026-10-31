{{-- Botão remover da linha (DELETE). Exige um <x-ui.modal-confirm /> na página. <x-ui.row-remove route="users.destroy" :id="$user->id" /> --}}
@props(['route', 'id'])

<button type="button" title="{{ __('Remover') }}" @click="$dispatch('confirm-remove', { form: 'remove{{ $id }}' })"
        class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-sm text-red-500 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-500/10">
    <i class="fa-solid fa-trash"></i>
</button>
<form action="{{ route($route, $id) }}" method="POST" id="remove{{ $id }}" class="hidden">
    @csrf
    @method('DELETE')
</form>
