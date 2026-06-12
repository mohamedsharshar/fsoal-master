@if ($paginator->hasPages())
    <div class="row mt--30">
        <div class="col-lg-12">
            <div class="rts-pagination-area-2">
                <ul>
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="disabled"><i class="fa-solid fa-chevron-right"></i></li>
                    @else
                        <li>
                            <button
                                dusk="previousPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                                class="page-link" wire:click="previousPage('{{ $paginator->getPageName() }}')"
                                wire:loading.attr="disabled" type="button" rel="prev"><i
                                    class="fa-solid fa-chevron-right"></i>
                            </button>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="disabled">{{ $element }}</li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="active">{{ $page }}</li>
                                @else
                                    <li>
                                        <button type="button" class="page-link"
                                            wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')">
                                            {{ $page }}
                                        </button>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li>
                            <button type="button"
                                dusk="nextPage{{ $paginator->getPageName() == 'page' ? '' : '.' . $paginator->getPageName() }}"
                                class="page-link" wire:click="nextPage('{{ $paginator->getPageName() }}')"
                                wire:loading.attr="disabled" rel="next"><i class="fa-solid fa-chevron-left"></i>
                            </button>
                        </li>
                    @else
                        <li class="disabled"><i class="fa-solid fa-chevron-left"></i></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
@endif
@push('styles')
    <style>
        .rts-pagination-area-2 ul li .page-link {
            background: none;
            border: none;
            color: black;
            height: 40px;
            width: 40px;
            border-radius: 50%;
        }

        .rts-pagination-area-2 ul li .page-link:hover {
            z-index: 2;
            color: white;
            background-color: transparent;
            border-color: transparent;
        }

        .rts-pagination-area-2 ul li .page-link:focus {
            z-index: 3;
            background-color: transparent;
            outline: 0;
            -webkit-box-shadow: none;
            box-shadow: none;
        }
    </style>
@endpush
