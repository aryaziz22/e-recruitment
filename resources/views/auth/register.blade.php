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
    <!--begin::Authentication - Sign-in -->
    <div class="d-flex flex-column flex-lg-row flex-column-fluid">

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
                        <img src="{{ asset('assets/media/images/600x400/bgimgregister.png') }}" alt="Pekerja Kontainer">
                    </div>
                </div>
            </div>
            <!--end::Content-->
        </div>
        <!--end::Aside-->
        <!--begin::Body-->
        <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-2">
            <!--begin::Form-->
            <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                <!--begin::Wrapper-->
                <div class="w-lg-500px p-10 card">
                    <!--begin::Form-->
                    <form method="POST" class="card-body flex flex-col gap-5 p-10" action="{{ route('register') }}">
                        @csrf
                        <!--begin::Heading-->
                        <div class="text-left mb-11">
                            <!--begin::Title-->
                            <h1 class="text-gray-900 fw-bolder">Daftar Sekarang</h1>
                            <span class="text-gray-900">Selangkah lebih dekat dengan suksesmu</span>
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
                        <div class="fv-row mb-3">
                            <label for="name" class="form-label">Nama Lengkap (sesuai KTP)</label>
                            @component('b.form.input', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'name',
                                'placeholder' => 'name',
                                'noLabel' => true,
                                'meter' => false,
                                'required' => true,
                            ])
                            @endcomponent
                        </div>
                        <div class="fv-row mb-3">
                            <label for="number" class="form-label">No HP</label>
                            @component('b.form.input', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'number',
                                'placeholder' => 'Number',
                                'noLabel' => true,
                                'meter' => false,
                                'required' => true,
                            ])
                            @endcomponent
                        </div>
                        <div class="fv-row mb-3">
                            <label for="email" class="form-label">Email</label>
                            @component('b.form.input', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'email',
                                'placeholder' => 'Email',
                                'noLabel' => true,
                                'meter' => false,
                                'required' => true,
                            ])
                            @endcomponent
                        </div>
                        <div class="fv-row mb-3">
                            <label for="password" class="form-label">Password</label>
                            @component('b.form.password', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'password',
                                'placeholder' => 'Password',
                                'noLabel' => true,
                                'required' => true,
                            ])
                            @endcomponent
                        </div>
                        <div class="fv-row mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            @component('b.form.password', [
                                'model' => new \App\Models\General\User(),
                                'attr' => 'password_confirmation',
                                'placeholder' => 'Confirm Password',
                                'noLabel' => true,
                                'required' => true,
                            ])
                            @endcomponent
                        </div>
                        <div class="d-grid mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="setuju">
                                <label class="form-check-label" for="setuju">
                                    Dengan ini saya menyatakan bahwa seluruh data dan/atau informasi yang saya sampaikan
                                    adalah benar
                                </label>
                            </div>
                        </div>
                        <!--begin::Submit button-->
                        <div class="d-grid mb-10">
                            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary" disabled>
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
                        <div class="text-gray-500 text-center fw-semibold fs-6">Sudah punya akun?
                            <a href="{{ route('login') }}" class="link-primary">Login disini</a>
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
    </div>
    <!--end::Authentication - Sign-in-->
@endsection
@push('modal')
@endpush
@push('js')
    {{-- @include('Transaction.SalesOrder.index-js') --}}
    <script>
        $('#setuju').on('change', function() {
            const button = document.getElementById("kt_sign_in_submit");

            if ($(this).is(':checked')) {
                // Checkbox dicentang, enable tombol
                button.disabled = false;
            } else {
                // Checkbox tidak dicentang, disable tombol
                button.disabled = true;
            }
        });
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
