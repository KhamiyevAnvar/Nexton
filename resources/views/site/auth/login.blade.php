@extends('site.core.layout')


@push('custom-main-css')
    {{-- <link rel="stylesheet" href="{{ asset('site/fancybox/fancybox.css') }}" /> --}}

    {{-- <link rel="stylesheet" href="{{ asset('site/css/product_detail.css') }}" /> --}}

    <link rel="stylesheet" href="{{ asset('site/css/login.css') }}" />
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

    <section id="login">
        <div class="login">
            <div class="login-head">
                <div class="login-head-name">@lang('login.Login')</div>
            </div>
            <div class="login-body">

                @php
                    $loginRoute = route('login', app()->getLocale());

                    if (request()->get('nextToRoute')) {
                        $loginRoute =
                            $loginRoute . '?nextToRoute=' . app()->getLocale() . request()->get('nextToRoute');
                    }
                @endphp


                <form action="{{ $loginRoute }}" method="post" class="login-body-form">
                    @csrf
                    <div class="login-form-item">
                        <div class="login-form-item-head">@lang('login.Email')</div>
                        <div class="main-input-design">
                            <input type="email" name="email" placeholder="example@example.com"
                                value="{{ old('email') ?? '' }}" />
                        </div>
                        <div class="login-form-error">{{ $errors->first('email') }}</div>
                    </div>
                    <div class="login-form-item">
                        <div class="login-form-item-head">@lang('login.Password')</div>
                        <div class="main-input-design">
                            <input type="password" name="password" placeholder="" />
                        </div>
                        <div class="login-form-error">{{ $errors->first('password') }}</div>
                    </div>
                    <div class="login-form-button-block">
                        <button type="submit" id="login-form-submit" class="login-form-submit">
                            @lang('login.Continue')
                        </button>
                    </div>
                </form>
                <div class="login-body-or-text">
                    <div class="login-body-or-text-line"></div>
                    <div class="login-body-or-text-name">@lang('login.OR')</div>
                    <div class="login-body-or-text-line"></div>
                </div>
                <div class="login-body-bottom">
                    @lang('login.NewUser')? <a href="{{ route('registrationPage', app()->getLocale()) }}" class="">
                        @lang('login.CreateAccount')
                    </a>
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
