@if ($paginator->hasPages())
    <nav>
        <ul class="pagination">
            {{-- Fist Page Link --}}
                @if (!$paginator->onFirstPage())

                    <li class="page-item">
                        <a class="page-link" href="{{ $elements[0][1] }}">&lsaquo;&lsaquo;</a>
                    </li>
                @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                        @elseif( $page == $paginator->currentPage()+1)
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @elseif( $page == $paginator->currentPage()-1)
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach


            {{-- Last Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="@php if(count($elements) === 1){echo end($elements[0]);}else{echo end($elements[4]);} @endphp">&rsaquo;&rsaquo;</a>
                </li>
            @endif

        </ul>
    </nav>
@endif
