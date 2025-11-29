{{--
    مكوّن الترقيم (pagination)
    متوقع تمرير `$paginator` كـ Paginator أو LengthAwarePaginator.
    ملاحظة: تم إحاطة استدعاءات `elements()` بـ try/catch لأن بعض
    الاختبارات قد تمرر مجموعات (Collection) أو كائنات لا تدعم العناصر.
--}}
@php
    use Illuminate\Contracts\Pagination\Paginator as PaginatorContract;

    $elements = [];

    // Ensure $paginator is a real paginator instance before calling pagination methods.
    if (isset($paginator) && $paginator instanceof PaginatorContract) {
        // LengthAwarePaginator and Paginator typically provide elements().
        // Wrap in try/catch to avoid failing when a custom paginator/collection
        // doesn't implement the method as expected during tests.
    try {
        if (method_exists($paginator, 'elements')) {
                $elements = $paginator->elements();
            }
        } catch (\Throwable $e) {
            $elements = [];
        }
    }
@endphp

@if (isset($paginator) && method_exists($paginator, 'hasPages') && $paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-center">
        <ul class="inline-flex items-center space-x-1 text-sm font-medium text-gray-700 dark:text-gray-300">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li aria-disabled="true" aria-label="Previous">
                    <span class="inline-flex items-center px-3 py-1 rounded bg-gray-100 text-gray-400 cursor-default"
                        aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        class="inline-flex items-center px-3 py-1 rounded bg-white border hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        aria-label="Previous">&lsaquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li aria-disabled="true"><span class="px-3 py-1">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li aria-current="page"><span
                                    class="inline-flex items-center px-3 py-1 rounded bg-indigo-600 text-white">{{ $page }}</span>
                            </li>
                        @else
                            <li><a href="{{ $url }}"
                                    class="inline-flex items-center px-3 py-1 rounded bg-white border hover:bg-gray-50">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                        class="inline-flex items-center px-3 py-1 rounded bg-white border hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        aria-label="Next">&rsaquo;</a>
                </li>
            @else
                <li aria-disabled="true" aria-label="Next">
                    <span class="inline-flex items-center px-3 py-1 rounded bg-gray-100 text-gray-400 cursor-default"
                        aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
