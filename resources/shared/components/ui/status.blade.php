{{-- <x-ui.status :active="(bool) $model->status" on="Ativo" off="Inativo" /> (verde / vermelho, com ponto + texto) --}}
@props(['active' => false, 'on' => 'Ativo', 'off' => 'Inativo'])

<x-ui.badge :variant="$active ? 'success' : 'danger'"><span class="h-1.5 w-1.5 rounded-full bg-current"></span>{{ __($active ? $on : $off) }}</x-ui.badge>
