{{-- <th> ordenável. <x-ui.list-th id="name" :url="route('x.index')">Nome</x-ui.list-th> (usa ?field=&sort=&search=) --}}
@props(['id', 'url', 'default' => 'name'])

@php
    $thIsCurrent = request('field', $default) == $id;
    $thNextSort  = request('field') == $id ? (request('sort', 'asc') == 'asc' ? 'desc' : 'asc') : 'asc';
@endphp
<th>
    <a href="{{ $url }}?search={{ urlencode((string) request('search')) }}&field={{ $id }}&sort={{ $thNextSort }}"
       class="inline-flex items-center gap-1 transition-colors hover:text-slate-900 dark:hover:text-slate-100 {{ $thIsCurrent ? 'text-slate-900 dark:text-slate-100' : '' }}">
        {{ __(trim((string) $slot)) }}
        @if($thIsCurrent)
            <i class="fa-solid fa-caret-{{ request('sort', 'asc') == 'asc' ? 'up' : 'down' }}"></i>
        @endif
    </a>
</th>
