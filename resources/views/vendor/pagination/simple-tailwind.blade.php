@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
        @if ($paginator->onFirstPage())
            <span class="relative inline-flex cursor-not-allowed items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-400">Zurück</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="relative inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Zurück</a>
        @endif

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="relative inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Weiter</a>
        @else
            <span class="relative inline-flex cursor-not-allowed items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-400">Weiter</span>
        @endif
    </nav>
@endif
