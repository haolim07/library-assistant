
@if ($paginator->hasPages())

    <nav class="doc-pagination" aria-label="Pagination">

        {{-- Previous Page --}}
        @if ($paginator->onFirstPage())

            <span class="doc-page-btn disabled"
                  aria-disabled="true">

                &lsaquo;

            </span>

        @else

            <a href="{{ $paginator->previousPageUrl() }}"
               class="doc-page-btn"
               aria-label="Previous page">

                &lsaquo;

            </a>

        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)

            {{-- Three Dots --}}
            @if (is_string($element))

                <span class="doc-page-btn disabled">

                    {{ $element }}

                </span>

            @endif

            {{-- Page Numbers --}}
            @if (is_array($element))

                @foreach ($element as $page => $url)

                    @if ($page == $paginator->currentPage())

                        <span class="doc-page-btn active"
                              aria-current="page">

                            {{ $page }}

                        </span>

                    @else

                        <a href="{{ $url }}"
                           class="doc-page-btn">

                            {{ $page }}

                        </a>

                    @endif

                @endforeach

            @endif

        @endforeach

        {{-- Next Page --}}
        @if ($paginator->hasMorePages())

            <a href="{{ $paginator->nextPageUrl() }}"
               class="doc-page-btn"
               aria-label="Next page">

                &rsaquo;

            </a>

        @else

            <span class="doc-page-btn disabled"
                  aria-disabled="true">

                &rsaquo;

            </span>

        @endif

    </nav>

@endif

