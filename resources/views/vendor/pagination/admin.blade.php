@if ($paginator->hasPages())
<nav class="mt-5 flex items-center justify-between gap-3" aria-label="Pagination">
    @if ($paginator->onFirstPage())
    <span class="rounded-lg border border-sand-dark bg-white px-4 py-2 text-sm font-semibold text-ink-soft/50">← Previous</span>
    @else
    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
        class="rounded-lg border border-sand-dark bg-white px-4 py-2 text-sm font-semibold transition hover:bg-sand-dark">← Previous</a>
    @endif

    <p class="text-sm text-ink-soft">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</p>

    @if ($paginator->hasMorePages())
    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
        class="rounded-lg border border-sand-dark bg-white px-4 py-2 text-sm font-semibold transition hover:bg-sand-dark">Next →</a>
    @else
    <span class="rounded-lg border border-sand-dark bg-white px-4 py-2 text-sm font-semibold text-ink-soft/50">Next →</span>
    @endif
</nav>
@endif