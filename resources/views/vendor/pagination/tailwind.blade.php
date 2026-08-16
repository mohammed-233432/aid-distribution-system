@if ($paginator->hasPages())
    <nav class="aid-pagination" role="navigation" aria-label="التنقل بين الصفحات">
        <p class="aid-pagination__summary">
            عرض <strong>{{ $paginator->firstItem() }}</strong>–<strong>{{ $paginator->lastItem() }}</strong>
            من أصل <strong>{{ $paginator->total() }}</strong> نتيجة
        </p>

        <div class="aid-pagination__mobile">
            @if ($paginator->onFirstPage())
                <span class="aid-pagination__button is-disabled">السابق</span>
            @else
                <a class="aid-pagination__button" href="{{ $paginator->previousPageUrl() }}" rel="prev">السابق</a>
            @endif
            <span class="aid-pagination__current">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
            @if ($paginator->hasMorePages())
                <a class="aid-pagination__button" href="{{ $paginator->nextPageUrl() }}" rel="next">التالي</a>
            @else
                <span class="aid-pagination__button is-disabled">التالي</span>
            @endif
        </div>

        <div class="aid-pagination__pages">
            @if ($paginator->onFirstPage())
                <span class="aid-pagination__arrow is-disabled" aria-disabled="true">السابق</span>
            @else
                <a class="aid-pagination__arrow" href="{{ $paginator->previousPageUrl() }}" rel="prev">السابق</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="aid-pagination__ellipsis">…</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="aid-pagination__page is-active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="aid-pagination__page" href="{{ $url }}" aria-label="الانتقال إلى الصفحة {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="aid-pagination__arrow" href="{{ $paginator->nextPageUrl() }}" rel="next">التالي</a>
            @else
                <span class="aid-pagination__arrow is-disabled" aria-disabled="true">التالي</span>
            @endif
        </div>
    </nav>
@endif
