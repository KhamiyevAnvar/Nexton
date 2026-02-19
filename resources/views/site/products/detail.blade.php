@extends('site.core.layout')


@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/fancybox/fancybox.css') }}" />
    <link rel="stylesheet" href="{{ asset('site/css/product_detail.css') }}" />
@endpush

@section('content')
    @if (session('success'))
        <script>
            Toastify({
                text: "{{ session('success') }}",
                duration: 2000,

            }).showToast()
        </script>
    @endif

    @if (session('err'))
        <script>
            Toastify({
                text: "{{ session('err') }}",
                duration: 2000,

            }).showToast()
        </script>
    @endif

    {{--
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

    <section id="n-details">

        <div class="n-container">
            <div class="n-details">
                <div class="n-details-box">
                    <div class="n-details-box-left">
                        <div class="products-box">
                            <div class="products-box-left">
                                <div class="products-carousel">

                                    @foreach ($productImages->productImages as $image)
                                        <div class="products-carousel-item">
                                            <a href="#" class="products-carousel-item-link"
                                                data-src="{{ asset($image->photo) }}">
                                                <img src="{{ asset($image->photo) }}" alt="" />
                                            </a>
                                        </div>
                                    @endforeach
                                    {{-- <div class="products-carousel-item">
                                        <a href="#" class="products-carousel-item-link"
                                            data-src="{{ asset('site/img/product3.jpg') }}">
                                            <img src="{{ asset('site/img/product3.jpg') }}" alt="" />
                                        </a>
                                    </div> --}}


                                </div>
                            </div>
                            <div class="products-box-right">
                                <div class="products-box-main">
                                    <a href="#" class="products-box-main-img" data-fancybox="gallery"
                                        data-src="{{ asset($productImages->productImages[0]->photo) }}">
                                        <img src="{{ asset($productImages->productImages[0]->photo) }}" alt=""
                                            class="products-box-main-img" />
                                    </a>
                                    <div class="fancylinks">
                                        @foreach ($productImages->productImages as $image)
                                            <a href="#" data-fancybox="gallery" data-src="{{ asset($image->photo) }}">
                                            </a>
                                        @endforeach
                                        {{-- <a href="#" data-fancybox="gallery"
                                                data-src="{{ asset($image->photo) }}"></a> --}}
                                    </div>

                                    <div class="products-box-main-pos">
                                        <div class="products-box-main-pos-left">
                                            <div class="main-tag">
                                                <div class="main-tag-icon">
                                                    <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M5.41175 9.27733L4.9375 10.9375L4.46325 9.27733C4.34068 8.8485 4.11086 8.45797 3.79548 8.1426C3.48011 7.82723 3.08958 7.59741 2.66075 7.47483L1 7L2.66017 6.52575C3.089 6.40318 3.47953 6.17336 3.7949 5.85798C4.11027 5.54261 4.34009 5.15208 4.46267 4.72325L4.9375 3.0625L5.41175 4.72267C5.53432 5.1515 5.76414 5.54203 6.07952 5.8574C6.39489 6.17277 6.78542 6.40259 7.21425 6.52517L8.875 7L7.21483 7.47425C6.786 7.59682 6.39547 7.82664 6.0801 8.14202C5.76473 8.45739 5.53491 8.84792 5.41233 9.27675L5.41175 9.27733ZM10.3386 5.08375L10.1875 5.6875L10.0364 5.08375C9.94994 4.73759 9.77101 4.42144 9.51877 4.1691C9.26653 3.91676 8.95045 3.7377 8.60433 3.65108L8 3.5L8.60433 3.34892C8.95045 3.2623 9.26653 3.08324 9.51877 2.8309C9.77101 2.57855 9.94994 2.26241 10.0364 1.91625L10.1875 1.3125L10.3386 1.91625C10.4251 2.26248 10.6041 2.57868 10.8565 2.83103C11.1088 3.08338 11.425 3.26239 11.7712 3.34892L12.375 3.5L11.7712 3.65108C11.425 3.73761 11.1088 3.91662 10.8565 4.16897C10.6041 4.42132 10.4251 4.73752 10.3386 5.08375ZM9.54233 11.9974L9.3125 12.6875L9.08267 11.9974C9.01823 11.8041 8.90968 11.6285 8.7656 11.4844C8.62152 11.3403 8.44588 11.2318 8.25258 11.1673L7.5625 10.9375L8.25258 10.7077C8.44588 10.6432 8.62152 10.5347 8.7656 10.3906C8.90968 10.2465 9.01823 10.0709 9.08267 9.87758L9.3125 9.1875L9.54233 9.87758C9.60677 10.0709 9.71532 10.2465 9.8594 10.3906C10.0035 10.5347 10.1791 10.6432 10.3724 10.7077L11.0625 10.9375L10.3724 11.1673C10.1791 11.2318 10.0035 11.3403 9.8594 11.4844C9.71532 11.6285 9.60677 11.8041 9.54233 11.9974Z"
                                                            stroke="#4B5563" stroke-width="0.875" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <div class="main-tag-text">New in</div>
                                            </div>
                                        </div>
                                        <div class="products-box-main-pos-right">
                                            {{-- <div class="basket-card">
                                                <svg width="16" height="17" viewBox="0 0 16 17" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M5.33329 7.77747C5.70149 7.77747 5.99996 8.07594 5.99996 8.44413C5.99996 9.5487 6.89539 10.4441 7.99996 10.4441C9.10453 10.4441 9.99996 9.5487 9.99996 8.44413C9.99996 8.07594 10.2984 7.77747 10.6666 7.77747C11.0348 7.77747 11.3333 8.07594 11.3333 8.44413C11.3333 10.2851 9.8409 11.7775 7.99996 11.7775C6.15902 11.7775 4.66663 10.2851 4.66663 8.44413C4.66663 8.07594 4.9651 7.77747 5.33329 7.77747Z"
                                                        fill="#4B5563" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M11.3333 5.11072H12.7584C13.8077 5.11072 14.6786 5.92162 14.7534 6.96823L15.1275 12.2066C15.2654 14.1361 13.7371 15.7774 11.8027 15.7774H4.19722C2.26275 15.7774 0.734525 14.1361 0.872351 12.2066L1.24652 6.96823C1.32128 5.92162 2.19215 5.11072 3.24143 5.11072H4.66661V4.44405C4.66661 2.60311 6.159 1.11072 7.99994 1.11072C9.84088 1.11072 11.3333 2.60311 11.3333 4.44405V5.11072ZM5.99994 5.11072H9.99994V4.44405C9.99994 3.33948 9.10451 2.44405 7.99994 2.44405C6.89537 2.44405 5.99994 3.33948 5.99994 4.44405V5.11072ZM3.24143 6.44405C2.89167 6.44405 2.60138 6.71434 2.57646 7.06322L2.20231 12.3016C2.1196 13.4593 3.03653 14.4441 4.19722 14.4441H11.8027C12.9634 14.4441 13.8803 13.4593 13.7976 12.3016L13.4234 7.06322C13.3985 6.71434 13.1082 6.44405 12.7584 6.44405H3.24143Z"
                                                        fill="#4B5563" />
                                                </svg>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="n-details-mobile-product-info">
                            {{-- <form action="{{ route('addBasket-detail', $product->id) }}" method="get"> --}}
                            {{-- @csrf --}}
                            <div class="n-details-mobile-product-info-name">
                                {{ $product->name }}
                            </div>
                            <div class="n-details-mobile-product-info-price">
                                <div class="n-details-mobile-product-info-price-now">
                                    <span>$</span>
                                    <span>{{ ($price * (100 - $discount)) / 100 }}</span>
                                </div>
                                @if ($discount > 0)
                                    <div class="n-details-mobile-product-info-price-discount">
                                        <span>$</span>
                                        <span>{{ $price }}</span>
                                    </div>
                                @endif

                            </div>
                            <div class="n-details-mobile-product-info-reyting">
                                <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M8.98999 3.11905C9.36333 2.22155 10.6367 2.22155 11.01 3.11905L12.745 7.29155L17.2483 7.65238C18.2183 7.72988 18.6117 8.93988 17.8725 9.57321L14.4417 12.5124L15.4892 16.9065C15.715 17.8532 14.6858 18.6007 13.8558 18.094L9.99999 15.739L6.14416 18.094C5.31416 18.6007 4.28499 17.8524 4.51083 16.9065L5.55833 12.5124L2.12749 9.57321C1.38833 8.93988 1.78166 7.72988 2.75166 7.65238L7.25499 7.29155L8.98999 3.11905Z"
                                        fill="#FBBF24" />
                                </svg>
                                <span class="n-details-sticky-review-reyting">4.9 (98)</span>
                            </div>

                            <div class="n-details-mobile-product-info-sizes">
                                <div class="n-details-mobile-product-info-sizes-name">
                                    Size:
                                </div>
                                <ul class="n-details-mobile-product-info-list">
                                    @foreach ($sizes as $size)
                                        <li>
                                            <label for="size-mob-{{ $size->name }}" class="checkbox">
                                                <input id="size-mob-{{ $size->name }}" name="productSizeMob"
                                                    type="radio" class="size-checkbox-mob" value='{{ $size->id }}'
                                                    checked />
                                                <span class="checkbox__mark">{{ $size->name }}</span>
                                            </label>
                                        </li>
                                    @endforeach



                                </ul>
                            </div>

                            <div class="n-details-mobile-colors">
                                <div class="n-details-mobile-colors-name">
                                    Color
                                </div>
                                <ul class="n-details-mobile-colors-list">
                                    @foreach ($colors as $color)
                                        <li>
                                            <a href="{{ route('product-detail', ['language' => app()->getLocale(), 'id' => $product->id, 'colorId' => $color->id]) }}"
                                                id="color{{ $color->hex_code }}">
                                                <label for="color{{ $color->hex_code }}" class="checkbox">
                                                    <input name="productColorMob" type="radio" class="color-checkbox-mob"
                                                        {{-- value='{{ $color->id }}' @dd($colorId . $color->id) --}} {{ $colorId == $color->id ? 'checked' : '' }}
                                                        value="{{ $color->id }}" />
                                                    <span class="checkbox__mark"
                                                        style="background-color: {{ $color->hex_code }}">
                                                        <span class="checkbox__mark_pos"
                                                            style="background-color: {{ $color->hex_code }}">
                                                        </span>
                                                    </span>
                                                </label>
                                            </a>
                                        </li>
                                    @endforeach


                                </ul>
                            </div>

                            <div class="n-details-mobile-product-info-quantity">
                                <div class="n-details-sticky-quantity-left">
                                    <div class="product-count">
                                        <div class="product-count-minus">
                                            <svg width="10" height="2" viewBox="0 0 10 2" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M0 1C0 0.867392 0.0478894 0.740215 0.133133 0.646447C0.218377 0.552679 0.333993 0.5 0.454545 0.5H9.54545C9.66601 0.5 9.78162 0.552679 9.86687 0.646447C9.95211 0.740215 10 0.867392 10 1C10 1.13261 9.95211 1.25978 9.86687 1.35355C9.78162 1.44732 9.66601 1.5 9.54545 1.5H0.454545C0.333993 1.5 0.218377 1.44732 0.133133 1.35355C0.0478894 1.25978 0 1.13261 0 1Z"
                                                    fill="#111827" />
                                            </svg>
                                        </div>
                                        <input type="number" class="product-count-value-mob"
                                            value="{{ $basket->quantity ?? 1 }}"
                                            max="{{ $product->productDetail[0]->quantity }}" />

                                        <div class="product-count-plus">
                                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M5 0C5.12055 0 5.23617 0.0478894 5.32141 0.133133C5.40666 0.218377 5.45455 0.333993 5.45455 0.454545V4.54545H9.54545C9.66601 4.54545 9.78162 4.59334 9.86687 4.67859C9.95211 4.76383 10 4.87945 10 5C10 5.12055 9.95211 5.23617 9.86687 5.32141C9.78162 5.40666 9.66601 5.45455 9.54545 5.45455H5.45455V9.54545C5.45455 9.66601 5.40666 9.78162 5.32141 9.86687C5.23617 9.95211 5.12055 10 5 10C4.87945 10 4.76383 9.95211 4.67859 9.86687C4.59334 9.78162 4.54545 9.66601 4.54545 9.54545V5.45455H0.454545C0.333993 5.45455 0.218377 5.40666 0.133133 5.32141C0.0478894 5.23617 0 5.12055 0 5C0 4.87945 0.0478894 4.76383 0.133133 4.67859C0.218377 4.59334 0.333993 4.54545 0.454545 4.54545H4.54545V0.454545C4.54545 0.333993 4.59334 0.218377 4.67859 0.133133C4.76383 0.0478894 4.87945 0 5 0Z"
                                                    fill="#111827" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="n-details-sticky-quantity-right">
                                    @if ($product->productDetail[0]->quantity > 0)
                                        <button type="button" id="product-addcart-button-mob" name="productId"
                                            value="{{ $product->id }}" class="product-addcart-button-mob">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_96_1714)">
                                                    <path
                                                        d="M5.33317 7.33334C5.70137 7.33334 5.99984 7.63181 5.99984 8.00001C5.99984 9.10458 6.89527 10 7.99984 10C9.10441 10 9.99984 9.10458 9.99984 8.00001C9.99984 7.63181 10.2983 7.33334 10.6665 7.33334C11.0347 7.33334 11.3332 7.63181 11.3332 8.00001C11.3332 9.84095 9.84078 11.3333 7.99984 11.3333C6.1589 11.3333 4.6665 9.84095 4.6665 8.00001C4.6665 7.63181 4.96498 7.33334 5.33317 7.33334Z"
                                                        fill="#F8FAFC" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M11.3333 4.66666H12.7585C13.8078 4.66666 14.6787 5.47755 14.7534 6.52417L15.1276 11.7625C15.2654 13.6921 13.7372 15.3333 11.8027 15.3333H4.19728C2.26281 15.3333 0.734586 13.6921 0.872412 11.7625L1.24658 6.52417C1.32134 5.47755 2.19222 4.66666 3.2415 4.66666H4.66667V3.99999C4.66667 2.15905 6.15906 0.666656 8 0.666656C9.84094 0.666656 11.3333 2.15905 11.3333 3.99999V4.66666ZM6 4.66666H10V3.99999C10 2.89542 9.10457 1.99999 8 1.99999C6.89543 1.99999 6 2.89542 6 3.99999V4.66666ZM3.2415 5.99999C2.89174 5.99999 2.60144 6.27028 2.57652 6.61915L2.20237 11.8575C2.11966 13.0152 3.03659 14 4.19728 14H11.8027C12.9634 14 13.8803 13.0152 13.7977 11.8575L13.4235 6.61915C13.3986 6.27028 13.1083 5.99999 12.7585 5.99999H3.2415Z"
                                                        fill="#F8FAFC" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_96_1714">
                                                        <rect width="16" height="16" fill="white" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <span>Add to cart</span>
                                        </button>
                                    @else
                                        <div>Məhsul bitib</div>
                                    @endif
                                </div>
                            </div>
                            {{-- </form> --}}
                        </div>

                        <div class="products-info-box">
                            <div class="products-info-box-description">
                                <div class="products-info-box-description-head">
                                    <div class="products-info-box-description-head1">
                                        {{ $product->name }}
                                    </div>
                                    <div class="products-info-box-description-head2">
                                        {{ $product->body }}
                                    </div>
                                </div>
                                <div class="products-info-box-description-content">
                                    The St. Louis Meramec Canoe Company was founded by Alfred
                                    Wickett in 1922. Wickett had previously worked for the Old
                                    Town Canoe Co from 1900 to 1914. Manufacturing of the
                                    classic wooden canoes in Valley Park, Missouri ceased in
                                    1978.
                                </div>
                            </div>
                            <div class="products-info-box-fabric">
                                <div class="products-info-box-fabric-head">Fabric + Care</div>
                                <div class="products-info-box-fabric-content">
                                    <div>Material: Soft wool blend</div>
                                    <div>Color: Various</div>
                                </div>
                            </div>
                            <div class="products-info-box-sales">
                                <div class="products-info-box-sales-head">Fabric + Care</div>
                                <div class="products-info-box-sales-content">
                                    <div>Sales: 0</div>
                                    <div>Review Count: -</div>
                                    <div>Review Average: -</div>
                                </div>
                            </div>
                            <div class="products-info-box-keywords">
                                <div class="products-info-box-keywords-head">Keywords</div>
                                <div class="products-info-box-keywords-body">
                                    <div class="main-tag">
                                        <div class="main-tag-icon">
                                            <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M5.41175 9.27733L4.9375 10.9375L4.46325 9.27733C4.34068 8.8485 4.11086 8.45797 3.79548 8.1426C3.48011 7.82723 3.08958 7.59741 2.66075 7.47483L1 7L2.66017 6.52575C3.089 6.40318 3.47953 6.17336 3.7949 5.85798C4.11027 5.54261 4.34009 5.15208 4.46267 4.72325L4.9375 3.0625L5.41175 4.72267C5.53432 5.1515 5.76414 5.54203 6.07952 5.8574C6.39489 6.17277 6.78542 6.40259 7.21425 6.52517L8.875 7L7.21483 7.47425C6.786 7.59682 6.39547 7.82664 6.0801 8.14202C5.76473 8.45739 5.53491 8.84792 5.41233 9.27675L5.41175 9.27733ZM10.3386 5.08375L10.1875 5.6875L10.0364 5.08375C9.94994 4.73759 9.77101 4.42144 9.51877 4.1691C9.26653 3.91676 8.95045 3.7377 8.60433 3.65108L8 3.5L8.60433 3.34892C8.95045 3.2623 9.26653 3.08324 9.51877 2.8309C9.77101 2.57855 9.94994 2.26241 10.0364 1.91625L10.1875 1.3125L10.3386 1.91625C10.4251 2.26248 10.6041 2.57868 10.8565 2.83103C11.1088 3.08338 11.425 3.26239 11.7712 3.34892L12.375 3.5L11.7712 3.65108C11.425 3.73761 11.1088 3.91662 10.8565 4.16897C10.6041 4.42132 10.4251 4.73752 10.3386 5.08375ZM9.54233 11.9974L9.3125 12.6875L9.08267 11.9974C9.01823 11.8041 8.90968 11.6285 8.7656 11.4844C8.62152 11.3403 8.44588 11.2318 8.25258 11.1673L7.5625 10.9375L8.25258 10.7077C8.44588 10.6432 8.62152 10.5347 8.7656 10.3906C8.90968 10.2465 9.01823 10.0709 9.08267 9.87758L9.3125 9.1875L9.54233 9.87758C9.60677 10.0709 9.71532 10.2465 9.8594 10.3906C10.0035 10.5347 10.1791 10.6432 10.3724 10.7077L11.0625 10.9375L10.3724 11.1673C10.1791 11.2318 10.0035 11.3403 9.8594 11.4844C9.71532 11.6285 9.60677 11.8041 9.54233 11.9974Z"
                                                    stroke="#4B5563" stroke-width="0.875" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div class="main-tag-text">men's fashion</div>
                                    </div>
                                    <div class="main-tag">
                                        <div class="main-tag-icon">
                                            <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M5.41175 9.27733L4.9375 10.9375L4.46325 9.27733C4.34068 8.8485 4.11086 8.45797 3.79548 8.1426C3.48011 7.82723 3.08958 7.59741 2.66075 7.47483L1 7L2.66017 6.52575C3.089 6.40318 3.47953 6.17336 3.7949 5.85798C4.11027 5.54261 4.34009 5.15208 4.46267 4.72325L4.9375 3.0625L5.41175 4.72267C5.53432 5.1515 5.76414 5.54203 6.07952 5.8574C6.39489 6.17277 6.78542 6.40259 7.21425 6.52517L8.875 7L7.21483 7.47425C6.786 7.59682 6.39547 7.82664 6.0801 8.14202C5.76473 8.45739 5.53491 8.84792 5.41233 9.27675L5.41175 9.27733ZM10.3386 5.08375L10.1875 5.6875L10.0364 5.08375C9.94994 4.73759 9.77101 4.42144 9.51877 4.1691C9.26653 3.91676 8.95045 3.7377 8.60433 3.65108L8 3.5L8.60433 3.34892C8.95045 3.2623 9.26653 3.08324 9.51877 2.8309C9.77101 2.57855 9.94994 2.26241 10.0364 1.91625L10.1875 1.3125L10.3386 1.91625C10.4251 2.26248 10.6041 2.57868 10.8565 2.83103C11.1088 3.08338 11.425 3.26239 11.7712 3.34892L12.375 3.5L11.7712 3.65108C11.425 3.73761 11.1088 3.91662 10.8565 4.16897C10.6041 4.42132 10.4251 4.73752 10.3386 5.08375ZM9.54233 11.9974L9.3125 12.6875L9.08267 11.9974C9.01823 11.8041 8.90968 11.6285 8.7656 11.4844C8.62152 11.3403 8.44588 11.2318 8.25258 11.1673L7.5625 10.9375L8.25258 10.7077C8.44588 10.6432 8.62152 10.5347 8.7656 10.3906C8.90968 10.2465 9.01823 10.0709 9.08267 9.87758L9.3125 9.1875L9.54233 9.87758C9.60677 10.0709 9.71532 10.2465 9.8594 10.3906C10.0035 10.5347 10.1791 10.6432 10.3724 10.7077L11.0625 10.9375L10.3724 11.1673C10.1791 11.2318 10.0035 11.3403 9.8594 11.4844C9.71532 11.6285 9.60677 11.8041 9.54233 11.9974Z"
                                                    stroke="#4B5563" stroke-width="0.875" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div class="main-tag-text">winter hat</div>
                                    </div>
                                    <div class="main-tag">
                                        <div class="main-tag-icon">
                                            <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M5.41175 9.27733L4.9375 10.9375L4.46325 9.27733C4.34068 8.8485 4.11086 8.45797 3.79548 8.1426C3.48011 7.82723 3.08958 7.59741 2.66075 7.47483L1 7L2.66017 6.52575C3.089 6.40318 3.47953 6.17336 3.7949 5.85798C4.11027 5.54261 4.34009 5.15208 4.46267 4.72325L4.9375 3.0625L5.41175 4.72267C5.53432 5.1515 5.76414 5.54203 6.07952 5.8574C6.39489 6.17277 6.78542 6.40259 7.21425 6.52517L8.875 7L7.21483 7.47425C6.786 7.59682 6.39547 7.82664 6.0801 8.14202C5.76473 8.45739 5.53491 8.84792 5.41233 9.27675L5.41175 9.27733ZM10.3386 5.08375L10.1875 5.6875L10.0364 5.08375C9.94994 4.73759 9.77101 4.42144 9.51877 4.1691C9.26653 3.91676 8.95045 3.7377 8.60433 3.65108L8 3.5L8.60433 3.34892C8.95045 3.2623 9.26653 3.08324 9.51877 2.8309C9.77101 2.57855 9.94994 2.26241 10.0364 1.91625L10.1875 1.3125L10.3386 1.91625C10.4251 2.26248 10.6041 2.57868 10.8565 2.83103C11.1088 3.08338 11.425 3.26239 11.7712 3.34892L12.375 3.5L11.7712 3.65108C11.425 3.73761 11.1088 3.91662 10.8565 4.16897C10.6041 4.42132 10.4251 4.73752 10.3386 5.08375ZM9.54233 11.9974L9.3125 12.6875L9.08267 11.9974C9.01823 11.8041 8.90968 11.6285 8.7656 11.4844C8.62152 11.3403 8.44588 11.2318 8.25258 11.1673L7.5625 10.9375L8.25258 10.7077C8.44588 10.6432 8.62152 10.5347 8.7656 10.3906C8.90968 10.2465 9.01823 10.0709 9.08267 9.87758L9.3125 9.1875L9.54233 9.87758C9.60677 10.0709 9.71532 10.2465 9.8594 10.3906C10.0035 10.5347 10.1791 10.6432 10.3724 10.7077L11.0625 10.9375L10.3724 11.1673C10.1791 11.2318 10.0035 11.3403 9.8594 11.4844C9.71532 11.6285 9.60677 11.8041 9.54233 11.9974Z"
                                                    stroke="#4B5563" stroke-width="0.875" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div class="main-tag-text">colorful accessory</div>
                                    </div>
                                    <div class="main-tag">
                                        <div class="main-tag-icon">
                                            <svg width="13" height="14" viewBox="0 0 13 14" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M5.41175 9.27733L4.9375 10.9375L4.46325 9.27733C4.34068 8.8485 4.11086 8.45797 3.79548 8.1426C3.48011 7.82723 3.08958 7.59741 2.66075 7.47483L1 7L2.66017 6.52575C3.089 6.40318 3.47953 6.17336 3.7949 5.85798C4.11027 5.54261 4.34009 5.15208 4.46267 4.72325L4.9375 3.0625L5.41175 4.72267C5.53432 5.1515 5.76414 5.54203 6.07952 5.8574C6.39489 6.17277 6.78542 6.40259 7.21425 6.52517L8.875 7L7.21483 7.47425C6.786 7.59682 6.39547 7.82664 6.0801 8.14202C5.76473 8.45739 5.53491 8.84792 5.41233 9.27675L5.41175 9.27733ZM10.3386 5.08375L10.1875 5.6875L10.0364 5.08375C9.94994 4.73759 9.77101 4.42144 9.51877 4.1691C9.26653 3.91676 8.95045 3.7377 8.60433 3.65108L8 3.5L8.60433 3.34892C8.95045 3.2623 9.26653 3.08324 9.51877 2.8309C9.77101 2.57855 9.94994 2.26241 10.0364 1.91625L10.1875 1.3125L10.3386 1.91625C10.4251 2.26248 10.6041 2.57868 10.8565 2.83103C11.1088 3.08338 11.425 3.26239 11.7712 3.34892L12.375 3.5L11.7712 3.65108C11.425 3.73761 11.1088 3.91662 10.8565 4.16897C10.6041 4.42132 10.4251 4.73752 10.3386 5.08375ZM9.54233 11.9974L9.3125 12.6875L9.08267 11.9974C9.01823 11.8041 8.90968 11.6285 8.7656 11.4844C8.62152 11.3403 8.44588 11.2318 8.25258 11.1673L7.5625 10.9375L8.25258 10.7077C8.44588 10.6432 8.62152 10.5347 8.7656 10.3906C8.90968 10.2465 9.01823 10.0709 9.08267 9.87758L9.3125 9.1875L9.54233 9.87758C9.60677 10.0709 9.71532 10.2465 9.8594 10.3906C10.0035 10.5347 10.1791 10.6432 10.3724 10.7077L11.0625 10.9375L10.3724 11.1673C10.1791 11.2318 10.0035 11.3403 9.8594 11.4844C9.71532 11.6285 9.60677 11.8041 9.54233 11.9974Z"
                                                    stroke="#4B5563" stroke-width="0.875" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                        <div class="main-tag-text">warm headwear</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="n-details-box-right">
                        {{-- <form action="{{ route('addBasket-detail', $product->id) }}" method="get"> --}}
                        {{-- @csrf --}}
                        <div class="n-details-sticky">
                            <div class="n-details-sticky-price">
                                <div class="n-details-sticky-review">
                                    <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M8.98999 3.11905C9.36333 2.22155 10.6367 2.22155 11.01 3.11905L12.745 7.29155L17.2483 7.65238C18.2183 7.72988 18.6117 8.93988 17.8725 9.57321L14.4417 12.5124L15.4892 16.9065C15.715 17.8532 14.6858 18.6007 13.8558 18.094L9.99999 15.739L6.14416 18.094C5.31416 18.6007 4.28499 17.8524 4.51083 16.9065L5.55833 12.5124L2.12749 9.57321C1.38833 8.93988 1.78166 7.72988 2.75166 7.65238L7.25499 7.29155L8.98999 3.11905Z"
                                            fill="#FBBF24" />
                                    </svg>
                                    <span class="n-details-sticky-review-reyting">4.9</span>

                                    <a href="#"> 142 reviews </a>
                                </div>
                                <div class="n-details-sticky-price-main">
                                    <div class="n-details-sticky-price-main-now">
                                        @if ($discount > 0)
                                            {{ round(($price * (100 - $discount)) / 100, 2) }}
                                        @else
                                            ${{ $price }}
                                        @endif
                                    </div>
                                    @if ($discount > 0)
                                        <div class="n-details-sticky-price-main-discount">
                                            ${{ $price }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="n-details-sticky-sizes">
                                <div class="n-details-sticky-sizes-name">
                                    Size
                                </div>
                                <ul class="n-details-sticky-sizes-list">

                                    @foreach ($sizes as $size)
                                        <li>
                                            <label for="size-{{ $size->name }}" class="checkbox">
                                                <input id="size-{{ $size->name }}" name="productSize" type="radio"
                                                    class="size-checkbox" value='{{ $size->id }}' checked />
                                                <span class="checkbox__mark">{{ $size->name }}</span>
                                            </label>
                                        </li>
                                    @endforeach

                                </ul>
                            </div>



                            <div class="n-details-sticky-colors">
                                <div class="n-details-sticky-colors-name">
                                    Color
                                </div>
                                <ul class="n-details-sticky-colors-list">

                                    @foreach ($colors as $color)
                                        <li>
                                            <a href="{{ route('product-detail', ['language' => app()->getLocale(), 'id' => $product->id, 'colorId' => $color->id]) }}"
                                                id="color{{ $color->hex_code }}">

                                                {{-- eger refresh olmadan edilecekse onda   id="color{{ $color->hex_code }}" id inputa verilecek --}}
                                                <label for="color{{ $color->hex_code }}" class="checkbox">
                                                    <input name="productColor" type="radio" class="color-checkbox"
                                                        value='{{ $color->id }}'
                                                        {{ $colorId == $color->id ? 'checked' : '' }} />
                                                    <span class="checkbox__mark"
                                                        style="background-color: {{ $color->hex_code }}">
                                                        <span class="checkbox__mark_pos"
                                                            style="background-color: {{ $color->hex_code }}">
                                                        </span>
                                                    </span>
                                                </label>
                                            </a>
                                        </li>
                                    @endforeach

                                </ul>
                            </div>

                            <div class="n-details-sticky-quantity">
                                <div class="n-details-sticky-quantity-left">
                                    <div class="product-count">
                                        <div class="product-count-minus">
                                            <svg width="10" height="2" viewBox="0 0 10 2" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M0 1C0 0.867392 0.0478894 0.740215 0.133133 0.646447C0.218377 0.552679 0.333993 0.5 0.454545 0.5H9.54545C9.66601 0.5 9.78162 0.552679 9.86687 0.646447C9.95211 0.740215 10 0.867392 10 1C10 1.13261 9.95211 1.25978 9.86687 1.35355C9.78162 1.44732 9.66601 1.5 9.54545 1.5H0.454545C0.333993 1.5 0.218377 1.44732 0.133133 1.35355C0.0478894 1.25978 0 1.13261 0 1Z"
                                                    fill="#111827" />
                                            </svg>
                                        </div>
                                        <input type="number" class="product-count-value" name="count"
                                            value="{{ $basket->quantity ?? 1 }}"
                                            max="{{ $product->productDetail[0]->quantity }}" />

                                        <div class="product-count-plus" max="{{ $product->productDetail[0]->quantity }}">
                                            <svg width="10" height="10" viewBox="0 0 10 10" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                    d="M5 0C5.12055 0 5.23617 0.0478894 5.32141 0.133133C5.40666 0.218377 5.45455 0.333993 5.45455 0.454545V4.54545H9.54545C9.66601 4.54545 9.78162 4.59334 9.86687 4.67859C9.95211 4.76383 10 4.87945 10 5C10 5.12055 9.95211 5.23617 9.86687 5.32141C9.78162 5.40666 9.66601 5.45455 9.54545 5.45455H5.45455V9.54545C5.45455 9.66601 5.40666 9.78162 5.32141 9.86687C5.23617 9.95211 5.12055 10 5 10C4.87945 10 4.76383 9.95211 4.67859 9.86687C4.59334 9.78162 4.54545 9.66601 4.54545 9.54545V5.45455H0.454545C0.333993 5.45455 0.218377 5.40666 0.133133 5.32141C0.0478894 5.23617 0 5.12055 0 5C0 4.87945 0.0478894 4.76383 0.133133 4.67859C0.218377 4.59334 0.333993 4.54545 0.454545 4.54545H4.54545V0.454545C4.54545 0.333993 4.59334 0.218377 4.67859 0.133133C4.76383 0.0478894 4.87945 0 5 0Z"
                                                    fill="#111827" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                                <div class="n-details-sticky-quantity-right">
                                    @if ($product->productDetail[0]->quantity > 0)
                                        <button type="submit" id="product-addcart-button" name="productId"
                                            value="{{ $product->id }}" class="product-addcart-button">
                                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <g clip-path="url(#clip0_96_1714)">
                                                    <path
                                                        d="M5.33317 7.33334C5.70137 7.33334 5.99984 7.63181 5.99984 8.00001C5.99984 9.10458 6.89527 10 7.99984 10C9.10441 10 9.99984 9.10458 9.99984 8.00001C9.99984 7.63181 10.2983 7.33334 10.6665 7.33334C11.0347 7.33334 11.3332 7.63181 11.3332 8.00001C11.3332 9.84095 9.84078 11.3333 7.99984 11.3333C6.1589 11.3333 4.6665 9.84095 4.6665 8.00001C4.6665 7.63181 4.96498 7.33334 5.33317 7.33334Z"
                                                        fill="#F8FAFC" />
                                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                                        d="M11.3333 4.66666H12.7585C13.8078 4.66666 14.6787 5.47755 14.7534 6.52417L15.1276 11.7625C15.2654 13.6921 13.7372 15.3333 11.8027 15.3333H4.19728C2.26281 15.3333 0.734586 13.6921 0.872412 11.7625L1.24658 6.52417C1.32134 5.47755 2.19222 4.66666 3.2415 4.66666H4.66667V3.99999C4.66667 2.15905 6.15906 0.666656 8 0.666656C9.84094 0.666656 11.3333 2.15905 11.3333 3.99999V4.66666ZM6 4.66666H10V3.99999C10 2.89542 9.10457 1.99999 8 1.99999C6.89543 1.99999 6 2.89542 6 3.99999V4.66666ZM3.2415 5.99999C2.89174 5.99999 2.60144 6.27028 2.57652 6.61915L2.20237 11.8575C2.11966 13.0152 3.03659 14 4.19728 14H11.8027C12.9634 14 13.8803 13.0152 13.7977 11.8575L13.4235 6.61915C13.3986 6.27028 13.1083 5.99999 12.7585 5.99999H3.2415Z"
                                                        fill="#F8FAFC" />
                                                </g>
                                                <defs>
                                                    <clipPath id="clip0_96_1714">
                                                        <rect width="16" height="16" fill="white" />
                                                    </clipPath>
                                                </defs>
                                            </svg>
                                            <span>Add to cart</span>
                                        </button>
                                    @else
                                        <div>Məhsul bitib</div>
                                    @endif
                                </div>
                            </div>
                            <div class="n-details-sticky-total-price">
                                <div class="n-details-sticky-total-price-head">
                                    <div>
                                        @if ($discount > 0)
                                            ${{ round(($price * (100 - $discount)) / 100, 2) }}
                                        @else
                                            ${{ $price }}
                                        @endif x <span
                                            class="n-details-sticky-total-price-head-count">{{ $basket->quantity ?? 1 }}</span>
                                    </div>
                                    <div class="allPrice">
                                        @if ($discount > 0)
                                            ${{ round(($price * (100 - $discount)) / 100, 2) * ($basket->quantity ?? 1) }}
                                        @else
                                            ${{ $price }}
                                        @endif
                                    </div>
                                </div>
                                <div class="n-details-sticky-total-price-head">
                                    <div>Tax estimate</div>
                                    <div>$0</div>
                                </div>
                                <div class="n-details-sticky-total-price-bottom">
                                    <div class="n-details-sticky-total-price-bottom-name">
                                        Total
                                    </div>
                                    <div class="n-details-sticky-total-price-bottom-price">
                                        <span class="n-sticky-total-price">
                                            @if ($discount > 0)
                                                ${{ round(($price * (100 - $discount)) / 100, 2) }}
                                            @else
                                                ${{ $price }}
                                            @endif
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- </form> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('custom-main-scripts')
    <script type="text/javascript" src="{{ asset('site/fancybox/fancybox.js') }}"></script>


    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script> --}}

    <script type="text/javascript" src="{{ asset('site/js/product_details.js') }}"></script>
    <script>
        async function addBasketDetailLocal(productId, sizeId, colorId, count) {
            let producDetailId = null;
            var maxCount = 1;
            try {
                const response = await fetch(BASE_URL + '/api/getProductDetail', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',

                    },
                    body: JSON.stringify({ // Make sure to stringify the object here
                        sizeId: sizeId,
                        colorId: colorId,
                        productId: productId
                    })
                });

                const responseData = await response.json();
                producDetailId = responseData['id'];
                maxCount = responseData['count'];

            } catch (error) {
                console.error('Error:', error);
            }

            let basket = localStorage.getItem("basket");
            let newBasket = [];
            let message = '';

            if (basket && basket != "null") {
                var basketParse = JSON.parse(basket);

                var index = basketParse.findIndex((basket) => {
                    return basket.id == producDetailId
                })

                if (index !== -1 && maxCount >= basketParse[index].count) {
                    basketParse[index].count = count;
                    message = "Məhsul səbətə əlavə olundu";

                } else {
                    message = 'Stokda yoxdu'
                }

                newBasket = basketParse;
            } else {
                let newItem = {
                    id: producDetailId,
                    count: count
                }
                newBasket.push(newItem);
                message = "Məhsul səbətə əlavə olundu";
            }

            if (newBasket.length > 0) {

                $(".basket-count").text(newBasket.length);

                localStorage.setItem("basket", JSON.stringify(newBasket));

                Toastify({
                    text: message,
                    duration: 2000,
                }).showToast()
            }
        }

        async function addBasketDetail(productId, sizeId, colorId, count, userId) {

            let producDetailId = null;
            try {
                const response = await fetch(BASE_URL + '/api/getProductDetail', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',

                    },
                    body: JSON.stringify({ // Make sure to stringify the object here
                        sizeId: sizeId,
                        colorId: colorId,
                        productId: productId
                    })
                });

                const responseData = await response.json();
                producDetailId = responseData['id'];


                // console.log(responseData['count']);

            } catch (error) {
                console.error('Error:', error);
            }


            const response = await fetch(BASE_URL + '/api/basketProductDetailAddStore', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',

                },
                body: JSON.stringify({ // Make sure to stringify the object here
                    userId: userId,
                    productId: producDetailId,
                    count: count
                })
            });

            const responseData = await response.json();

            // console.log(responseData);

            $(".basket-count").text(responseData.count);

            Toastify({
                text: "Məhsul səbətə əlavə olundu",
                duration: 2000,
            }).showToast()
        }

        $(document).on("click", ".product-addcart-button-mob", function() {
            var userId = @json(auth()->id());

            let size = document.querySelectorAll(".size-checkbox-mob");
            let sizeId = null;

            size.forEach((checkbox) => {
                if (checkbox.checked) {
                    sizeId = checkbox.value
                }
            });

            let color = document.querySelectorAll(".color-checkbox-mob");
            let colorId = null;

            color.forEach((checkbox) => {
                if (checkbox.checked) {
                    colorId = checkbox.value;
                }
            });


            let count = $(".product-count-value-mob").val();

            let productId = $(this).val();
            if (userId == null) {
                addBasketDetailLocal(productId, sizeId, colorId, parseInt(count))
            } else {
                addBasketDetail(productId, sizeId, colorId, parseInt(count), userId)
            }
        });

        $(document).on("click", ".product-addcart-button", function() {
            var userId = @json(auth()->id());

            let size = document.querySelectorAll(".size-checkbox");
            let sizeId = null;

            size.forEach((checkbox) => {
                if (checkbox.checked) {
                    sizeId = checkbox.value
                }
            });

            let color = document.querySelectorAll(".color-checkbox");
            let colorId = null;

            color.forEach((checkbox) => {
                if (checkbox.checked) {
                    colorId = checkbox.value;
                }
            });


            let count = $(".product-count-value").val();

            let productId = $(this).val();
            if (userId == null) {
                addBasketDetailLocal(productId, sizeId, colorId, parseInt(count))
            } else {
                addBasketDetail(productId, sizeId, colorId, parseInt(count), userId)
            }
        });

        // counter product start
        var productCountMinus = $(".product-count-minus");

        productCountMinus.click(function() {
            let countInput = $(this).siblings("input");
            let count = parseInt(countInput.val()) || 0;
            var productId = parseInt(countInput.attr('productId'));
            if (count > 1) {

                count--;
                countInput.val(count);
            }
            price(count);
        });

        var productCountPlus = $(".product-count-plus")

        productCountPlus.click(function() {
            let countInput = $(this).siblings("input");
            let count = parseInt(countInput.val()) || 0;
            let countMax = parseInt(countInput.attr('max')) || 1;
            var productId = parseInt(countInput.attr('productId'));
            // console.log('countMax : ' + countMax);
            // console.log('count : ' + count);
            // console.log('productId : ' + productId);
            if (countMax > count) {

                count++;
                countInput.val(count);
            }


            price(count);

        });


        // counter product end

        // details price
        function price(count) {
            $('.n-details-sticky-total-price-head-count').text(count);


            let allPrice = parseInt($(".n-details-sticky-price-main-now").text()) * count;
            // console.log(parseInt($(".n-details-sticky-price-main-now").text()));
            $('.allPrice').text(allPrice.toFixed(2));

            let totalPrice = parseInt($(".n-details-sticky-price-main-now").text()) * count;

            $(".n-sticky-total-price").text(totalPrice.toFixed(2));
        }
    </script>
@endpush
