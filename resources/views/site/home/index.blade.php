@extends('site.core.layout')

@push('custom-main-css')
    <link rel="stylesheet" href="site/css/style.css" />
@endpush


@section('content')
    {{-- @php
    gorilla test
        $n = 3;
        $list = [1, 2, 3];

        function calculate($n, $list)
        {
            $subtrx = $list[0] - $list[1];
            $sum = $subtrx + $list[2];
 
            if ($n == 3 && $sum % 2 == 0) {
                return $sum * 2;
            } elseif ($n == 2 && $sum % 3 == 0) {
                return $sum * 3;
            } elseif ($n == 6 && $sum % 6 == 0) {
                return $sum;
            }
        }

        echo calculate($n, $list);
    @endphp --}}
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

    <section id="n-cover">
        <div class="cover-carousel">
            <div class="cover-item">
                <img src="{{ asset('site/img/clock4.jpg') }}" alt="" />
                <div class="n-cover-pos">
                    <div class="n-container">
                        <div class="n-cover-pos-block">
                            <div class="n-cover-start-text">
                                {{-- {{ $tr->translate('Starting from:') }}  --}}
                                @if (app()->getLocale() == 'en')
                                    @lang('home.coverstart'): $49.99
                                @else
                                    $49.99 @lang('home.coverstart')
                                @endif
                            </div>
                            <h1 class="n-cover-h1">
                                @lang('home.cover1')

                                {{-- {{ $tr->translate('Exclusive collection       for everyone') }} --}}


                            </h1>
                            <a href="{{ route('products', app()->getLocale()) }}" class="main-button-design">
                                <span>@lang('home.explore')</span>

                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9.58332 17.5C13.9556 17.5 17.5 13.9556 17.5 9.58332C17.5 5.21106 13.9556 1.66666 9.58332 1.66666C5.21106 1.66666 1.66666 5.21106 1.66666 9.58332C1.66666 13.9556 5.21106 17.5 9.58332 17.5Z"
                                        stroke="#F8FAFC" stroke-width="1.25" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M18.3333 18.3333L16.6667 16.6667" stroke="#F8FAFC" stroke-width="1.25"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cover-item">
                <img src="{{ asset('site/img/clock5.jpg') }}" alt="" />
                <div class="n-cover-pos">
                    <div class="n-container">
                        <div class="n-cover-pos-block">
                            <div class="n-cover-start-text">
                                @if (app()->getLocale() == 'en')
                                    @lang('home.coverstart'): $89.99
                                @else
                                    $89.99 @lang('home.coverstart')
                                @endif
                            </div>
                            <h1 class="n-cover-h1">
                                @lang('home.cover2')
                            </h1>
                            <a href="{{ route('products', app()->getLocale()) }}" class="main-button-design">
                                <span>@lang('home.explore')</span>

                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9.58332 17.5C13.9556 17.5 17.5 13.9556 17.5 9.58332C17.5 5.21106 13.9556 1.66666 9.58332 1.66666C5.21106 1.66666 1.66666 5.21106 1.66666 9.58332C1.66666 13.9556 5.21106 17.5 9.58332 17.5Z"
                                        stroke="#F8FAFC" stroke-width="1.25" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M18.3333 18.3333L16.6667 16.6667" stroke="#F8FAFC" stroke-width="1.25"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cover-item">
                <img src="{{ asset('site/img/clock1.jpg') }}" alt="" />
                <div class="n-cover-pos">
                    <div class="n-container">
                        <div class="n-cover-pos-block">
                            <div class="n-cover-start-text">
                                @if (app()->getLocale() == 'en')
                                    @lang('home.coverstart'): $99.99
                                @else
                                    $99.99 @lang('home.coverstart')
                                @endif
                            </div>
                            <h1 class="n-cover-h1">
                                @lang('home.cover3')
                            </h1>
                            <a href="{{ route('products', app()->getLocale()) }}" class="main-button-design">
                                <span>@lang('home.explore')</span>

                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M9.58332 17.5C13.9556 17.5 17.5 13.9556 17.5 9.58332C17.5 5.21106 13.9556 1.66666 9.58332 1.66666C5.21106 1.66666 1.66666 5.21106 1.66666 9.58332C1.66666 13.9556 5.21106 17.5 9.58332 17.5Z"
                                        stroke="#F8FAFC" stroke-width="1.25" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                    <path d="M18.3333 18.3333L16.6667 16.6667" stroke="#F8FAFC" stroke-width="1.25"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="brand-info">
        <div class="n-container" data-aos="fade-up" data-aos-duration="1000">
            <div class="brand-info-head">Nexton® always with you</div>
            <div class="brand-info-block">
                <div class="brand-info">
                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12 14.222H13C14.1 14.222 15 13.322 15 12.222V2.22205H6C4.5 2.22205 3.19001 3.05204 2.51001 4.27204"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M2 17.222C2 18.882 3.34 20.222 5 20.222H6C6 19.122 6.9 18.222 8 18.222C9.1 18.222 10 19.122 10 20.222H14C14 19.122 14.9 18.222 16 18.222C17.1 18.222 18 19.122 18 20.222H19C20.66 20.222 22 18.882 22 17.222V14.222H19C18.45 14.222 18 13.772 18 13.222V10.222C18 9.67205 18.45 9.22205 19 9.22205H20.29L18.58 6.23206C18.22 5.61206 17.56 5.22205 16.84 5.22205H15V12.222C15 13.322 14.1 14.222 13 14.222H12"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M8 22.222C9.10457 22.222 10 21.3266 10 20.222C10 19.1174 9.10457 18.222 8 18.222C6.89543 18.222 6 19.1174 6 20.222C6 21.3266 6.89543 22.222 8 22.222Z"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M16 22.222C17.1046 22.222 18 21.3266 18 20.222C18 19.1174 17.1046 18.222 16 18.222C14.8954 18.222 14 19.1174 14 20.222C14 21.3266 14.8954 22.222 16 22.222Z"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path
                            d="M22 12.222V14.222H19C18.45 14.222 18 13.772 18 13.222V10.222C18 9.67205 18.45 9.22205 19 9.22205H20.29L22 12.222Z"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M2 8.22205H8" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M2 11.222H6" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M2 14.222H4" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>

                    <div class="brand-info-right">
                        <div class="brand-info-right-head">Free shipping</div>
                        <span class="brand-info-right-bottom">On orders over $50.00</span>
                    </div>
                </div>
                <div class="brand-info">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path d="M22.25 15.222C22.25 19.092 19.12 22.222 15.25 22.222L16.3 20.472" stroke="#111827"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M2.25 9.22205C2.25 5.35205 5.38 2.22205 9.25 2.22205L8.2 3.97205" stroke="#111827"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M13.95 4.672L17.9299 6.97199L21.8699 4.68201" stroke="#111827" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M17.9299 11.042V6.96204" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M16.99 2.43205L14.59 3.76201C14.05 4.06201 13.6 4.822 13.6 5.442V7.98204C13.6 8.60204 14.04 9.36203 14.59 9.66203L16.99 10.992C17.5 11.282 18.34 11.282 18.86 10.992L21.26 9.66203C21.8 9.36203 22.25 8.60204 22.25 7.98204V5.442C22.25 4.822 21.81 4.06201 21.26 3.76201L18.86 2.43205C18.35 2.15205 17.51 2.15205 16.99 2.43205Z"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M2.59998 15.6721L6.56998 17.972L10.52 15.6821" stroke="#111827" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6.56995 22.042V17.962" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M5.64 13.432L3.24001 14.762C2.70001 15.062 2.25 15.8219 2.25 16.4419V18.982C2.25 19.602 2.69001 20.362 3.24001 20.662L5.64 21.992C6.15 22.282 6.98999 22.282 7.50999 21.992L9.91 20.662C10.45 20.362 10.9 19.602 10.9 18.982V16.4419C10.9 15.8219 10.46 15.062 9.91 14.762L7.50999 13.432C6.98999 13.152 6.15 13.152 5.64 13.432Z"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="brand-info-right">
                        <div class="brand-info-right-head">Very easy to return</div>
                        <span class="brand-info-right-bottom">Just phone number</span>
                    </div>
                </div>
                <div class="brand-info">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M12.5 22.222C18.0228 22.222 22.5 17.7448 22.5 12.222C22.5 6.6992 18.0228 2.22205 12.5 2.22205C6.97715 2.22205 2.5 6.6992 2.5 12.222C2.5 17.7448 6.97715 22.222 12.5 22.222Z"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M8.49998 3.22205H9.49998C7.54998 9.06205 7.54998 15.382 9.49998 21.222H8.49998"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M15.5 3.22205C17.45 9.06205 17.45 15.382 15.5 21.222" stroke="#111827" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M3.5 16.222V15.222C9.34 17.172 15.66 17.172 21.5 15.222V16.222" stroke="#111827"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M3.5 9.22214C9.34 7.27214 15.66 7.27214 21.5 9.22214" stroke="#111827" stroke-width="1.5"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>

                    <div class="brand-info-right">
                        <div class="brand-info-right-head">Worldwide delivery</div>
                        <span class="brand-info-right-bottom">Fast delivery worldwide</span>
                    </div>
                </div>
                <div class="brand-info">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M10.25 13.972C10.25 14.942 11 15.722 11.92 15.722H13.8C14.6 15.722 15.25 15.042 15.25 14.192C15.25 13.282 14.85 12.952 14.26 12.742L11.25 11.692C10.66 11.482 10.26 11.162 10.26 10.242C10.26 9.40204 10.91 8.71204 11.71 8.71204H13.59C14.51 8.71204 15.26 9.49204 15.26 10.462"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M12.75 7.72205V16.722" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path
                            d="M22.75 12.222C22.75 17.742 18.27 22.222 12.75 22.222C7.23 22.222 2.75 17.742 2.75 12.222C2.75 6.70205 7.23 2.22205 12.75 2.22205"
                            stroke="#111827" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M17.75 3.22205V7.22205H21.75" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M22.75 2.22205L17.75 7.22205" stroke="#111827" stroke-width="1.5" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>

                    <div class="brand-info-right">
                        <div class="brand-info-right-head">Refunds policy</div>
                        <span class="brand-info-right-bottom">60 days return
                            {{-- for any reason --}}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="collection" data-aos="fade-up" data-aos-duration="1000">
        <div class="main-head-design n-container">
            <span class="main-head-design-first">@lang('home.ExploringOne')</span>
            <span class="main-head-design-second">@lang('home.ExploringTwo')</span>
        </div>
        <div class="collection">
            <div class="n-container">
                <div class="collection-carousel">
                    <div class="collection-block">
                        <div class="collection-item">
                            <div class="collection-item-left">
                                <h4>For Men's</h4>
                                <span>Starting at $24</span>
                            </div>
                            <a href="{{ route('products', app()->getLocale()) }}" class="collection-item-right">
                                <span>Shop Now</span>
                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_298_10808)">
                                        <path
                                            d="M12.6807 8.33205L8.90872 4.41205C8.81282 4.30539 8.69028 4.25205 8.54111 4.25205C8.39193 4.25205 8.26939 4.30272 8.17349 4.40405C8.07759 4.50539 8.02964 4.62805 8.02964 4.77205C8.02964 4.91605 8.07759 5.04139 8.17349 5.14805L11.0984 8.18805H0.853197C0.714677 8.18805 0.594803 8.23872 0.493576 8.34005C0.392349 8.44139 0.341736 8.56405 0.341736 8.70805C0.341736 8.85205 0.392349 8.97739 0.493576 9.08405C0.594803 9.19072 0.714677 9.24405 0.853197 9.24405H11.0984L8.17349 12.2681C8.07759 12.3747 8.02964 12.5001 8.02964 12.6441C8.02964 12.7881 8.08026 12.9134 8.18148 13.0201C8.28271 13.1267 8.40258 13.1801 8.54111 13.1801C8.67963 13.1801 8.80216 13.1267 8.90872 13.0201L12.6807 9.08405C12.7873 8.97739 12.8406 8.85739 12.8406 8.72405C12.8406 8.59072 12.7873 8.46005 12.6807 8.33205Z"
                                            fill="#4B5563" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_298_10808">
                                            <rect width="16" height="16" fill="white"
                                                transform="matrix(1 0 0 -1 0.333313 16.4441)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="collection-block">
                        <div class="collection-item">
                            <div class="collection-item-left">
                                <h4>For Women's</h4>
                                <span>Starting at $28</span>
                            </div>
                            <a href="{{ route('products', app()->getLocale()) }}" class="collection-item-right">
                                <span>Shop Now</span>
                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_298_10808)">
                                        <path
                                            d="M12.6807 8.33205L8.90872 4.41205C8.81282 4.30539 8.69028 4.25205 8.54111 4.25205C8.39193 4.25205 8.26939 4.30272 8.17349 4.40405C8.07759 4.50539 8.02964 4.62805 8.02964 4.77205C8.02964 4.91605 8.07759 5.04139 8.17349 5.14805L11.0984 8.18805H0.853197C0.714677 8.18805 0.594803 8.23872 0.493576 8.34005C0.392349 8.44139 0.341736 8.56405 0.341736 8.70805C0.341736 8.85205 0.392349 8.97739 0.493576 9.08405C0.594803 9.19072 0.714677 9.24405 0.853197 9.24405H11.0984L8.17349 12.2681C8.07759 12.3747 8.02964 12.5001 8.02964 12.6441C8.02964 12.7881 8.08026 12.9134 8.18148 13.0201C8.28271 13.1267 8.40258 13.1801 8.54111 13.1801C8.67963 13.1801 8.80216 13.1267 8.90872 13.0201L12.6807 9.08405C12.7873 8.97739 12.8406 8.85739 12.8406 8.72405C12.8406 8.59072 12.7873 8.46005 12.6807 8.33205Z"
                                            fill="#4B5563" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_298_10808">
                                            <rect width="16" height="16" fill="white"
                                                transform="matrix(1 0 0 -1 0.333313 16.4441)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="collection-block">
                        <div class="collection-item">
                            <div class="collection-item-left">
                                <h4>For Kid's</h4>
                                <span>Starting at $14</span>
                            </div>
                            <a href="{{ route('products', app()->getLocale()) }}" class="collection-item-right">
                                <span>Shop Now</span>
                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_298_10808)">
                                        <path
                                            d="M12.6807 8.33205L8.90872 4.41205C8.81282 4.30539 8.69028 4.25205 8.54111 4.25205C8.39193 4.25205 8.26939 4.30272 8.17349 4.40405C8.07759 4.50539 8.02964 4.62805 8.02964 4.77205C8.02964 4.91605 8.07759 5.04139 8.17349 5.14805L11.0984 8.18805H0.853197C0.714677 8.18805 0.594803 8.23872 0.493576 8.34005C0.392349 8.44139 0.341736 8.56405 0.341736 8.70805C0.341736 8.85205 0.392349 8.97739 0.493576 9.08405C0.594803 9.19072 0.714677 9.24405 0.853197 9.24405H11.0984L8.17349 12.2681C8.07759 12.3747 8.02964 12.5001 8.02964 12.6441C8.02964 12.7881 8.08026 12.9134 8.18148 13.0201C8.28271 13.1267 8.40258 13.1801 8.54111 13.1801C8.67963 13.1801 8.80216 13.1267 8.90872 13.0201L12.6807 9.08405C12.7873 8.97739 12.8406 8.85739 12.8406 8.72405C12.8406 8.59072 12.7873 8.46005 12.6807 8.33205Z"
                                            fill="#4B5563" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_298_10808">
                                            <rect width="16" height="16" fill="white"
                                                transform="matrix(1 0 0 -1 0.333313 16.4441)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="collection-block">
                        <div class="collection-item">
                            <div class="collection-item-left">
                                <h4>For Men's</h4>
                                <span>Starting at $24</span>
                            </div>
                            <a href="{{ route('products', app()->getLocale()) }}" class="collection-item-right">
                                <span>Shop Now</span>
                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_298_10808)">
                                        <path
                                            d="M12.6807 8.33205L8.90872 4.41205C8.81282 4.30539 8.69028 4.25205 8.54111 4.25205C8.39193 4.25205 8.26939 4.30272 8.17349 4.40405C8.07759 4.50539 8.02964 4.62805 8.02964 4.77205C8.02964 4.91605 8.07759 5.04139 8.17349 5.14805L11.0984 8.18805H0.853197C0.714677 8.18805 0.594803 8.23872 0.493576 8.34005C0.392349 8.44139 0.341736 8.56405 0.341736 8.70805C0.341736 8.85205 0.392349 8.97739 0.493576 9.08405C0.594803 9.19072 0.714677 9.24405 0.853197 9.24405H11.0984L8.17349 12.2681C8.07759 12.3747 8.02964 12.5001 8.02964 12.6441C8.02964 12.7881 8.08026 12.9134 8.18148 13.0201C8.28271 13.1267 8.40258 13.1801 8.54111 13.1801C8.67963 13.1801 8.80216 13.1267 8.90872 13.0201L12.6807 9.08405C12.7873 8.97739 12.8406 8.85739 12.8406 8.72405C12.8406 8.59072 12.7873 8.46005 12.6807 8.33205Z"
                                            fill="#4B5563" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_298_10808">
                                            <rect width="16" height="16" fill="white"
                                                transform="matrix(1 0 0 -1 0.333313 16.4441)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="collection-block">
                        <div class="collection-item">
                            <div class="collection-item-left">
                                <h4>For Women's</h4>
                                <span>Starting at $22</span>
                            </div>
                            <a href="{{ route('products', app()->getLocale()) }}" class="collection-item-right">
                                <span>Shop Now</span>
                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_298_10808)">
                                        <path
                                            d="M12.6807 8.33205L8.90872 4.41205C8.81282 4.30539 8.69028 4.25205 8.54111 4.25205C8.39193 4.25205 8.26939 4.30272 8.17349 4.40405C8.07759 4.50539 8.02964 4.62805 8.02964 4.77205C8.02964 4.91605 8.07759 5.04139 8.17349 5.14805L11.0984 8.18805H0.853197C0.714677 8.18805 0.594803 8.23872 0.493576 8.34005C0.392349 8.44139 0.341736 8.56405 0.341736 8.70805C0.341736 8.85205 0.392349 8.97739 0.493576 9.08405C0.594803 9.19072 0.714677 9.24405 0.853197 9.24405H11.0984L8.17349 12.2681C8.07759 12.3747 8.02964 12.5001 8.02964 12.6441C8.02964 12.7881 8.08026 12.9134 8.18148 13.0201C8.28271 13.1267 8.40258 13.1801 8.54111 13.1801C8.67963 13.1801 8.80216 13.1267 8.90872 13.0201L12.6807 9.08405C12.7873 8.97739 12.8406 8.85739 12.8406 8.72405C12.8406 8.59072 12.7873 8.46005 12.6807 8.33205Z"
                                            fill="#4B5563" />
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_298_10808">
                                            <rect width="16" height="16" fill="white"
                                                transform="matrix(1 0 0 -1 0.333313 16.4441)" />
                                        </clipPath>
                                    </defs>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="recommendation" data-aos="fade-up" data-aos-duration="2000">
        <div class="main-head-design n-container">
            <span class="main-head-design-first">@lang('home.RecommendOne')</span>
            <span class="main-head-design-second">@lang('home.RecommendTwo')</span>
        </div>
        <div class="recommendation">
            <div class="n-container">
                <div class="recommendation-carousel">
                    @foreach ($recommendations as $item)
                        <div>
                            <div class="main-card-item">
                                <div class="main-card-item-head">
                                    <a
                                        href="{{ route('product-detail', ['id' => $item->product_id, 'colorId' => $item->color_id, 'language' => app()->getLocale()]) }}">
                                        {{-- @dd($item->productImages[0]->photo); --}}
                                        @if (count($item->productImages) > 1)
                                            {{-- check storage && Storage::disk('public')->exists('/public' . $item->productImages[0]->photo) --}}
                                            <img src="{{ $item->productImages[0]->photo }}" alt="">
                                            <img src="{{ $item->productImages[1]->photo }}" class="product-back"
                                                alt="">
                                        @endif
                                    </a>
                                    <div class="main-card-item-head-pos">
                                        <div class="basket-card" productid="{{ $item->id }}"
                                            productCount="{{ $item->count }}">
                                            <svg width="16" height="17" viewBox="0 0 16 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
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
                                                {{ $item->products->name }}
                                            </h4>
                                            <span
                                                class="main-card-item-body-content-category">{{ $item->productCategory->name }}</span>
                                        </div>
                                        <div class="main-card-item-body-price">
                                            <div class="main-card-item-body-price-now">
                                                ${{ ($item->price * (100 - $item->discount)) / 100 }}
                                            </div>
                                            @if ($item->discount > 0)
                                                <span class="main-card-item-body-price-before">${{ $item->price }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="main-card-item-body-bottom">
                                        <div class="main-card-item-body-bottom-star">
                                            <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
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
                    {{-- <div>
                        <div class="main-card-item">
                            <div class="main-card-item-head">
                                <a href="#">
                                    <img src="site/img/product.jpg" alt="" />
                                </a>
                                <div class="main-card-item-head-pos">
                                    <div class="basket-card">
                                        <svg width="16" height="17" viewBox="0 0 16 17" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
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
                                            Black Automatic Watch
                                        </h4>
                                        <span class="main-card-item-body-content-category">Accessories</span>
                                    </div>
                                    <div class="main-card-item-body-price">
                                        <div class="main-card-item-body-price-now">$169.99</div>
                                        <span class="main-card-item-body-price-before">$199.99</span>
                                    </div>
                                </div>
                                <div class="main-card-item-body-bottom">
                                    <div class="main-card-item-body-bottom-star">
                                        <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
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
                    </div> --}}

                </div>
            </div>
        </div>
    </section>

    <section id="bestsellers" data-aos="fade-up" data-aos-duration="1500">
        <div class="main-head-design n-container">
            <span class="main-head-design-first">@lang('home.BestOne')</span>
            <span class="main-head-design-second">@lang('home.BestTwo')</span>
        </div>
        <div class="bestsellers">
            <div class="n-container">
                <div class="bestsellers-carousel">
                    {{-- @dd($bestSellers); --}}
                    @foreach ($bestSellers as $item)
                        <div>
                            <div class="main-card-item">
                                <div class="main-card-item-head">
                                    <a
                                        href="{{ route('product-detail', ['id' => $item->product_id, 'colorId' => $item->color_id, 'language' => app()->getLocale()]) }}">
                                        @if (count($item->productImages) > 1)
                                            <img src="{{ $item->productImages[0]->photo }}" alt="">
                                            <img src="{{ $item->productImages[1]->photo }}" class="product-back"
                                                alt="">
                                        @endif
                                    </a>
                                    <div class="main-card-item-head-pos">
                                        <div class="basket-card" productid="{{ $item->id }}"
                                            productCount="{{ $item->quantity }}">
                                            <svg width="16" height="17" viewBox="0 0 16 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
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
                                                {{ $item->products->name }}
                                            </h4>
                                            <span
                                                class="main-card-item-body-content-category">{{ $item->productCategory->name }}</span>
                                        </div>
                                        <div class="main-card-item-body-price">
                                            <div class="main-card-item-body-price-now">
                                                ${{ ($item->price * (100 - $item->discount)) / 100 }}</div>
                                            @if ($item->discount > 0)
                                                <span class="main-card-item-body-price-before">${{ $item->price }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="main-card-item-body-bottom">
                                        <div class="main-card-item-body-bottom-star">
                                            <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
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
                </div>
            </div>
        </div>
    </section>

    <section id="banner" data-aos="fade-up" data-aos-duration="2000">
        <div class="n-container">
            <div class="banner">
                <div class="banner-left">
                    <div class="banner-left-content">
                        <div class="banner-left-content-head">@lang('home.BannerHead')</div>
                        <div class="banner-left-content-body">
                            @lang('home.BannerBody')
                        </div>
                        <div class="banner-left-content-bottom">
                            @lang('home.BannerFooter')
                        </div>
                    </div>
                    <a href="{{ route('products', app()->getLocale()) }}" class="main-button-design">
                        <span>@lang('home.BannerShop')</span>
                    </a>
                </div>
                <div class="banner-right">
                    <img src="site/img/banner.png" alt="" />
                </div>
            </div>
        </div>
    </section>
@endsection

@push('custom-main-scripts')
    <script type="text/javascript" src="site/js/home.js"></script>
@endpush
