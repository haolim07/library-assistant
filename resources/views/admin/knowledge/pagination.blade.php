@if ($paginator->hasPages())

    <nav class="kb-pagination" aria-label="Pagination">

        {{-- Previous Page --}}
        @if ($paginator->onFirstPage())

            <span class="kb-page-btn disabled"
                  aria-disabled="true">
                &lsaquo;
            </span>

        @else

            <a href="{{ $paginator->previousPageUrl() }}"
               class="kb-page-btn"
               aria-label="Previous page">
                &lsaquo;
            </a>

        @endif


        {{-- Page Numbers --}}
        @foreach ($elements as $element)

            @if (is_string($element))

                <span class="kb-page-btn disabled">
                    {{ $element }}
                </span>

            @endif

            @if (is_array($element))

                @foreach ($element as $page => $url)

                    @if ($page == $paginator->currentPage())

                        <span class="kb-page-btn active"
                              aria-current="page">
                            {{ $page }}
                        </span>

                    @else

                        <a href="{{ $url }}"
                           class="kb-page-btn">
                            {{ $page }}
                        </a>

                    @endif

                @endforeach

            @endif

        @endforeach


        {{-- Next Page --}}
        @if ($paginator->hasMorePages())

            <a href="{{ $paginator->nextPageUrl() }}"
               class="kb-page-btn"
               aria-label="Next page">
                &rsaquo;
            </a>

        @else

            <span class="kb-page-btn disabled"
                  aria-disabled="true">
                &rsaquo;
            </span>

        @endif

    </nav>

@endif