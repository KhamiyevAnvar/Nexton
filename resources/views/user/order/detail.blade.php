@extends('site.core.layout')

@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('site/css/user/user_orders.css') }}" />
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


    <div id="profile">
        <div class="n-container">
            <div class="profile">

                @include('user.core.sidebar')
                <div class="profile-right">
                    <div class="order-block">
                        <ul class="order-list">
                            @foreach ($orderItems as $orderItem)
                                <li class="order-list-item-detail">
                                    <div class="n-main-basket-card">
                                        <div class="n-main-basket-card-img">
                                            <a
                                                href="{{ route('product-detail', ['language' => app()->getLocale(), 'id' => $orderItem->productDetails->product_id, 'colorId' => $orderItem->productDetails->color_id]) }}">

                                                @if (count($orderItem->productDetails->productImages) > 0)
                                                    {{-- &&   Storage::disk('public')->exists($orderItem->productDetails->productImages[0]->photo) --}}

                                                    <img src="{{ $orderItem->productDetails->productImages[0]->photo }}"
                                                        alt="" />
                                                @endif
                                            </a>

                                        </div>
                                        <div class="n-main-basket-card-right">
                                            <div class="n-main-basket-card-right-info">
                                                <div class="n-main-basket-card-right-info-name">
                                                    {{-- <a
                                                        href="{{ route('product-detail', [app()->getLocale(), $orderItem->productDetails->product_id, $orderItem->productDetails->color_id]) }}"> --}}
                                                    {{ $orderItem->productDetails->products->name }}
                                                    {{-- </a> --}}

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
                                                        {{ $orderItem->productDetails->productSize->name }}
                                                    </div>
                                                </div>
                                                <div class="product-foot-box">
                                                    <div class="product-foot-box-mobile-price">
                                                        <div class="product-foot-box-mobile-price-now">
                                                            {{-- ${{ $product->productDetail->price }}.99 --}}
                                                        </div>
                                                        <div class="product-foot-box-mobile-price-discount">
                                                            {{-- ${{ $product->productDetail->price - 100 }}.99 --}}
                                                        </div>
                                                    </div>
                                                    <div class="product-count">
                                                        <span>Quantity :</span>
                                                        <span>{{ $orderItem->quantity }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="n-main-basket-card-right-info-price">
                                                <div class="n-main-basket-card-right-info-price-now">
                                                    ${{ $orderItem->productDetails->price * $orderItem->quantity }}
                                                </div>
                                                {{-- <div class="n-main-basket-card-right-info-price-discount">
                                                    ${{ $orderItem->productDetails->price }}.99
                                                </div> --}}
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <div class="totalPrice">
                            <span class="totalPriceName">Total :</span>
                            <span class="totalPriceCount">${{ $totalPrice }} </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('custom-main-scripts')
    {{-- <script type="text/javascript" src="{{ asset('site/fancybox/fancybox.js') }}"></script> --}}

    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script> --}}

    {{-- <script type="text/javascript" src="{{ asset('site/js/product_details.js') }}"></script> --}}
@endpush
