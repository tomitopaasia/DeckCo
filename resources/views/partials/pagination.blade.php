@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Lehed">
        @if (! $paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Eelmine</a>
        @endif
        <span>Leht {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">Järgmine</a>
        @endif
    </nav>
@endif
