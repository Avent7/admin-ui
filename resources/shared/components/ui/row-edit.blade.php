{{-- Botão editar da linha. <x-ui.row-edit route="users.edit" :id="$user->id" /> --}}
@props(['route', 'id'])

<x-ui.btn-icon :href="route($route, $id)" icon="fa-pen" tone="info" title="Editar" />
