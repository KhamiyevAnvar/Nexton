@extends('site.core.layout')

@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/css/basket.css') }}" />
@endpush

@section('content')
    @if (session('success'))
        <script>
            Toastify({
                text: "{{ session('success') }}",
                duration: 2000,
                borderRadius: "10px",

            }).showToast()
        </script>
    @endif

    @if (session('error'))
        <script>
            Toastify({
                text: "{{ session('error') }}",
                duration: 2000,
                style: {
                    background: "linear-gradient(90deg, rgba(131,58,180,1) 0%, rgba(253,29,29,1) 50%, rgba(252,176,69,1) 100%)",
                    borderRadius: "10px",
                },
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
                        borderRadius: "10px",
                    },
                }).showToast()
            </script>
        @endforeach
    @endif

    <section id="n-basket">
        <div class="n-container">
            <div class="n-basket">
                <div class="n-basket-left">
                    <ul class="n-basket-list">
                        @if (auth()->check())
                            @foreach ($baskets as $product)
                                {{-- @dd($product->productDetail->price) --}}
                                <li class="n-basket-list-item">
                                    <div class="n-main-basket-card">
                                        <div class="n-main-basket-card-img">
                                            {{-- @dd($product->productDetail->productImages) --}}
                                            @if (count($product->productDetail->productImages) > 0)
                                                <a
                                                    href="{{ route('product-detail', ['id' => $product->productDetail->product_id, 'colorId' => $product->productDetail->color_id, 'language' => app()->getLocale()]) }}">
                                                    <img src="{{ $product->productDetail->productImages[0]->photo }}"
                                                        alt="" />
                                                </a>
                                            @endif
                                        </div>
                                        <div class="n-main-basket-card-right">
                                            <div class="n-main-basket-card-right-info">
                                                <div class="n-main-basket-card-right-info-name">
                                                    <a
                                                        href="{{ route('product-detail', ['id' => $product->productDetail->product_id, 'colorId' => $product->productDetail->color_id, 'language' => app()->getLocale()]) }}">
                                                        {{ $product->productDetail->products->name }}
                                                    </a>
                                                </div>
                                                <div class="n-main-basket-card-right-info-size">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M12.25 5.25V1.75H8.75" stroke="#475569"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M1.75 8.75V12.25H5.25" stroke="#475569"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M12.25 1.75L7.875 6.125" stroke="#475569"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                        <path d="M6.125 7.875L1.75 12.25" stroke="#475569"
                                                            stroke-linecap="round" stroke-linejoin="round" />
                                                    </svg>
                                                    <div class="n-main-basket-card-right-info-sizename">
                                                        {{ $product->productDetail->productSize->name }}
                                                    </div>
                                                </div>
                                                <div class="product-foot-box">
                                                    <div class="product-foot-box-mobile-price">
                                                        <div class="product-foot-box-mobile-price-now">
                                                            ${{ ($product->productDetail->price * (100 - $product->productDetail->discount)) / 100 }}
                                                        </div>
                                                        @if ($product->productDetail->discount > 0)
                                                            <div class="product-foot-box-mobile-price-discount">
                                                                ${{ $product->productDetail->price }}
                                                            </div>
                                                        @endif

                                                    </div>
                                                    <div class="product-count">
                                                        <div class="product-count-minus">
                                                            <svg width="10" height="2" viewBox="0 0 10 2"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                                    d="M0 1C0 0.867392 0.0478894 0.740215 0.133133 0.646447C0.218377 0.552679 0.333993 0.5 0.454545 0.5H9.54545C9.66601 0.5 9.78162 0.552679 9.86687 0.646447C9.95211 0.740215 10 0.867392 10 1C10 1.13261 9.95211 1.25978 9.86687 1.35355C9.78162 1.44732 9.66601 1.5 9.54545 1.5H0.454545C0.333993 1.5 0.218377 1.44732 0.133133 1.35355C0.0478894 1.25978 0 1.13261 0 1Z"
                                                                    fill="#111827" />
                                                            </svg>
                                                        </div>
                                                        <input type="number" class="product-count-input"
                                                            name='product-count-input' value="{{ $product->quantity }}"
                                                            max="{{ $product->productDetail->quantity }}"
                                                            productId="{{ $product->productDetail->id }}" />

                                                        <div class="product-count-plus">
                                                            <svg width="10" height="10" viewBox="0 0 10 10"
                                                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                <path fill-rule="evenodd" clip-rule="evenodd"
                                                                    d="M5 0C5.12055 0 5.23617 0.0478894 5.32141 0.133133C5.40666 0.218377 5.45455 0.333993 5.45455 0.454545V4.54545H9.54545C9.66601 4.54545 9.78162 4.59334 9.86687 4.67859C9.95211 4.76383 10 4.87945 10 5C10 5.12055 9.95211 5.23617 9.86687 5.32141C9.78162 5.40666 9.66601 5.45455 9.54545 5.45455H5.45455V9.54545C5.45455 9.66601 5.40666 9.78162 5.32141 9.86687C5.23617 9.95211 5.12055 10 5 10C4.87945 10 4.76383 9.95211 4.67859 9.86687C4.59334 9.78162 4.54545 9.66601 4.54545 9.54545V5.45455H0.454545C0.333993 5.45455 0.218377 5.40666 0.133133 5.32141C0.0478894 5.23617 0 5.12055 0 5C0 4.87945 0.0478894 4.76383 0.133133 4.67859C0.218377 4.59334 0.333993 4.54545 0.454545 4.54545H4.54545V0.454545C4.54545 0.333993 4.59334 0.218377 4.67859 0.133133C4.76383 0.0478894 4.87945 0 5 0Z"
                                                                    fill="#111827" />
                                                            </svg>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="n-main-basket-card-right-info-price">
                                                <div class="n-main-basket-card-right-info-price-now"
                                                    price='{{ ($product->productDetail->price * (100 - $product->productDetail->discount)) / 100 }}'>
                                                    ${{ ($product->productDetail->price * (100 - $product->productDetail->discount)) / 100 }}
                                                </div>
                                                @if ($product->productDetail->discount > 0)
                                                    <div class="n-main-basket-card-right-info-price-discount">
                                                        ${{ $product->productDetail->price }}
                                                    </div>
                                                @endif
                                            </div>
                                            <a href="{{ route('basketDelete', [app()->getLocale(), $product->id]) }}"
                                                class="n-basket-list-item-delete">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 448 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                                                    <path
                                                        d="M135.2 17.7L128 32 32 32C14.3 32 0 46.3 0 64S14.3 96 32 96l384 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-96 0-7.2-14.3C307.4 6.8 296.3 0 284.2 0L163.8 0c-12.1 0-23.2 6.8-28.6 17.7zM416 128L32 128 53.2 467c1.6 25.3 22.6 45 47.9 45l245.8 0c25.3 0 46.3-19.7 47.9-45L416 128z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>

                                </li>
                            @endforeach
                        @endif





                    </ul>

                    @if (auth()->check() && count($baskets) < 1)
                        <div class="basketFree">
                            <div class="basketFreeIcon">

                                <?xml version="1.0" encoding="utf-8"?>

                                <!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools -->
                                <svg version="1.1" id="Icons" xmlns="http://www.w3.org/2000/svg"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" viewBox="0 0 32 32" xml:space="preserve"
                                    style="width: 80px;">
                                    <style type="text/css">
                                        .st0 {
                                            fill: none;
                                            stroke: #000000;
                                            stroke-width: 2;
                                            stroke-linecap: round;
                                            stroke-linejoin: round;
                                            stroke-miterlimit: 10;
                                        }

                                        .st1 {
                                            fill: none;
                                            stroke: #000000;
                                            stroke-width: 2;
                                            stroke-linecap: round;
                                            stroke-linejoin: round;
                                            stroke-miterlimit: 10;
                                            stroke-dasharray: 3;
                                        }

                                        .st2 {
                                            fill: none;
                                            stroke: #000000;
                                            stroke-width: 2;
                                            stroke-linejoin: round;
                                            stroke-miterlimit: 10;
                                        }

                                        .st3 {
                                            fill: none;
                                        }
                                    </style>
                                    <path class="st0"
                                        d="M3,14h8l3.4-7.9c0.3-0.7,1-1.1,1.8-1.1h7.1c0.7,0,1.2,0.8,0.9,1.4L21,14" />
                                    <line class="st0" x1="11" y1="14" x2="29" y2="14" />
                                    <path class="st0"
                                        d="M22.4,27H9.6c-1.5,0-2.7-1.1-3-2.5L5,14h22l-1.6,10.5C25.2,25.9,23.9,27,22.4,27z" />
                                    <line class="st0" x1="16" y1="17" x2="16" y2="23" />
                                    <line class="st0" x1="13" y1="20" x2="19" y2="20" />
                                    <rect x="-144" y="-72" class="st3" width="536" height="680" />
                                </svg>
                            </div>
                            <div class="basketFreeName">
                                There are no products in your cart.
                            </div>
                        </div>
                    @endif

                </div>
                <div class="n-basket-right">
                    <div class="mobile-confirm-block">
                        <div class="mobile-confirm-block-head">@lang('basket.ConfirmOrder')</div>
                        <div class="n-checkout-right-order-total n-mt24">
                            <div class="n-checkout-right-order-total-item">
                                <div class="n-checkout-right-order-total-item-left">
                                    @lang('basket.Subtotal')
                                </div>
                                <div class="n-checkout-right-order-total-item-right subtotal">
                                    <span>$</span><span>{{ $totalPrice }}</span>
                                </div>
                            </div>
                            <div class="n-checkout-right-order-total-item">
                                <div class="n-checkout-right-order-total-item-left">
                                    @lang('basket.Shipping')
                                </div>
                                <div class="n-checkout-right-order-total-item-right">
                                    $0
                                </div>
                            </div>
                            <div class="n-checkout-right-order-total-item">
                                <div class="n-checkout-right-order-total-item-left">
                                    @lang('basket.Tax')
                                </div>
                                <div class="n-checkout-right-order-total-item-right">
                                    $0
                                </div>
                            </div>

                            <div class="n-checkout-right-order-total-main-item n-mt24">
                                <div>@lang('basket.OrderTotal')</div>
                                <div class="orderTotal"><span>$</span><span>{{ $totalPrice }}</span></div>
                            </div>
                        </div>

                        <div class="n-checkout-right-order-button n-mt24">
                            <a href="{{ route('checkout', [app()->getLocale(), auth()->id()]) }}"
                                id="order-submit-button" class="order-submit-button">
                                @lang('basket.BasketButton')
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('custom-main-scripts')
    {{-- <script type="text/javascript" src="site/js/basket.js"></script> --}}

    <script>
        $(document).ready(function() {

            // counter product start
            var productCountMinus = $(".product-count-minus");

            productCountMinus.click(function() {
                let countInput = $(this).siblings("input");
                let count = parseInt(countInput.val()) || 0;
                var productId = parseInt(countInput.attr('productId'));


                // console.log('count : ' + count);
                // console.log('productId : ' + productId);
                if (count > 1) {
                    count--;
                    // countInput.val(count);
                    countInput.attr('value', count);
                    if (userCheck == 1) {
                        deleteBasket(productId, userId)
                    };
                }

                price();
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
                if (countMax <= count) {

                    Toastify({
                        text: 'Artıq məhsul əlavə etmək mümkün deyil',
                        duration: 2000,
                        style: {
                            background: "linear-gradient(90deg, rgba(131,58,180,1) 0%, rgba(253,29,29,1) 50%, rgba(252,176,69,1) 100%)",
                        },
                    }).showToast()

                    // console.log('countIDProduct : ' + userId + ' ' + productId);
                } else {
                    count++;
                    // countInput.val(count);
                    countInput.attr('value', count);

                    // console.log('countMax : ' + userId + ' ' + productId);
                    if (userCheck == 1) {
                        addBasket(productId, userId)
                    };
                }

                price();

            });

            // counter product end

            //  price
            function price() {
                let priceArr = $('.n-main-basket-card-right-info-price-now');
                let countArr = $('.product-count-input');
                let total = 0;

                let subtotal = $('.subtotal span').eq(1);
                let orderTotal = $('.orderTotal span').eq(1);

                if (priceArr.length > 0 && countArr.length > 0) {

                    for (let index = 0; index < priceArr.length; index++) {
                        for (let index2 = 0; index2 < countArr.length; index2++) {

                            if (index == index2) {
                                total += parseInt(priceArr[index].getAttribute('price')) * parseInt(countArr[index]
                                    .getAttribute('value'));
                            }
                        }
                    }
                }

                subtotal.text(total);
                orderTotal.text(total);
            }
        });
    </script>
@endpush
