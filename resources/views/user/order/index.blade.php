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
                {{-- <div class="profile-left">
                    <div class="user-nav">
                        <div class="user-nav-head">
                            <div class="user-nav-head-left">
                                <img src="/img/about1.jpg" alt="user">
                            </div>
                            <div class="user-nav-head-right">
                                <div class="user-nav-name">
                                    Robert Fox
                                </div>
                            </div>
                        </div>
                        <ul class="user-nav-list">
                            <li class="user-nav-list-item ">
                                <a href="user_info.html">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z" />
                                    </svg>
                                    <div class="user-nav-list-item-text">Personal Information</div>
                                </a>
                            </li>
                            <li class="user-nav-list-item active ">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M234.5 5.7c13.9-5 29.1-5 43.1 0l192 68.6C495 83.4 512 107.5 512 134.6l0 242.9c0 27-17 51.2-42.5 60.3l-192 68.6c-13.9 5-29.1 5-43.1 0l-192-68.6C17 428.6 0 404.5 0 377.4L0 134.6c0-27 17-51.2 42.5-60.3l192-68.6zM256 66L82.3 128 256 190l173.7-62L256 66zm32 368.6l160-57.1 0-188L288 246.6l0 188z" />
                                    </svg>

                                    <div class="user-nav-list-item-text"> My Orders</div>
                                </a>
                            </li>
                            <li class="user-nav-list-item  ">
                                <a href="user_address.html">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path
                                            d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z" />
                                    </svg>

                                    <div class="user-nav-list-item-text"> Manage Addresses</div>
                                </a>
                            </li>
                            <li class="user-nav-list-item ">
                                <a href="user_cards.html">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 576 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M64 32C28.7 32 0 60.7 0 96l0 32 576 0 0-32c0-35.3-28.7-64-64-64L64 32zM576 224L0 224 0 416c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-192zM112 352l64 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-64 0c-8.8 0-16-7.2-16-16s7.2-16 16-16zm112 16c0-8.8 7.2-16 16-16l128 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-128 0c-8.8 0-16-7.2-16-16z" />
                                    </svg>


                                    <div class="user-nav-list-item-text"> Saved Cards</div>
                                </a>
                            </li>
                            <li class="user-nav-list-item ">
                                <a href="user_notification.html">
                                    <svg class="svg-alert2" xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"><!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M224 0c-17.7 0-32 14.3-32 32l0 19.2C119 66 64 130.6 64 208l0 18.8c0 47-17.3 92.4-48.5 127.6l-7.4 8.3c-8.4 9.4-10.4 22.9-5.3 34.4S19.4 416 32 416l384 0c12.6 0 24-7.4 29.2-18.9s3.1-25-5.3-34.4l-7.4-8.3C401.3 319.2 384 273.9 384 226.8l0-18.8c0-77.4-55-142-128-156.8L256 32c0-17.7-14.3-32-32-32zm45.3 493.3c12-12 18.7-28.3 18.7-45.3l-64 0-64 0c0 17 6.7 33.3 18.7 45.3s28.3 18.7 45.3 18.7s33.3-6.7 45.3-18.7z" />
                                    </svg>

                                    <div class="user-nav-list-item-text"> Notifications</div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div> --}}
                @include('user.core.sidebar')
                <div class="profile-right">
                    <div class="order-block">
                        <ul class="order-list">
                            @if (count($orders) > 0)
                                @foreach ($orders as $order)
                                    <li class="order-list-item">
                                        <a href="{{ route('user.order.detail', ['id' => $order->id, 'language' => app()->getLocale()]) }}"
                                            class="order-list-item-link">
                                            <div class="order-list-item-head">
                                                <div class="order-list-item-head-status {{ $order->statusName }}">
                                                    {{ $order->statusName }}
                                                </div>
                                                <div class="order-list-item-head-date">
                                                    {{ $order->orderDate }}</div>
                                            </div>
                                            <div class="order-list-item-body">
                                                <div class="order-list-item-body-id">
                                                    Order id : {{ $order->id }}
                                                </div>
                                                <div class="order-list-item-body-name">
                                                    <span class="main">
                                                        {{ $order->productName }}
                                                    </span>
                                                    @if (count($order->orderItem) > 1)
                                                        <span class="more">and {{ count($order->orderItem) - 1 }} more
                                                            item</span>
                                                    @endif


                                                </div>
                                                <span></span>
                                                <div class="order-list-item-body-price">
                                                    $ {{ $order->totalPrice }}
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                @endforeach
                            @else
                                <div style="text-align: center; margin-top:15%;font-weight:700;font-size:18px;">
                                    <div>

                                        <?xml version="1.0" encoding="utf-8"?><!-- Uploaded to: SVG Repo, www.svgrepo.com, Generator: SVG Repo Mixer Tools -->
                                        <svg width="80px" height="80px" viewBox="0 0 24 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <rect x="5" y="4" width="14" height="17" rx="2"
                                                stroke="#222222" />
                                            <path d="M9 9H15" stroke="#222222" stroke-linecap="round" />
                                            <path d="M9 13H15" stroke="#222222" stroke-linecap="round" />
                                            <path d="M9 17H13" stroke="#222222" stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <div style="margin-top: 15px">
                                        @lang('userInfo.DontHaveOrder')
                                    </div>
                                </div>
                            @endif
                        </ul>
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
