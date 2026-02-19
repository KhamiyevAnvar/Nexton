@extends('site.core.layout')

@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/css/checkout.css') }}" />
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


    <section id="n-checkout">
        <div class="n-container">
            <div class="n-checkout-head">
                <div class="n-checkout-head-name">@lang('basket.Checkout')</div>
                <ol class="n-checkout-head-breadcump-list">
                    <li><a href="#">@lang('basket.Homepage')</a></li>
                    <li><a href="#">@lang('basket.Checkout')</a></li>
                </ol>
            </div>
            <form action="{{ route('checkoutOrder', ['language' => app()->getLocale(), 'id' => auth()->id()]) }}"
                method="get" class="n-checkout">
                @csrf
                <div class="n-checkout-left">
                    <div class="n-checkout-left-head">
                        Shipping details
                    </div>
                    <div class="n-checkout-contact">
                        <div class="n-checkout-contact-head">
                            <div class="n-checkout-contact-head-img">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M12.1198 12.78C12.0498 12.77 11.9598 12.77 11.8798 12.78C10.1198 12.72 8.71973 11.28 8.71973 9.50998C8.71973 7.69998 10.1798 6.22998 11.9998 6.22998C13.8098 6.22998 15.2798 7.69998 15.2798 9.50998C15.2698 11.28 13.8798 12.72 12.1198 12.78Z"
                                        stroke="#334155" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M18.7398 19.3801C16.9598 21.0101 14.5998 22.0001 11.9998 22.0001C9.39977 22.0001 7.03977 21.0101 5.25977 19.3801C5.35977 18.4401 5.95977 17.5201 7.02977 16.8001C9.76977 14.9801 14.2498 14.9801 16.9698 16.8001C18.0398 17.5201 18.6398 18.4401 18.7398 19.3801Z"
                                        stroke="#334155" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z"
                                        stroke="#334155" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="n-checkout-contact-head-content">
                                CONTACT INFO
                            </div>
                        </div>
                        <div class="n-row n-checkout-contact-body ">
                            <div class="n-col-sm-6">
                                <div class="checkout-form-item">
                                    <div class="checkout-form-item-head">Your phone number</div>
                                    <div class="main-input-design {{ $errors->first('phone') ? 'main-input-error' : '' }}">
                                        <input type="text" placeholder="" name="phone"
                                            value="{{ old('phone') ? old('phone') : '+994' . $user->phone }}">
                                    </div>
                                </div>
                            </div>
                            <div class="n-col-sm-6">
                                <div class="checkout-form-item n-mt24-mobile">
                                    <div class="checkout-form-item-head">Email address</div>
                                    <div class="main-input-design {{ $errors->first('email') ? 'main-input-error' : '' }}">
                                        <input type="email" name="email" placeholder=""
                                            value="{{ old('email') ? old('email') : $user->email }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="n-checkout-shipping">
                        <div class="n-checkout-shipping-head">
                            <div class="n-checkout-shipping-head-img">
                                <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12.1401 15.2701V13.31C12.1401 10.79 14.1801 8.74005 16.7101 8.74005H18.6701"
                                        stroke="#4B5563" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path
                                        d="M5.62012 8.75006H7.58014C10.1001 8.75006 12.1501 10.79 12.1501 13.32V13.9701V17.45"
                                        stroke="#4B5563" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M7.14032 6.95001L5.34033 8.75001L7.14032 10.55" stroke="#4B5563"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M16.8599 6.95001L18.6599 8.75001L16.8599 10.55" stroke="#4B5563"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path
                                        d="M9 22.2H15C20 22.2 22 20.2 22 15.2V9.20001C22 4.20001 20 2.20001 15 2.20001H9C4 2.20001 2 4.20001 2 9.20001V15.2C2 20.2 4 22.2 9 22.2Z"
                                        stroke="#4B5563" stroke-width="1.5" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </div>
                            <div class="n-checkout-shipping-head-content">
                                SHIPPING ADDRESS
                            </div>
                        </div>
                        <div class=" n-checkout-shipping-body ">
                            <div class="n-row">
                                <div class="n-col-6">
                                    <div class="checkout-form-item">
                                        <div class="checkout-form-item-head">First name</div>
                                        <div
                                            class="main-input-design {{ $errors->first('firstname') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="firstname"
                                                value="{{ old('firstname') ? old('firstname') : $user->firstname }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="n-col-6">
                                    <div class="checkout-form-item ">
                                        <div class="checkout-form-item-head">Last name</div>
                                        <div
                                            class="main-input-design {{ $errors->first('lastname') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="lastname"
                                                value="{{ old('lastname') ? old('lastname') : $user->lastname }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="n-row n-mt24">
                                <div class="n-col-sm-9">
                                    <div class="checkout-form-item">
                                        <div class="checkout-form-item-head">Address line 1</div>
                                        <div
                                            class="main-input-design {{ $errors->first('addressFirst') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="addressFirst"
                                                value="{{ old('addressFirst') ? old('addressFirst') : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="n-col-sm-3">
                                    <div class="checkout-form-item n-mt24-mobile">
                                        <div class="checkout-form-item-head">Apt, Suite</div>
                                        <div
                                            class="main-input-design {{ $errors->first('apt') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="apt"
                                                value="{{ old('apt') ? old('apt') : '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="n-row n-mt24">
                                <div class="n-col-12">
                                    <div class="checkout-form-item">
                                        <div class="checkout-form-item-head">Address line 2</div>
                                        <div class="main-input-design">
                                            <input type="text" placeholder="" name="addressSecond"
                                                value="{{ old('addressSecond') ? old('addressSecond') : '' }}">
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="n-row n-mt24">
                                <div class="n-col-6">
                                    <div class="checkout-form-item">
                                        <div class="checkout-form-item-head">City</div>
                                        <div
                                            class="main-input-design {{ $errors->first('city') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="city"
                                                value="{{ old('city') ? old('city') : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="n-col-6">
                                    <div class="checkout-form-item">
                                        <div class="checkout-form-item-head">Country</div>
                                        <div
                                            class="main-input-design {{ $errors->first('country') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="country"
                                                value="{{ old('country') ? old('country') : '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="n-row n-mt24">
                                <div class="n-col-6">
                                    <div class="checkout-form-item">
                                        <div class="checkout-form-item-head ">
                                            State/Province</div>
                                        <div
                                            class="main-input-design {{ $errors->first('state') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="state"
                                                value="{{ old('state') ? old('state') : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <div class="n-col-6">
                                    <div class="checkout-form-item">
                                        <div class="checkout-form-item-head">Postal code</div>
                                        <div
                                            class="main-input-design {{ $errors->first('postalCode') ? 'main-input-error' : '' }}">
                                            <input type="text" placeholder="" name="postalCode"
                                                value="{{ old('postalCode') ? old('postalCode') : '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mobile-confirm-block">
                        <div class="mobile-confirm-block-head">
                            @lang('basket.ConfirmOrder')
                        </div>
                        <div class="n-checkout-right-order-total n-mt24">
                            <div class="n-checkout-right-order-total-item">
                                <div class="n-checkout-right-order-total-item-left">@lang('basket.Subtotal')</div>
                                <div class="n-checkout-right-order-total-item-right">
                                    ${{ $products->sum(function ($item) {
                                        return $item->quantity * (($item->productDetail->price * (100 - $item->productDetail->discount)) / 100);
                                    }) }}
                                </div>
                            </div>
                            <div class="n-checkout-right-order-total-item">
                                <div class="n-checkout-right-order-total-item-left"> @lang('basket.Shipping')</div>
                                <div class="n-checkout-right-order-total-item-right">$0</div>
                            </div>
                            <div class="n-checkout-right-order-total-item">
                                <div class="n-checkout-right-order-total-item-left"> @lang('basket.Tax')</div>
                                <div class="n-checkout-right-order-total-item-right">$0</div>
                            </div>

                            <div class="n-checkout-right-order-total-main-item ">
                                <div> @lang('basket.OrderTotal')</div>
                                <div>
                                    ${{ $products->sum(function ($item) {
                                        return $item->quantity * (($item->productDetail->price * (100 - $item->productDetail->discount)) / 100);
                                    }) }}
                                </div>
                            </div>
                        </div>

                        <div class="n-checkout-right-order-button n-mt24">
                            <button type="submit" id="order-submit-button" class="order-submit-button">
                                @lang('basket.CheckoutButton')</button>
                        </div>
                    </div>
                </div>

                <div class="n-checkout-right">
                    <div class="n-checkout-right-head">
                        @lang('basket.OrderSummary')
                    </div>
                    <ul class="n-checkout-right-list ">
                        @foreach ($products as $product)
                            <li class="n-checkout-right-list-item n-mt24">
                                <div class="n-main-basket-card">
                                    <div class="n-main-basket-card-img">
                                        <a
                                            href="{{ route('product-detail', ['id' => $product->productDetail->product_id, 'colorId' => $product->productDetail->color_id, 'language' => app()->getLocale()]) }}">
                                            {{-- @dd($product->productDetail->productImages); --}}
                                            @if (count($product->productDetail->productImages) > 0)
                                                {{-- && Storage::disk('public')->exists($product->productDetail->productImages[0]->photo) --}}
                                                <img src="{{ $product->productDetail->productImages[0]->photo }}"
                                                    alt="">
                                            @else
                                                <img src="{{ asset('site/img/emptyimage.png') }}" alt="">
                                            @endif

                                        </a>
                                    </div>
                                    <div class="n-main-basket-card-right">
                                        <div class="n-main-basket-card-right-info">
                                            <div class="n-main-basket-card-right-info-name">
                                                {{ $product->productDetail->products->name }}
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
                                                    {{ $product->productDetail->productSize->name }}</div>
                                            </div>
                                            <div class="product-foot-box">
                                                <div class="product-foot-box-mobile-price">
                                                    <div class="product-foot-box-mobile-price-now">
                                                        ${{ $product->quantity * (($product->productDetail->price * (100 - $product->productDetail->discount)) / 100) }}
                                                    </div>
                                                    @if ($product->productDetail->discount != 0)
                                                        <div class="product-foot-box-mobile-price-discount">
                                                            ${{ $product->quantity * $product->productDetail->price }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="product-foot-box-quantity">
                                                    <div class="product-foot-box-quantity-name">Quantity </div>
                                                    <div class="product-foot-box-quantity-count">
                                                        {{ $product->quantity }} pcs
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="n-main-basket-card-right-info-price">
                                            <div class="n-main-basket-card-right-info-price-now">
                                                ${{ $product->quantity * (($product->productDetail->price * (100 - $product->productDetail->discount)) / 100) }}
                                            </div>
                                            @if ($product->productDetail->discount != 0)
                                                <div class="n-main-basket-card-right-info-price-discount">
                                                    ${{ $product->quantity * $product->productDetail->price }}</div>
                                            @endif
                                        </div>

                                    </div>

                                </div>
                            </li>
                        @endforeach

                    </ul>
                    <div class="n-checkout-right-order-total n-mt24">
                        <div class="n-checkout-right-order-total-item">
                            <div class="n-checkout-right-order-total-item-left">@lang('basket.Subtotal')</div>
                            <div class="n-checkout-right-order-total-item-right">
                                ${{ $products->sum(function ($item) {
                                    return $item->quantity * (($item->productDetail->price * (100 - $item->productDetail->discount)) / 100);
                                }) }}
                            </div>
                        </div>
                        <div class="n-checkout-right-order-total-item">
                            <div class="n-checkout-right-order-total-item-left">@lang('basket.Shipping')</div>
                            <div class="n-checkout-right-order-total-item-right">$0</div>
                        </div>
                        <div class="n-checkout-right-order-total-item">
                            <div class="n-checkout-right-order-total-item-left"> @lang('basket.Tax')</div>
                            <div class="n-checkout-right-order-total-item-right">$0</div>
                        </div>

                        <div class="n-checkout-right-order-total-main-item n-mt24">
                            <div>@lang('basket.OrderTotal')</div>
                            <div>
                                ${{ $products->sum(function ($item) {
                                    return $item->quantity * (($item->productDetail->price * (100 - $item->productDetail->discount)) / 100);
                                }) }}
                            </div>
                        </div>
                    </div>

                    <div class="n-checkout-right-order-button n-mt24">
                        <button type="submit" id="order-submit-button" class="order-submit-button">
                            @lang('basket.CheckoutButton')
                        </button>
                    </div>
                </div>

            </form>
        </div>
        </div>
    </section>


@endsection

@push('custom-main-scripts')
    {{-- <script type="text/javascript" src="{{ asset('site/fancybox/fancybox.js') }}"></script> --}}

    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css" />
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script> --}}

    {{-- <script type="text/javascript" src="{{ asset('site/js/product_details.js') }}"></script> --}}
@endpush
