@if ($paginator->hasPages())
    <nav class="page-section">
        <ul class="pagination">
            @if ($paginator->onFirstPage())
                <li class="page-item disabled">
                    <a class="page-link" href="javascript:void(0)" aria-label="Previous" style="color:#6c757d;">
                        <span aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 320 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                            </svg>
                        </span>
                    </a>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" aria-label="Previous">
                        <span aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 320 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l192 192c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256 246.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-192 192z" />
                            </svg>
                        </span>
                    </a>
                </li>
            @endif


            @foreach ($elements as $element)
                {{-- ... --}}
                @if (is_string($element))
                    <li class="page-item disabled">
                        <a class="page-link" href="javascript:void(0)">{{ $element }}</a>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == 1 && $page != $paginator->currentPage())
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @elseif($page != $paginator->currentPage() && $page - $paginator->currentPage() == 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @elseif ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <a class="page-link" href="javascript:void(0)">{{ $page }}</a>
                            </li>
                        @elseif($page != $paginator->currentPage() && $page - $paginator->currentPage() == -1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @elseif($page == $paginator->lastPage() && $page != $paginator->currentPage())
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach



            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a href="{{ $paginator->nextPageUrl() }}" class="page-link" aria-label="Next">
                        <span aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 320 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z" />
                            </svg>
                        </span>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <a href="javascript:void(0)" class="page-link" aria-label="Next" style="color:#6c757d;">
                        <span aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 320 512"><!--!Font Awesome Free 6.7.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                <path
                                    d="M310.6 233.4c12.5 12.5 12.5 32.8 0 45.3l-192 192c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L242.7 256 73.4 86.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l192 192z" />
                            </svg>
                        </span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
@endif

<style>
    @media (max-width: 768px) {

        /* Hide the "Previous" and "Next" arrows on mobile */
        /* .page-item:not(.active):not(.disabled) {
            display: none;
        } */

        /* .page-item:nth-child(1) {
            display: none;
        } */

        /* .page-item:nth-child(2) {
            display: none;
        }

        .page-item:nth-child(3) {
            display: none;
        }

        .page-item:nth-child(n-2) {
            display: none;
        } */

        /* Show only 3 pagination buttons
        .pagination li:nth-child(n+4) {
            display: none;
        } */
    }
</style>
{{-- <script>
    $(document).ready(function() {
        function adjustPagination() {
            // Check if the screen width is less than 768px
            if ($(window).width() < 768) {
                // Get the total number of page items
                var totalPages = $('.pagination .page-item').length;

                // Hide all pagination items by default
                $('#pagination .page-item').hide();

                // Get the current page
                var currentPage = $('#pagination .page-item.active a').text();
                currentPage = parseInt(currentPage);

                // Show the current, previous, and next page items
                $('#pagination .page-item').each(function(index) {
                    // Show the previous page
                    if (currentPage - 1 === index || currentPage === index || currentPage + 1 ===
                        index) {
                        $(this).show();
                    }
                });

                // Make sure we have a total of 3 buttons centered
                if (currentPage > 1) {
                    $('#pagination .page-item.active').prev().show();
                }
                if (currentPage < totalPages) {
                    $('#pagination .page-item.active').next().show();
                }
            } else {
                // If screen is wider than 768px, show all pagination items
                $('#pagination .page-item').show();
            }
        }

        // Call the function on page load
        adjustPagination();

        // Re-run the function on window resize
        $(window).resize(function() {
            adjustPagination();
        });
    });
</script> --}}
