@extends('site.core.layout')


@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/css/register.css') }}" />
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

    <section id="register">
        <div class="register">
            <div class="register-head">
                <div class="register-head-name">@lang('registration.Registration')</div>
            </div>
            <div class="register-body">
                <form action="{{ route('registration', app()->getLocale()) }}" method="post" action=""
                    class="register-body-form">
                    @csrf
                    <div class="register-form-item">
                        <div class="register-form-item-head">@lang('registration.Email')</div>
                        <div class="main-input-design">
                            <input type="email" name="email" value="{{ old('email') ?? '' }}"
                                placeholder="example@example.com" />
                        </div>
                        <div class="register-form-error">{{ $errors->first('email') }}</div>
                    </div>
                    <div class="register-form-item">
                        <div class="register-form-item-head">@lang('registration.Password')</div>
                        <div class="main-input-design">
                            <input type="password" name="password" placeholder="" />
                        </div>
                        <div class="register-form-error">{{ $errors->first('password') }}</div>
                    </div>
                    <div class="register-form-item">
                        <div class="register-form-item-head">@lang('registration.Password')(@lang('registration.Again'))</div>
                        <div class="main-input-design">
                            <input type="password" name="passwordConfirm" placeholder="" />
                        </div>
                        <div class="register-form-error">{{ $errors->first('passwordConfirm') }}</div>
                    </div>
                    <div class="register-form-button-block">
                        <button type="submit" id="register-form-submit" class="register-form-submit">
                            @lang('registration.Continue')
                        </button>
                    </div>
                </form>
                <div class="register-body-or-text">
                    <div class="register-body-or-text-line"></div>
                    <div class="register-body-or-text-name">@lang('registration.OR')</div>
                    <div class="register-body-or-text-line"></div>
                </div>
                <div class="register-body-bottom">
                    @lang('registration.Member') <a href="{{ route('loginPage', app()->getLocale()) }}"
                        class="">@lang('registration.Login')</a>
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
