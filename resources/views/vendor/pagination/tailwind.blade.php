@if ($paginator->hasPages())
<style>
.pg{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;padding:14px 4px;font-size:13px;color:#7c8aa0}
.pg-l{display:flex;gap:6px;flex-wrap:wrap}
.pg-l a,.pg-l span{min-width:36px;padding:8px 12px;border:1px solid #dbe3ee;border-radius:9px;background:#fff;color:#16294f;text-align:center;text-decoration:none;font-weight:700}
.pg-l a:hover{background:#fbf3de;border-color:#e0a919}
.pg-l .on{background:#16294f;border-color:#16294f;color:#fff}
.pg-l .off{opacity:.4}
</style>
<nav class="pg">
    <div>Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results</div>
    <div class="pg-l">
        @if ($paginator->onFirstPage()) <span class="off">&lsaquo; Prev</span>
        @else <a href="{{ $paginator->previousPageUrl() }}">&lsaquo; Prev</a> @endif

        @foreach ($elements as $element)
            @if (is_string($element)) <span class="off">{{ $element }}</span> @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage()) <span class="on">{{ $page }}</span>
                    @else <a href="{{ $url }}">{{ $page }}</a> @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages()) <a href="{{ $paginator->nextPageUrl() }}">Next &rsaquo;</a>
        @else <span class="off">Next &rsaquo;</span> @endif
    </div>
</nav>
@endif
