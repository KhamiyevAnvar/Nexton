@extends('dashboard.core.layout')

@section('content')
    @if (session('success'))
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
    @endif


    <!--begin::Main-->
    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
        <!--begin::Content wrapper-->
        <div class="d-flex flex-column flex-column-fluid">
            <!--begin::Toolbar-->
            <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
                <!--begin::Toolbar container-->
                <div id="kt_app_toolbar_container" class="app-container container-xxl d-flex flex-stack">
                    <!--begin::Page title-->
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-gray-900 fw-bold fs-15 flex-column justify-content-center my-0">
                            Product type create</h1>
                        <!--end::Title-->

                    </div>
                    <!--end::Page title-->

                </div>
                <!--end::Toolbar container-->
            </div>
            <!--end::Toolbar-->




            <!--begin::Content-->
            <div id="kt_app_content" class="app-content flex-column-fluid">
                <!--begin::Content container-->
                <div id="kt_app_content_container" class="app-container container-xxl">
                    <!--begin::Form-->
                    <form action="{{ route('admin.products.update', request()->id) }}" method="post" id=""
                        data-kt-redirect="" class="form d-flex flex-column flex-lg-row" enctype="multipart/form-data">
                        @csrf


                        <div style="width: 100%">
                            <!--begin::General options-->
                            <div class="card card-flush py-4 mb-10">
                                <!--begin::Card header-->
                                <div class="card-header">
                                    <div class="card-title">
                                        <h2>General</h2>
                                    </div>
                                </div>
                                <!--end::Card header-->
                                <!--begin::Card body-->
                                <div class="card-body pt-0  ">
                                    <!--begin::Input group-->
                                    <div class="mb-10 fv-row">
                                        <!--begin::Label-->
                                        <label class="required form-label">Product Name</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="product_name" class="form-control mb-2"
                                            placeholder="Product name" value="{{ $product->name }}" />
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">A product name is required and recommended
                                            to be unique.</div>
                                        <!--end::Description-->
                                        @if ($errors->first('product_name'))
                                            <div
                                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">

                                                {{ $errors->first('product_name') }} </div>
                                        @endif
                                    </div>
                                    <!--end::Input group-->

                                    <!--begin::Input group-->
                                    <div class="mb-10 fv-row">
                                        <!--begin::Label-->
                                        <label class="required form-label">Description</label>
                                        <!--end::Label-->
                                        <!--begin::Input-->
                                        <input type="text" name="product_description" class="form-control mb-2"
                                            placeholder="Description" value="{{ $product->body }}" />
                                        <!--end::Input-->
                                        <!--begin::Description-->
                                        <div class="text-muted fs-7">Set a description to the product for
                                            better visibility.</div>
                                        <!--end::Description-->
                                        @if ($errors->first('product_description'))
                                            <div
                                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">

                                                {{ $errors->first('product_description') }} </div>
                                        @endif
                                    </div>
                                    <!--end::Input group-->


                                </div>



                            </div>

                            <div class="d-flex justify-content-end ">
                                <!--begin::Button-->
                                <a href="{{ route('admin.products.index') }}" class="btn btn-light me-5">Cancel</a>
                                <!--end::Button-->
                                <!--begin::Button-->
                                <button type="submit" name="submitButton" id="" class="btn btn-primary">
                                    <span class="indicator-label">Save Changes</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                {{-- kt_ecommerce_add_product_submit --}}
                                <!--end::Button-->
                            </div>
                        </div>

                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Content container-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Content wrapper-->


    </div>
    <!--end:::Main-->

    <script>
        // Swal.fire({
        //     position: "top-end",
        //     icon: "success",
        //     title: "Your work has been saved",
        //     showConfirmButton: false,
        //     timer: 1500
        // });
    </script>
@endsection

@push('custom-scripts')
    <script src="dashboard/assets/plugins/custom/formrepeater/formrepeater.bundle.js"></script>
@endpush

@push('custom-main-scripts')
    <script src="dashboard/assets/js/custom/apps/ecommerce/catalog/save-product.js"></script>
@endpush
