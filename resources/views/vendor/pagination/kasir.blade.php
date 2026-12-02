@if ($paginator->hasPages())
    <nav class="kasir-pagination" role="navigation" aria-label="Navigasi halaman">
        <p class="kasir-pagination-info">
            Menampilkan
            <strong>{{ $paginator->firstItem() }}</strong>
            sampai
            <strong>{{ $paginator->lastItem() }}</strong>
            dari
            <strong>{{ $paginator->total() }}</strong>
            data
        </p>

        <div class="kasir-pagination-actions">
            @if ($paginator->onFirstPage())
                <span class="kasir-pagination-disabled" aria-disabled="true">Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="kasir-pagination-dots">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="kasir-pagination-current" aria-current="page">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
            @else
                <span class="kasir-pagination-disabled" aria-disabled="true">Berikutnya</span>
            @endif
        </div>
    </nav>

    <style>
        .kasir-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .kasir-pagination-info {
            margin: 0;
            color: #676174;
            font-size: 12px;
        }

        .kasir-pagination-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .kasir-pagination-actions a,
        .kasir-pagination-actions span {
            min-width: 34px;
            min-height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 7px 10px;
            border: 1px solid #dbeafe;
            border-radius: 7px;
            background: #fff;
            color: #0369a1;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .kasir-pagination-actions a:hover {
            background: #edf5ff;
        }

        .kasir-pagination-actions .kasir-pagination-current {
            border-color: #0369a1;
            background: #0369a1;
            color: #fff;
        }

        .kasir-pagination-actions .kasir-pagination-disabled {
            background: #f3f4f6;
            color: #9ca3af;
            cursor: not-allowed;
        }

        .kasir-pagination-actions .kasir-pagination-dots {
            border: 0;
            background: transparent;
        }

        @media (max-width: 640px) {
            .kasir-pagination {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
@endif
