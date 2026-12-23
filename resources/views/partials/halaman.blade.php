<div class="halaman">
    <span>{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }}</span>
    <div>
        @if ($paginator->previousPageUrl())<a class="btn" href="{{ $paginator->previousPageUrl() }}">‹</a>@endif
        <span class="btn aktif">{{ $paginator->currentPage() }}</span>
        @if ($paginator->nextPageUrl())<a class="btn" href="{{ $paginator->nextPageUrl() }}">›</a>@endif
    </div>
</div>
