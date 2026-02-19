@extends('site.core.layout')

@push('custom-main-css')
    <link rel="stylesheet" href="{{ asset('site/css/user/user_info.css') }}" />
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
                                <img src="{{ auth()->user()->photo ?? '' }}" alt="user" />
                            </div>
                            <div class="user-nav-head-right">
                                <div class="user-nav-name">{{ $user->firstname . ' ' . $user->lastname }}</div>
                            </div>
                        </div>
                        <ul class="user-nav-list">
                            <li class="user-nav-list-item active">
                                <a href="user_info.html">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M224 256A128 128 0 1 0 224 0a128 128 0 1 0 0 256zm-45.7 48C79.8 304 0 383.8 0 482.3C0 498.7 13.3 512 29.7 512l388.6 0c16.4 0 29.7-13.3 29.7-29.7C448 383.8 368.2 304 269.7 304l-91.4 0z" />
                                    </svg>
                                    <div class="user-nav-list-item-text">
                                        Personal Information
                                    </div>
                                </a>
                            </li>
                            <li class="user-nav-list-item">
                                <a href="#">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M234.5 5.7c13.9-5 29.1-5 43.1 0l192 68.6C495 83.4 512 107.5 512 134.6l0 242.9c0 27-17 51.2-42.5 60.3l-192 68.6c-13.9 5-29.1 5-43.1 0l-192-68.6C17 428.6 0 404.5 0 377.4L0 134.6c0-27 17-51.2 42.5-60.3l192-68.6zM256 66L82.3 128 256 190l173.7-62L256 66zm32 368.6l160-57.1 0-188L288 246.6l0 188z" />
                                    </svg>

                                    <div class="user-nav-list-item-text">My Orders</div>
                                </a>
                            </li>
                            <li class="user-nav-list-item">
                                <a href="user_address.html">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                                        <path
                                            d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z" />
                                    </svg>

                                    <div class="user-nav-list-item-text">Manage Addresses</div>
                                </a>
                            </li>
                            <li class="user-nav-list-item">
                                <a href="user_cards.html">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
                                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M64 32C28.7 32 0 60.7 0 96l0 32 576 0 0-32c0-35.3-28.7-64-64-64L64 32zM576 224L0 224 0 416c0 35.3 28.7 64 64 64l448 0c35.3 0 64-28.7 64-64l0-192zM112 352l64 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-64 0c-8.8 0-16-7.2-16-16s7.2-16 16-16zm112 16c0-8.8 7.2-16 16-16l128 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-128 0c-8.8 0-16-7.2-16-16z" />
                                    </svg>

                                    <div class="user-nav-list-item-text">Saved Cards</div>
                                </a>
                            </li>
                            <li class="user-nav-list-item">
                                <a href="user_notification.html">
                                    <svg class="svg-alert2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512">
                                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M224 0c-17.7 0-32 14.3-32 32l0 19.2C119 66 64 130.6 64 208l0 18.8c0 47-17.3 92.4-48.5 127.6l-7.4 8.3c-8.4 9.4-10.4 22.9-5.3 34.4S19.4 416 32 416l384 0c12.6 0 24-7.4 29.2-18.9s3.1-25-5.3-34.4l-7.4-8.3C401.3 319.2 384 273.9 384 226.8l0-18.8c0-77.4-55-142-128-156.8L256 32c0-17.7-14.3-32-32-32zm45.3 493.3c12-12 18.7-28.3 18.7-45.3l-64 0-64 0c0 17 6.7 33.3 18.7 45.3s28.3 18.7 45.3 18.7s33.3-6.7 45.3-18.7z" />
                                    </svg>

                                    <div class="user-nav-list-item-text">Notifications</div>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div> --}}
                @include('user.core.sidebar')
                <div class="profile-right">
                    <form action="{{ route('user.info.update', app()->getLocale()) }}" method="post"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="profile-right-head">
                            <label for="editProfileImg" id="readFileButton" class="profile-right-head-img">

                                @if (auth()->user()->photo)
                                    <img id="imagePreview" src="{{ auth()->user()->photo ?? '' }}" />
                                @else
                                    <svg class="profile-right-head-img-guest" width="23" height="22"
                                        viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M18.0588 18.5488C17.0654 15.8918 14.5036 14 11.5 14C8.49638 14 5.9346 15.8918 4.94117 18.5488M18.0588 18.5488C20.1672 16.7154 21.5 14.0134 21.5 11C21.5 5.47715 17.0228 1 11.5 1C5.97715 1 1.5 5.47715 1.5 11C1.5 14.0134 2.83285 16.7154 4.94117 18.5488M18.0588 18.5488C16.3031 20.0756 14.0095 21 11.5 21C8.99052 21 6.69694 20.0756 4.94117 18.5488M14.5 8C14.5 9.65685 13.1569 11 11.5 11C9.84315 11 8.5 9.65685 8.5 8C8.5 6.34315 9.84315 5 11.5 5C13.1569 5 14.5 6.34315 14.5 8Z"
                                            stroke="#141718" stroke-width="1.5" stroke-linejoin="round" />
                                    </svg>
                                @endif

                                <div class="profile-right-head-img-pos">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25C446.8-3.1 401.2-3.1 373.1 25zM88 64C39.4 64 0 103.4 0 152L0 424c0 48.6 39.4 88 88 88l272 0c48.6 0 88-39.4 88-88l0-112c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 112c0 22.1-17.9 40-40 40L88 464c-22.1 0-40-17.9-40-40l0-272c0-22.1 17.9-40 40-40l112 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L88 64z" />
                                    </svg>
                                </div>

                                <input type="file" name='photo' value="{{ $user->photo }}" id="editProfileImg"
                                    accept="image/*">



                            </label>
                            <div class="profile-right-head-button">
                                <button type="submit" class="profile-edit-button">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                        <!--!Font Awesome Free 6.6.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2024 Fonticons, Inc.-->
                                        <path
                                            d="M441 58.9L453.1 71c9.4 9.4 9.4 24.6 0 33.9L424 134.1 377.9 88 407 58.9c9.4-9.4 24.6-9.4 33.9 0zM209.8 256.2L344 121.9 390.1 168 255.8 302.2c-2.9 2.9-6.5 5-10.4 6.1l-58.5 16.7 16.7-58.5c1.1-3.9 3.2-7.5 6.1-10.4zM373.1 25L175.8 222.2c-8.7 8.7-15 19.4-18.3 31.1l-28.6 100c-2.4 8.4-.1 17.4 6.1 23.6s15.2 8.5 23.6 6.1l100-28.6c11.8-3.4 22.5-9.7 31.1-18.3L487 138.9c28.1-28.1 28.1-73.7 0-101.8L474.9 25C446.8-3.1 401.2-3.1 373.1 25zM88 64C39.4 64 0 103.4 0 152L0 424c0 48.6 39.4 88 88 88l272 0c48.6 0 88-39.4 88-88l0-112c0-13.3-10.7-24-24-24s-24 10.7-24 24l0 112c0 22.1-17.9 40-40 40L88 464c-22.1 0-40-17.9-40-40l0-272c0-22.1 17.9-40 40-40l112 0c13.3 0 24-10.7 24-24s-10.7-24-24-24L88 64z" />
                                    </svg>

                                    <div class="profile-edit-button-text">@lang('userInfo.EditProfile')</div>
                                </button>
                            </div>
                        </div>
                        <div class="profile-right-bottom">
                            <div class="profile-right-row">
                                <div class="profile-right-row-50">
                                    <div
                                        class="main-input-design {{ $errors->first('firstname') ? 'main-input-error' : '' }}">
                                        <input type="text" placeholder="First Name" name='firstname'
                                            value="{{ $user->firstname }}" />
                                    </div>
                                </div>
                                <div class="profile-right-row-50">
                                    <div
                                        class="main-input-design {{ $errors->first('lastname') ? 'main-input-error' : '' }}">
                                        <input type="text" placeholder="Last Name" name='lastname'
                                            value="{{ $user->lastname }}" />
                                    </div>
                                </div>
                            </div>
                            <div class="profile-right-row">
                                <div class="profile-right-row-50">
                                    <div class="main-input-design {{ $errors->first('phone') ? 'main-input-error' : '' }}">
                                        <input type="number" placeholder="Phone Number" name="phone"
                                            value="{{ $user->phone }}" />
                                    </div>
                                </div>
                                <div class="profile-right-row-50">
                                    <div class="main-input-design {{ $errors->first('email') ? 'main-input-error' : '' }}">
                                        <input type="email" placeholder="Email Address" name="email"
                                            value="{{ $user->email }}" />
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="profile-right-row">
                             <div class="profile-right-row-100">
                                 <div class="main-input-design">
                                     <input type="text" placeholder=" Address" />
                                 </div>
                             </div>
                         </div> --}}
                        </div>

                    </form>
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
    <script>
        $(document).ready(function() {
            $('#editProfileImg').change(function(e) {
                const file = e.target.files[0]; // Get the first selected file

                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader(); // Create a FileReader

                    // When the file is read, display it in the <img> tag
                    reader.onload = function(event) {
                        const imageUrl = event.target.result; // Get the image URL (base64 string)

                        if (!$('#imagePreview').attr('src')) {
                            $('#readFileButton').append(`<img id="imagePreview" src="" />`);
                        }

                        $('#imagePreview').attr('src', imageUrl); // Set the src of the image preview
                    };

                    reader.readAsDataURL(file); // Read the image file as a Data URL (base64)
                } else {
                    alert('Please select a valid image file.');
                }
            });
        });
    </script>
@endpush
