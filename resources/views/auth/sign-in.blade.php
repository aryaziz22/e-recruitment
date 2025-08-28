@extends('layoutLogin.main')
@section('vendor-css')
@endsection
@section('vendor-js')
@endsection
@push('css')
    <style>

    </style>
@endpush
@section('content')
    <div class="d-flex flex-column flex-lg-row flex-column-fluid">
        <!--begin::Body-->
        <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-2">
            <!--begin::Form-->
            <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                <!--begin::Wrapper-->
                <div class="w-lg-500px p-10 card">
                    <!--begin::Form-->
                    <form class="form w-100 card-body" data-parsley-validate id="form-login" action="{{ route('login') }}"
                        method="POST">
                        @csrf
                        <!--begin::Heading-->
                        <div class="text-left mb-11">
                            <!--begin::Title-->
                            <h1 class="text-gray-900 fw-bolder">Masuk ke Akun Anda</h1>
                            <span class="text-gray-900">Temukan karir impianmu disini</span>
                            <!--end::Title-->
                        </div>
                        <!--begin::Heading-->
                        @if ($errors->any())
                            @component('b.form.error-message', [
                                'errors' => $errors,
                            ])
                            @endcomponent
                        @endif
                        <!--begin::Input group=-->
                        <div class="fv-row mb-8">
                            @component('b.form.input', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'email',
                                'placeholder' => 'Masukkan alamat email',
                                'noLabel' => true,
                                'meter' => false,
                                'required' => true,
                            ])
                            @endcomponent
                        </div>
                        <div class="fv-row mb-3">
                            @component('b.form.password', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'password',
                                'placeholder' => 'Password',
                                'noLabel' => true,
                                'required' => true,
                            ])
                            @endcomponent
                        </div>
                        <!--begin::Wrapper-->
                        <div class="d-flex flex-stack flex-wrap gap-3 fs-base fw-semibold mb-8">
                            @component('b.form.checkbox', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'remember',
                                'wrapper' => 'col-md-12',
                                'label' => 'Remember Me?',
                                'value' => true,
                            ])
                            @endcomponent
                        </div>
                        <!--end::Wrapper-->
                        <!--begin::Submit button-->
                        <div class="d-grid mb-10">
                            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                <!--begin::Indicator label-->
                                <span class="indicator-label">Sign In</span>
                                <!--end::Indicator label-->
                                <!--begin::Indicator progress-->
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                <!--end::Indicator progress-->
                            </button>
                        </div>
                        <!--end::Submit button-->
                        <!--begin::Sign up-->
                        <div class="text-gray-500 text-center fw-semibold fs-6">Belum punya akun?
                            <a href="{{ route('register') }}" class="link-primary">Daftar disini</a>
                        </div>
                        <!--end::Sign up-->
                    </form>
                    <!--end::Form-->
                </div>
                <!--end::Wrapper-->
            </div>
            <!--end::Form-->
            <!--begin::Footer-->
            <div class="w-lg-500px d-flex flex-stack px-10 mx-auto">
            </div>
            <!--end::Footer-->
        </div>
        <!--end::Body-->
        <!--begin::Aside-->
        <div class="d-flex flex-lg-row-fluid w-lg-50 bgi-size-cover bgi-position-center order-1 order-lg-1">
            <!--begin::Content-->
            <div class="d-flex flex-column flex-start my-7 mx-5 mx-md-15 w-100 rounded-4">
                <div class="logo">
                    <img src="{{ asset('assets/media/icon/2.png') }}" alt="Logo LOAD" width="80">
                </div>
                <div class="d-flex px-2 py-4 px-lg-8 py-lg-16 align-items-center gap-5 ">
                    <!--begin::Logo-->
                    <div class="login-image">
                        <img src="{{ asset('assets/media/images/600x400/bgimglogin.png') }}" alt="Pekerja Kontainer">
                    </div>
                </div>
            </div>
            <!--end::Content-->
        </div>
        <!--end::Aside-->
    </div>
@endsection
@push('modal')
@endpush
@push('js')
    {{-- @include('Transaction.SalesOrder.index-js') --}}
    <script>
        let submitButton;

        $('#form-login').on('submit', function() {
            let form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            submitButton.setAttribute('data-kt-indicator', 'on')

            submitButton.disabled = true;
        })

        KTUtil.onDOMContentLoaded(function() {
            submitButton = document.querySelector('#kt_sign_in_submit');
        });
    </script>
@endpush
