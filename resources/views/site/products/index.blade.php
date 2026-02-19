@extends('site.core.layout')

@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/css/products.css') }}" />
@endpush

@section('content')
    {{-- @if (session('success'))
        <script>
            Toastify({
                text: "{{ session('success') }}",
                duration: 2000,

            }).showToast()
        </script>
    @endif

    @if (count($errors) > 0)
        @foreach ($errors->all() as $error)
            <script>
                Toastify({
                    text: "{{ $error }}",
                    duration: 2000,
                    style: {
                        background: "linear-gradient(90deg, rgba(131,58,180,1) 0%, rgba(253,29,29,1) 50%, rgba(252,176,69,1) 100%)",
                    },
                }).showToast()
            </script>
        @endforeach
    @endif --}}

    <!--begin::Main-->

    <section id="products">
        <div class="products">
            <div class="n-container">
                <div class="products-mobile-head">
                    <button type="button" id="mobile-filter-button" class="mobile-filter-button">
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <g clip-path="url(#clip0_301_12163)">
                                <path
                                    d="M8.405 -2.94996e-06H3.26167C2.3825 -2.94996e-06 1.66667 0.715414 1.66667 1.59541C1.66667 2.02125 1.8325 2.42166 2.13375 2.72333L4.58333 5.1725V6.66666C4.58333 6.79791 4.645 6.92125 4.75 7L6.41667 8.25C6.49 8.305 6.57833 8.33333 6.66667 8.33333C6.73 8.33333 6.79417 8.31875 6.85292 8.28958C6.99417 8.21916 7.08333 8.07458 7.08333 7.91666V5.1725L9.53292 2.72291C9.83417 2.42166 10 2.02083 10 1.595C10 0.715414 9.28417 -0.000419617 8.405 -0.000419617V-2.94996e-06ZM8.94375 2.13416L6.37208 4.70541C6.29375 4.78375 6.25 4.88958 6.25 5V7.08333L5.41667 6.45833V5C5.41667 4.88958 5.37292 4.78333 5.29458 4.70541L2.72292 2.13416C2.57917 1.99 2.5 1.79875 2.5 1.59541C2.5 1.17541 2.84167 0.83333 3.26167 0.83333H8.405C8.825 0.83333 9.16667 1.175 9.16667 1.59541C9.16667 1.79875 9.0875 1.99041 8.94375 2.13416ZM5.41667 8.75V9.58333C5.41667 9.74125 5.3275 9.88542 5.18625 9.95625C5.12708 9.98583 5.06333 10 5 10C4.91167 10 4.82333 9.97166 4.75 9.91666L3.08333 8.66666C2.97833 8.58833 2.91667 8.46458 2.91667 8.33333V6.83916L0.467083 4.39C0.165833 4.08833 0 3.68791 0 3.26208C0 2.79291 0.205417 2.34958 0.56375 2.04541C0.74 1.89625 1.0025 1.91791 1.15125 2.09333C1.3 2.26875 1.27875 2.53166 1.10333 2.68083C0.932083 2.82625 0.83375 3.03833 0.83375 3.2625C0.83375 3.46583 0.912917 3.6575 1.05667 3.80125L3.62833 6.3725C3.70667 6.45083 3.75042 6.55666 3.75042 6.66708V8.12541L4.58375 8.75041C4.58375 8.52041 4.77 8.33375 5.00042 8.33375C5.23083 8.33375 5.41708 8.52041 5.41708 8.75041L5.41667 8.75Z"
                                    fill="#4B5563" />
                            </g>
                            <defs>
                                <clipPath id="clip0_301_12163">
                                    <rect width="10" height="10" fill="white" />
                                </clipPath>
                            </defs>
                        </svg>
                        <span class="mobile-filter-button-name">Filters</span>
                    </button>
                </div>
                <div class="n-row">
                    <div class="n-col-3">
                        <form action="{{ route('products', app()->getLocale()) }}" method="get">
                            <div id="products-filter" class="products-left">
                                <div class="products-left-head">
                                    <div class="products-left-head-left">
                                        <button type="button" id="mobile-filter-close-button"
                                            class="mobile-filter-close-button">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                                <path
                                                    d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z" />
                                            </svg>
                                        </button>
                                        <span class="products-left-head-left-name"></span>
                                    </div>
                                </div>
                                <div class="products-filter-body">
                                    <div class="categories-filter">
                                        <div class="categories-filter-name">Categories</div>
                                        <ul class="categories-filter-list">
                                            @foreach ($categories as $category)
                                                <li>
                                                    <label for="checkbox-{{ $category->id }}" class="checkbox">
                                                        <input id="checkbox-{{ $category->id }}" name="categoriesFilter[]"
                                                            {{-- {{ $request->categoriesFilter == $category->id ? checked : '' }} --}} type="checkbox" value={{ $category->id }}
                                                            @if (request()->categoriesFilter && in_array($category->id, request()->categoriesFilter)) checked @endif />
                                                        <span class="checkbox__mark">
                                                            <svg width="25" height="18" viewBox="0 0 25 18"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                                    d="M9.13449 12.7269L22.2809 0L25 2.64085L9.13449 18L0 9.15702L2.71912 6.51624L9.13449 12.7269Z"
                                                                    fill="#000000" />
                                                            </svg>
                                                        </span>
                                                        <span class="checkbox-name">{{ $category->name }}</span>
                                                    </label>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="price-filter">
                                        <div class="price-filter-name">Price range</div>
                                        <div class="price-filter-body">
                                            {{-- <div class="slider">
                                                <div class="progress"></div>
                                            </div>
                                            <div class="range-input">
                                                <input type="range" class="range-min" min="0" max="10000"
                                                    value="0" step="1" />
                                                <input type="range" class="range-max" min="0" max="10000"
                                                    value="10000" step="1" />
                                            </div> --}}
                                            <div class="price-input">
                                                <div class="price-item">
                                                    <div class="price-item-name">Min price</div>
                                                    <div class="field">
                                                        <input type="number" placeholder="Min" class="input-min"
                                                            value="{{ request()->minPrice ? request()->minPrice : 0 }}"
                                                            name="minPrice" />
                                                        <span>₼</span>
                                                    </div>
                                                </div>
                                                <!-- <div class="separator">-</div> -->
                                                <div class="price-item">
                                                    <div class="price-item-name">Max price</div>
                                                    <div class="field">
                                                        <input type="number" placeholder="Max" class="input-max"
                                                            value="{{ request()->maxPrice ? request()->maxPrice : 10000 }}"
                                                            name="maxPrice" />
                                                        <span>₼</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="sort-filter">
                                        <div class="sort-filter-name">Sort order</div>
                                        <ul class="sort-filter-list">
                                            <li>
                                                <label for="most_popular" class="checkbox">
                                                    <input id="most_popular" name="sort_order" type="radio" />
                                                    <span class="checkbox__mark">
                                                        <svg width="25" height="18" viewBox="0 0 25 18"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M9.13449 12.7269L22.2809 0L25 2.64085L9.13449 18L0 9.15702L2.71912 6.51624L9.13449 12.7269Z"
                                                                fill="#000000" />
                                                        </svg>
                                                        <div class="check-inside"></div>
                                                    </span>
                                                    <span class="checkbox-name">Most popular</span>
                                                </label>
                                            </li>

                                            <li>
                                                <label for="best-rating" class="checkbox">
                                                    <input id="best-rating" name="sort_order" type="radio" />
                                                    <span class="checkbox__mark">
                                                        <svg width="25" height="18" viewBox="0 0 25 18"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M9.13449 12.7269L22.2809 0L25 2.64085L9.13449 18L0 9.15702L2.71912 6.51624L9.13449 12.7269Z"
                                                                fill="#000000" />
                                                        </svg>
                                                        <div class="check-inside"></div>
                                                    </span>
                                                    <span class="checkbox-name">Bestrating</span>
                                                </label>
                                            </li>
                                        </ul>
                                    </div> --}}
                                    {{-- @dd(request()->colors) --}}
                                    <div class="sort-filter">
                                        <div class="sort-filter-name">Colors</div>
                                        <ul class="color-filter-list">
                                            @foreach ($colors as $color)
                                                <li>
                                                    <label for="{{ $color->name . $color->hex_code }}" class="checkbox">
                                                        <input id="{{ $color->name . $color->hex_code }}" name="colors[]"
                                                            type="checkbox" value="{{ $color->id }}"
                                                            @if (request()->colors && in_array($color->id, request()->colors)) checked @endif />
                                                        <span class="checkbox__mark"
                                                            style="background-color:{{ $color->hex_code }}">
                                                            <svg width="25" height="18" viewBox="0 0 25 18"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                                    d="M9.13449 12.7269L22.2809 0L25 2.64085L9.13449 18L0 9.15702L2.71912 6.51624L9.13449 12.7269Z"
                                                                    fill="#000000" />
                                                            </svg>
                                                            <div class="check-inside"></div>
                                                        </span>
                                                        {{-- <span class="checkbox-name">Most popular</span> --}}
                                                    </label>
                                                </li>
                                            @endforeach


                                        </ul>
                                    </div>

                                    <div>
                                        <input type="hidden" name="search"
                                            value="{{ request()->search ? request()->search : '' }}">
                                    </div>

                                    <div class="products-filter-button">
                                        <button type="submit" class="filter-products-apply">
                                            Apply
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="n-col-sm-9">
                        <div class="products-right">
                            <div class="n-row">
                                @if (count($products) == 0)
                                    <div
                                        style="font-size: 24px; font-weight:700; display:flex; justify-content:center; align-items:center;width:100%; height:calc(100vh - 140px);">
                                        Axtarisa uygun netice tapilmadi</div>
                                @endif
                                @foreach ($products as $product)
                                    <div class="n-col-4">
                                        <div class="main-card-item">
                                            <div class="main-card-item-head">
                                                <a
                                                    href="{{ route('product-detail', ['id' => $product->product_id, 'colorId' => $product->color_id, 'language' => app()->getLocale()]) }}">
                                                    @if (count($product->productImages) > 1)
                                                        <img src="{{ $product->productImages[0]->photo }}"
                                                            alt="Şəkil tapılmadı" />
                                                        <img src="{{ $product->productImages[1]->photo }}"
                                                            class="product-back" alt="Şəkil tapılmadı" />
                                                    @endif
                                                </a>
                                                <div class="main-card-item-head-pos">
                                                    <div class="basket-card" productId="{{ $product->id }}"
                                                        productCount="{{ $product->quantity }}">
                                                        {{--  onclick="addBasket({{ json_encode($product) }})" --}}
                                                        <svg width="16" height="17" viewBox="0 0 16 17"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M5.33329 7.77747C5.70149 7.77747 5.99996 8.07594 5.99996 8.44413C5.99996 9.5487 6.89539 10.4441 7.99996 10.4441C9.10453 10.4441 9.99996 9.5487 9.99996 8.44413C9.99996 8.07594 10.2984 7.77747 10.6666 7.77747C11.0348 7.77747 11.3333 8.07594 11.3333 8.44413C11.3333 10.2851 9.8409 11.7775 7.99996 11.7775C6.15902 11.7775 4.66663 10.2851 4.66663 8.44413C4.66663 8.07594 4.9651 7.77747 5.33329 7.77747Z"
                                                                fill="#4B5563" />
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M11.3333 5.11072H12.7584C13.8077 5.11072 14.6786 5.92162 14.7534 6.96823L15.1275 12.2066C15.2654 14.1361 13.7371 15.7774 11.8027 15.7774H4.19722C2.26275 15.7774 0.734525 14.1361 0.872351 12.2066L1.24652 6.96823C1.32128 5.92162 2.19215 5.11072 3.24143 5.11072H4.66661V4.44405C4.66661 2.60311 6.159 1.11072 7.99994 1.11072C9.84088 1.11072 11.3333 2.60311 11.3333 4.44405V5.11072ZM5.99994 5.11072H9.99994V4.44405C9.99994 3.33948 9.10451 2.44405 7.99994 2.44405C6.89537 2.44405 5.99994 3.33948 5.99994 4.44405V5.11072ZM3.24143 6.44405C2.89167 6.44405 2.60138 6.71434 2.57646 7.06322L2.20231 12.3016C2.1196 13.4593 3.03653 14.4441 4.19722 14.4441H11.8027C12.9634 14.4441 13.8803 13.4593 13.7976 12.3016L13.4234 7.06322C13.3985 6.71434 13.1082 6.44405 12.7584 6.44405H3.24143Z"
                                                                fill="#4B5563" />
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="main-card-item-body">
                                                <div class="main-card-item-body-head">
                                                    <div class="main-card-item-body-content">
                                                        <h4 class="main-card-item-body-content-name">

                                                            {{ $product->products->name }}
                                                        </h4>
                                                        <span class="main-card-item-body-content-category">
                                                            {{-- {{ $tr->translate('Accessories') }} --}}
                                                            {{ $product->productCategory->name }}
                                                        </span>
                                                    </div>
                                                    <div class="main-card-item-body-price">
                                                        <div class="main-card-item-body-price-now">
                                                            ${{ ($product->price * (100 - $product->discount)) / 100 }}
                                                        </div>
                                                        @if ($product->discount > 0)
                                                            <span
                                                                class="main-card-item-body-price-before">{{ "$" . $product->price }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="main-card-item-body-bottom">
                                                    <div class="main-card-item-body-bottom-star">
                                                        <svg width="20" height="21" viewBox="0 0 20 21"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                                d="M8.98999 3.11905C9.36333 2.22155 10.6367 2.22155 11.01 3.11905L12.745 7.29155L17.2483 7.65238C18.2183 7.72988 18.6117 8.93988 17.8725 9.57321L14.4417 12.5124L15.4892 16.9065C15.715 17.8532 14.6858 18.6007 13.8558 18.094L9.99999 15.739L6.14416 18.094C5.31416 18.6007 4.28499 17.8524 4.51083 16.9065L5.55833 12.5124L2.12749 9.57321C1.38833 8.93988 1.78166 7.72988 2.75166 7.65238L7.25499 7.29155L8.98999 3.11905Z"
                                                                fill="#FBBF24" />
                                                        </svg>
                                                    </div>
                                                    <span class="main-card-item-body-bottom-star-level">4.9</span>
                                                    <span>(15)</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="products-pagination">
                                    {{ $products->links('site.pagination.default') }}
                                    {{-- {{ $products->appends(request()->query())->links('site.pagination.default') }} --}}
                                    {{-- {{ $products->links() }} --}}
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--end:::Main-->
@endsection

@push('custom-main-scripts')
    {{-- <script>
        $(document).ready(function() {
            function adjustPagination() {
                // Check if the screen width is less than 768px
                if ($(window).width() < 768) {
                    // Get the total number of page items
                    var totalPages = $('.pagination .page-item').length;

                    // Hide all pagination items by default
                    $('.pagination .page-item').hide();

                    // Get the current page
                    var currentPage = $('.pagination .page-item.active a').text();
                    currentPage = parseInt(currentPage);

                    // Show the current, previous, and next page items
                    $('.pagination .page-item').each(function(index) {
                        // Show the previous page
                        if (currentPage - 1 === index || currentPage === index || currentPage + 1 ===
                            index) {
                            $(this).show();
                        }
                    });

                    // Make sure we have a total of 3 buttons centered
                    $('.pagination .page-item').eq(0).show();
                    if (currentPage > 1) {
                        $('.pagination .page-item.active').prev().show();
                    }
                    if (currentPage < totalPages) {
                        $('.pagination .page-item.active').next().show();
                    }
                    console.log(totalPages);
                    // $('.pagination .page-item').eq(totalPages + 1).show()
                } else {
                    // If screen is wider than 768px, show all pagination items
                    $('.pagination .page-item').show();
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
    <script type="text/javascript" src="{{ asset('site/js/products.js') }}"></script>
    <script></script>
@endpush
