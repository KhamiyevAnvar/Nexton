@extends('site.core.layout')


@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/css/about.css') }}" />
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


    <section id="about">
        <div class="n-container">
            <div class="about">
                <div class="about-head">
                    <div class="about-head-name">@lang('about.HeadName')</div>
                    <div class="about-head-content">
                        @lang('about.HeadContent')
                    </div>
                </div>
                <div class="about-row1">
                    <div class="about-row1-left">
                        <div class="about-row1-left-img">
                            <img src="{{ asset('site/img/aboutClock.jpg') }}" alt="" />
                        </div>
                    </div>
                    <div class="about-row1-right">
                        <div class="about-row1-right-head">
                            @lang('about.Sec1Name')
                        </div>
                        <div class="about-row1-right-content">
                            @lang('about.Sec1Content')
                        </div>
                    </div>
                </div>
                <div class="about-row2">
                    <div class="about-row2-left">
                        <div class="about-row2-left-head">
                            @lang('about.Sec2Name')
                        </div>
                        <div class="about-row2-left-content">
                            @lang('about.Sec2Content')
                        </div>
                    </div>
                    <div class="about-row2-right">
                        <div class="about-row2-right-img">
                            <img src="{{ asset('site/img/aboutClock2.jpg') }}" alt="" />
                        </div>
                    </div>
                </div>
                <div class="about-contact">
                    <div class="about-contact-head">@lang('about.FormName')</div>

                    <div class="about-contact-body">
                        <div class="about-contact-body-left">
                            <ul class="about-contact-body-left-list">
                                <li class="about-contact-body-left-list-item">
                                    <div class="about-contact-body-left-list-item-name">
                                        @lang('about.FormAddressName')
                                    </div>
                                    <div class="about-contact-body-left-list-item-content">
                                        @lang('about.FormAddress')
                                    </div>
                                </li>

                                <li class="about-contact-body-left-list-item">
                                    <div class="about-contact-body-left-list-item-name">
                                        @lang('about.FormEmailName')
                                    </div>
                                    <div class="about-contact-body-left-list-item-content">
                                        <a href="mailto:nexton@example.com">nexton@example.com</a>
                                    </div>
                                </li>

                                <li class="about-contact-body-left-list-item">
                                    <div class="about-contact-body-left-list-item-name">
                                        @lang('about.FormPhoneName')
                                    </div>
                                    <div class="about-contact-body-left-list-item-content">
                                        <a href="tel:000-123-456-7890">000-123-456-7890</a>
                                    </div>
                                </li>
                                <li class="about-contact-body-left-list-item about-contact-body-left-list-item-socials">
                                    <div class="about-contact-body-left-list-item-name">
                                        @lang('about.FormSocialsName')
                                    </div>
                                    <ul class="about-contact-body-left-list-item-social-list">
                                        <li>
                                            <a href="#">
                                                <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_22_1407)">
                                                        <path
                                                            d="M11.5 20.3117V13.3852H13.8088L14.25 10.5029H11.5V8.64995C11.5 7.85583 11.8824 7.09113 13.1176 7.09113H14.3676V4.64995C13.6127 4.52249 12.8726 4.45877 12.1471 4.45877C9.88235 4.45877 8.39706 5.84113 8.39706 8.32642V10.5029H5.88235V13.3852H8.39706V20.3117C3.66176 19.5764 0.0294113 15.4588 0.0294113 10.5029C0.0294113 5.0323 4.47059 0.576416 9.95588 0.576416C15.4265 0.576416 19.8824 5.0323 19.8824 10.5029C19.8824 15.4588 16.25 19.5764 11.5 20.3117Z"
                                                            fill="#4676ED" />
                                                        <path
                                                            d="M11.5 13.3852V20.3117C11 20.3901 10.4853 20.4293 9.95588 20.4293C9.42647 20.4293 8.90687 20.3901 8.39706 20.3117V13.3852H5.88235V10.5029H8.39706V8.32639C8.39706 5.84109 9.88235 4.45874 12.1471 4.45874C12.8725 4.45874 13.6128 4.52246 14.3676 4.64992V7.09109H13.1176C11.8824 7.09109 11.5 7.8558 11.5 8.64992V10.5029H14.25L13.8088 13.3852H11.5Z"
                                                            fill="white" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_22_1407">
                                                            <rect width="20" height="20" fill="white"
                                                                transform="translate(0 0.444092)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_22_1414)">
                                                        <path
                                                            d="M19.9135 10.4442C19.9135 15.9112 15.4752 20.3642 9.99348 20.3642C4.51176 20.3642 0.0734787 15.9112 0.0734787 10.4442C0.0734787 4.96245 4.51176 0.52417 9.99348 0.52417C15.4752 0.52417 19.9135 4.96245 19.9135 10.4442Z"
                                                            fill="#DA0000" />
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M16.6068 10.4443C16.6068 11.8747 16.5138 12.9328 16.3276 13.6187C16.1806 14.1918 15.725 14.6327 15.1666 14.7944C14.471 14.9805 12.7466 15.0736 9.99348 15.0736C7.24038 15.0736 5.51601 14.9805 4.82039 14.7944C4.26193 14.6327 3.80634 14.1918 3.65938 13.6187C3.47324 12.9328 3.38015 11.8747 3.38015 10.4443C3.38015 9.00404 3.47324 7.94101 3.65938 7.25518C3.80634 6.68202 4.26193 6.24113 4.82039 6.07947C5.51601 5.90312 7.24038 5.81494 9.99348 5.81494C12.7466 5.81494 14.471 5.90312 15.1666 6.07947C15.725 6.24113 16.1806 6.68202 16.3276 7.25518C16.5138 7.94101 16.6068 9.00404 16.6068 10.4443ZM12.1097 10.4443L8.67082 8.46027V12.4283L12.1097 10.4443Z"
                                                            fill="white" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_22_1414">
                                                            <rect width="19.987" height="19.84" fill="white"
                                                                transform="translate(0 0.52417)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_22_1421)">
                                                        <path
                                                            d="M9.97059 20.3263C4.5 20.3263 0.0441132 15.8704 0.0441132 10.3999C0.0441132 4.91456 4.5 0.473389 9.97059 0.473389C15.4559 0.473389 19.8971 4.91456 19.8971 10.3999C19.8971 15.8704 15.4559 20.3263 9.97059 20.3263Z"
                                                            fill="url(#paint0_linear_22_1421)" />
                                                        <path
                                                            d="M6.80883 10.2823L13.3677 7.20874L10.75 12.2382C9.19118 13.8656 8.35784 14.6793 8.25 14.6793C8.14217 14.6793 8.03922 14.5813 7.94118 14.3852L6.76471 11.1205L6.80883 10.2823Z"
                                                            fill="#C8DAEA" />
                                                        <path
                                                            d="M10.1912 13.047C9.72059 13.4293 9.24019 13.8656 8.75 14.3558C8.25981 14.846 8.04412 14.846 8.10294 14.3558L8.32353 11.9587L10.1912 13.047Z"
                                                            fill="#A9C6D8" />
                                                        <path
                                                            d="M6.79412 11.2382L4.36765 10.4441C4.17157 10.3657 4.10784 10.2382 4.17647 10.0617C4.19118 10.0029 4.23529 9.95879 4.33823 9.88526C4.70098 9.63036 8.01471 8.37547 14.2794 6.12057C14.4559 6.06175 14.598 6.05194 14.7059 6.09116C14.7794 6.12057 14.8235 6.14998 14.8529 6.26763C14.8676 6.31175 14.8824 6.39998 14.8824 6.48822C14.8824 6.54704 14.8676 6.60586 14.8676 6.6941C14.8284 7.31175 14.2353 9.91469 13.0882 14.5029C13.0294 14.7774 12.8774 14.9196 12.6324 14.9294C12.4853 14.9294 12.3235 14.9 12.1324 14.7382C11.4118 14.1206 8.92647 12.4441 8.36765 12.0765C8.33823 12.047 8.33823 12.0323 8.32353 12.0029C8.32353 11.9735 8.33823 11.9441 8.36765 11.9147C11.2598 9.34606 12.7402 7.92448 12.8088 7.64998C12.8235 7.62057 12.7941 7.60586 12.75 7.62057C12.4559 7.72351 7.47059 10.8853 6.91176 11.2235C6.89216 11.2431 6.85294 11.248 6.79412 11.2382Z"
                                                            fill="white" />
                                                    </g>
                                                    <defs>
                                                        <linearGradient id="paint0_linear_22_1421" x1="-0.250004"
                                                            y1="20.3263" x2="-0.250004" y2="0.473389"
                                                            gradientUnits="userSpaceOnUse">
                                                            <stop stop-color="#1D93D2" />
                                                            <stop offset="1" stop-color="#38B0E3" />
                                                        </linearGradient>
                                                        <clipPath id="clip0_22_1421">
                                                            <rect width="20" height="20" fill="white"
                                                                transform="translate(0 0.444092)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#">
                                                <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <g clip-path="url(#clip0_22_1430)">
                                                        <path
                                                            d="M19.9706 10.5029C19.9706 15.9882 15.5294 20.4294 10.0441 20.4294C4.57353 20.4294 0.117645 15.9882 0.117645 10.5029C0.117645 5.0323 4.57353 0.576416 10.0441 0.576416C15.5294 0.576416 19.9706 5.0323 19.9706 10.5029Z"
                                                            fill="#5A99EC" />
                                                        <path
                                                            d="M4 15.0469C4.20588 15.0665 4.41666 15.0763 4.63235 15.0763C5.86765 15.0763 7 14.6646 7.91176 13.944C6.75 13.9293 5.77941 13.1646 5.44118 12.1205C5.59804 12.1499 5.76471 12.1646 5.94118 12.1646C6.17647 12.1646 6.40685 12.1352 6.63235 12.0763C5.42647 11.8263 4.51471 10.7675 4.51471 9.48811C4.51471 9.4783 4.51471 9.46849 4.51471 9.4587C4.86765 9.64987 5.27941 9.76752 5.70588 9.78223C5 9.31164 4.54412 8.50281 4.54412 7.59105C4.54412 7.10576 4.67647 6.66458 4.89706 6.26752C6.19118 7.85576 8.13235 8.91458 10.3235 9.01752C10.2843 8.83124 10.2647 8.63027 10.2647 8.41458C10.2647 6.9587 11.4412 5.78223 12.8971 5.78223C13.6618 5.78223 14.3382 6.10576 14.8235 6.62046C15.4265 6.50281 15.9853 6.28223 16.5 5.9734C16.2941 6.59105 15.8824 7.10576 15.3382 7.42929C15.8676 7.37046 16.3824 7.23811 16.8529 7.01752C16.5 7.54693 16.0441 8.01752 15.5294 8.38517C15.5393 8.50282 15.5441 8.61555 15.5441 8.7234C15.5441 12.2087 12.8971 16.2234 8.04412 16.2234C6.55882 16.2234 5.16176 15.7969 4 15.0469Z"
                                                            fill="white" />
                                                    </g>
                                                    <defs>
                                                        <clipPath id="clip0_22_1430">
                                                            <rect width="20" height="20" fill="white"
                                                                transform="translate(0 0.444092)" />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="about-contact-body-line"></div>
                        <div class="about-contact-body-right">
                            <form class="contact-form">
                                <div class="contact-form-item">
                                    <div class="contact-form-item-head"> @lang('about.FullName')</div>
                                    <div class="main-input-design">
                                        <input type="text" placeholder="Enter your name..." />
                                    </div>
                                </div>

                                <div class="contact-form-item">
                                    <div class="contact-form-item-head"> @lang('about.EmailAddress')</div>
                                    <div class="main-input-design">
                                        <input type="email" placeholder="Enter your email..." />
                                    </div>
                                </div>

                                <div class="contact-form-item">
                                    <div class="contact-form-item-head"> @lang('about.Message')</div>
                                    <div class="main-input-design">
                                        <textarea name="" id="" rows="5" placeholder="Enter your message..."></textarea>
                                    </div>
                                </div>

                                <div class="contact-form-button-block">
                                    <button type="submit" id="contact-form-submit" class="contact-form-submit">
                                        @lang('about.SendMessage')
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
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
