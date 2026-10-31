{{-- Uso: {{ $paginator->links('admin-ui::pagination') }} --}}
@if ($paginator->hasPages())
    @php
        $pgBase = 'inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg px-2 text-sm transition-colors';
        $pgLink = 'text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800';
        $pgOff  = 'cursor-default text-slate-300 dark:text-slate-600';
    @endphp
    <nav class="flex items-center justify-between gap-3 border-t border-slate-100 px-5 py-3 dark:border-slate-800" aria-label="{{ __('Paginação') }}">
        @if(method_exists($paginator, 'total'))
            <p class="hidden text-xs text-slate-500 dark:text-slate-400 sm:block">
                {{ __('Mostrando :first a :last de :total', ['first' => $paginator->firstItem(), 'last' => $paginator->lastItem(), 'total' => $paginator->total()]) }}
            </p>
        @endif

        <ul class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <li><span class="{{ $pgBase }} {{ $pgOff }}"><i class="fa-solid fa-chevron-left text-xs"></i></span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $pgBase }} {{ $pgLink }}"><i class="fa-solid fa-chevron-left text-xs"></i></a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="{{ $pgBase }} {{ $pgOff }}">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="{{ $pgBase }} bg-brand font-semibold text-white">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="{{ $pgBase }} {{ $pgLink }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $pgBase }} {{ $pgLink }}"><i class="fa-solid fa-chevron-right text-xs"></i></a></li>
            @else
                <li><span class="{{ $pgBase }} {{ $pgOff }}"><i class="fa-solid fa-chevron-right text-xs"></i></span></li>
            @endif
        </ul>
    </nav>
@endif
