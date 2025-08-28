<!DOCTYPE html>
<html lang="en">
    <!--begin::Head-->
    <head>
        <meta charset="utf-t" />
        <meta content="ERP - PT MUBA GROUP" name="description"/>

        <title>ERP - PT MUBA GROUP</title>
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="canonical" href="{{url('/')}}" />
        <link rel="shortcut icon" href="{{ asset('favicon.ico')}}" />
        <!--begin::Fonts(mandatory for all pages)-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
        <!--end::Fonts-->
        <!--begin::Vendor Stylesheets(used for this page only)-->
        @yield('vendor-css')
        <!--end::Vendor Stylesheets-->
        <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
        <link href="{{asset('demo39/assets/plugins/global/plugins.bundle.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('demo39/assets/css/style.bundle.css')}}" rel="stylesheet" type="text/css" />
        <!--end::Global Stylesheets Bundle-->
        <!--begin::Custom Stylesheets(used for this page only)-->
        @stack('css')
        {{-- PERBAIKAN CSS UNTUK LAYOUT HEADER DAN SIDEBAR --}}
        <style>
            /* Saat sidebar diciutkan, sembunyikan logo dan tengahkan tombol burger */
            body[data-kt-app-sidebar-minimize="on"] .app-header-logo {
                justify-content: center;
            }
            body[data-kt-app-sidebar-minimize="on"] .app-sidebar-logo {
                display: none;
            }
            /* Saat sidebar diciutkan, buat header berada di atas konten utama */
            body[data-kt-app-sidebar-minimize="on"] #kt_app_main {
                margin-left: 0;
            }
        </style>
        <!--end::Custom Stylesheets-->
        <script>// Frame-busting to prevent site from being loaded within a frame without permission (click-jacking) if (window.top != window.self) { window.top.location.replace(window.self.location.href); }</script>
    </head>
    <!--end::Head-->
    <!--begin::Body-->
    <body id="kt_app_body" data-kt-app-header-fixed="true" data-kt-app-header-fixed-mobile="true" data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true" data-kt-app-sidebar-push-toolbar="true" data-kt-app-sidebar-push-footer="true" class="app-default"
        {!! isset($_COOKIE["sidebar_minimize_state"]) && $_COOKIE["sidebar_minimize_state"] == "on" ? 'data-kt-app-sidebar-minimize="on"' : '' !!}
        >
        <!--begin::Theme mode setup on page load-->
        <script>
            var defaultThemeMode = "light";
            var themeMode;
            if ( document.documentElement )
            {
                if ( document.documentElement.hasAttribute("data-bs-theme-mode"))
                {
                    themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
                }
                else
                {
                    if ( localStorage.getItem("data-bs-theme") !== null )
                    {
                        themeMode = localStorage.getItem("data-bs-theme");
                    }
                    else
                    {
                        themeMode = defaultThemeMode;
                    }
                }
                if (themeMode === "system")
                {
                    themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
                }
                document.documentElement.setAttribute("data-bs-theme", themeMode);
            }
        </script>
        <!--end::Theme mode setup on page load-->
        <!--begin::App-->
        <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
            <!--begin::Page-->
            <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
                <!--begin::Header-->
                <div id="kt_app_header" class="app-header d-flex flex-column flex-stack">
                    <!--begin::Header main-->
                    <div class="d-flex flex-stack flex-grow-1">
                        {{-- PERUBAHAN STRUKTUR HTML HEADER --}}
                        <div class="app-header-logo d-flex align-items-center justify-content-between ps-lg-12" id="kt_app_header_logo">
                            <!--begin::Logo-->
                            <a href="{{url('/')}}" class="app-sidebar-logo">
                                <img alt="Logo" src="{{asset('assets/media/icon/2.png')}}" class="h-40px theme-light-show" />
                                <img alt="Logo" src="{{asset('assets/media/icon/2.png')}}" class="h-40px theme-dark-show" />
                            </a>
                            <!--end::Logo-->
                            
                            <!--begin::Sidebar toggle (Desktop) -->
                            <div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-sm btn-icon bg-body btn-color-gray-500 btn-active-color-primary w-30px h-30px ms-n2 me-4 d-none d-lg-flex" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
                                <i class="ki-outline ki-abstract-14 fs-3 mt-1"></i>
                            </div>
                            <!--end::Sidebar toggle-->
                        </div>

                        <!--begin::Sidebar mobile toggle -->
                        <div class="btn btn-icon btn-active-color-primary w-35px h-35px d-flex d-lg-none me-4" id="kt_app_sidebar_mobile_toggle">
                            <i class="ki-outline ki-abstract-14 fs-2"></i>
                        </div>
                        <!--end::Sidebar mobile toggle-->

                        <!--begin::Navbar-->
                        <div class="app-navbar flex-grow-1 justify-content-end" id="kt_app_header_navbar">
                            <!--begin::Chat-->
                            <div class="app-navbar-item ms-2 ms-lg-6">
                                <!--begin::Menu wrapper-->
                                <a href="#" class="btn btn-icon btn-custom btn-color-gray-600 btn-active-color-primary w-35px h-35px w-md-40px h-md-40px position-relative">
                                    <i class="ki-outline ki-notification-on fs-1"></i>
                                    <span class="position-absolute top-0 start-100 translate-middle badge badge-circle badge-danger w-10px h-10px ms-n4 mt-3 animation-blink"></span>
                                </a>
                                <!--end::Menu wrapper-->
                            </div>
                            <!--end::Chat-->
                            <!--begin::User menu-->
                            <div class="app-navbar-item ms-2 ms-lg-6" id="kt_header_user_menu_toggle">
                                <!--begin::Menu wrapper-->
                                <div class="cursor-pointer symbol symbol-circle symbol-30px symbol-lg-45px" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-attach="parent" data-kt-menu-placement="bottom-end">
                                    <img src="{{asset('demo39/assets/media/avatars/blank.png')}}" alt="user" />
                                </div>
                                <!--begin::User account menu-->
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg menu-state-color fw-semibold py-4 fs-6 w-275px" data-kt-menu="true">
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-3">
                                        <div class="menu-content d-flex align-items-center px-3">
                                            <!--begin::Avatar-->
                                            <div class="symbol symbol-50px me-5">
                                                <img alt="Logo" src="{{asset('demo39/assets/media/avatars/blank.png')}}" />
                                            </div>
                                            <!--end::Avatar-->
                                            <!--begin::Username-->
                                            <div class="d-flex flex-column">
                                                <div class="fw-bold d-flex align-items-center fs-5">{{ auth()->user()->name }}
                                                </div>
                                                <a href="#" class="fw-semibold text-muted text-hover-primary fs-7">{{ auth()->user()->email }}</a>
                                            </div>
                                            <!--end::Username-->
                                        </div>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu separator-->
                                    <div class="separator my-2"></div>
                                    <!--end::Menu separator-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-5">
                                        <a href="account/overview.html" class="menu-link px-5">My Profile</a>
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-5" data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="left-start" data-kt-menu-offset="-15px, 0">
                                        <a href="#" class="menu-link px-5">
                                            <span class="menu-title position-relative">Mode
                                            <span class="ms-5 position-absolute translate-middle-y top-50 end-0">
                                                <i class="ki-outline ki-night-day theme-light-show fs-2"></i>
                                                <i class="ki-outline ki-moon theme-dark-show fs-2"></i>
                                            </span></span>
                                        </a>
                                        <!--begin::Menu-->
                                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-title-gray-700 menu-icon-gray-500 menu-active-bg menu-state-color fw-semibold py-4 fs-base w-150px" data-kt-menu="true" data-kt-element="theme-mode-menu">
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3 my-0">
                                                <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="light">
                                                    <span class="menu-icon" data-kt-element="icon">
                                                        <i class="ki-outline ki-night-day fs-2"></i>
                                                    </span>
                                                    <span class="menu-title">Light</span>
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3 my-0">
                                                <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="dark">
                                                    <span class="menu-icon" data-kt-element="icon">
                                                        <i class="ki-outline ki-moon fs-2"></i>
                                                    </span>
                                                    <span class="menu-title">Dark</span>
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                            <!--begin::Menu item-->
                                            <div class="menu-item px-3 my-0">
                                                <a href="#" class="menu-link px-3 py-2" data-kt-element="mode" data-kt-value="system">
                                                    <span class="menu-icon" data-kt-element="icon">
                                                        <i class="ki-outline ki-screen fs-2"></i>
                                                    </span>
                                                    <span class="menu-title">System</span>
                                                </a>
                                            </div>
                                            <!--end::Menu item-->
                                        </div>
                                        <!--end::Menu-->
                                    </div>
                                    <!--end::Menu item-->
                                    <!--begin::Menu item-->
                                    <div class="menu-item px-5">
                                        <form action="{{url('logout')}}" method="POST">
                                            @csrf
                                            <a class="menu-link px-5" onclick="event.preventDefault(); this.closest('form').submit();">Sign Out</a>
                                        </form>
                                    </div>
                                    <!--end::Menu item-->
                                </div>
                                <!--end::User account menu-->
                                <!--end::Menu wrapper-->
                            </div>
                            <!--end::User menu-->
                            <!--begin::Action-->
                            <div class="app-navbar-item ms-2 ms-lg-6 me-lg-6">
                                <!--begin::Link-->
                                <form action="{{url('logout')}}" method="POST">
                                    @csrf
                                    <a onclick="event.preventDefault(); this.closest('form').submit();" class="btn btn-icon btn-custom btn-color-gray-600 btn-active-color-primary w-35px h-35px w-md-40px h-md-40px">
                                        <i class="ki-outline ki-exit-right fs-1"></i>
                                    </a>
                                </form>
                                <!--end::Link-->
                            </div>
                            <!--end::Action-->
                        </div>
                        <!--end::Navbar-->
                    </div>
                    <!--end::Header main-->
                    <!--begin::Separator-->
                    <div class="app-header-separator"></div>
                    <!--end::Separator-->
                </div>
                <!--end::Header-->
                <!--begin::Wrapper-->
                <div class="app-wrapper flex-column flex-row-fluid" id="kt_app_wrapper">
                    @include('layout.main-menu-left')
                    <!--begin::Main-->
                    <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                        <!--begin::Content wrapper-->
                        <div class="d-flex flex-column flex-column-fluid">
                            @if (!empty($pageTitle) || View::hasSection('subheader-menu'))
                            <!--begin::Toolbar-->
                            <div id="kt_app_toolbar" class="app-toolbar pt-6 pb-2">
                                <!--begin::Toolbar container-->
                                <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex align-items-stretch">
                                    <!--begin::Toolbar wrapper-->
                                    <div class="app-toolbar-wrapper d-flex {{ empty($pageTitle) ? 'flex-end' : 'flex-stack' }} flex-wrap gap-4 w-100">
                                        <!--begin::Page Title-->
                                        <div class="page-title d-flex flex-column justify-content-center gap-1 me-3">
                                            <!--begin::Title-->
                                            <h1 class="page-heading d-flex flex-column justify-content-center text-gray-900 fw-bold fs-3 m-0">{{ $pageTitle }}</h1>
                                            <!--end::Title-->
                                            @if (!empty($pageBreadcrumb))
                                            <!--begin::Breadcrumb-->
                                            <ol class="breadcrumb text-muted fw-semibold fs-7 my-0">
                                            @foreach ($pageBreadcrumb as $i => $bc)
                                                @if ($i == 0)
                                                <!--begin::Item-->
                                                <li class="breadcrumb-item">
                                                    <a href="{{ url('/') }}" class="text-gray-900">
                                                        Home
                                                    </a>
                                                </li>
                                                <!--end::Item-->
                                                @endif
                                                <!--begin::Item-->
                                                <li class="breadcrumb-item">
                                                    @if (is_array($bc))
                                                    <a href="{{ url($bc[1]) }}" class="text-gray-900">
                                                        {{ $bc[0] }}
                                                    </a>
                                                    @else
                                                        {{ $bc }}
                                                    @endif
                                                </li>
                                                <!--end::Item-->
                                            @endforeach
                                            </ol>
                                            <!--end::Breadcrumb-->
                                            @endif
                                        </div>
                                        <!--end::Page Title-->
                                        @hasSection('subheader-menu')
                                        <!--begin::Actions-->
                                        <div class="d-flex align-items-center gap-2 gap-lg-3">
                                            @yield('subheader-menu')
                                        </div>
                                        <!--end::Actions-->
                                        @endif
                                    </div>
                                    <!--end::Toolbar wrapper-->
                                </div>
                                <!--end::Toolbar container-->
                            </div>
                            <!--end::Toolbar-->
                            @endif
                            <!--begin::Content-->
                            <div id="kt_app_content" class="app-content flex-column-fluid">
                                <!--begin::Content container-->
                                <div id="kt_app_content_container" class="app-container container-fluid">
                                    {{-- THIS IS THE FIX: Use {{ $slot }} for Blade components --}}
                                    {{ $slot }}
                                </div>
                                <!--end::Content container-->
                            </div>
                            <!--end::Content-->
                        </div>
                        <!--end::Content wrapper-->
                        <!--begin::Footer-->
                        <div id="kt_app_footer" class="app-footer">
                            <!--begin::Footer container-->
                            <div class="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
                                <!--begin::Copyright-->
                                <div class="text-gray-900 order-2 order-md-1">
                                    <span class="text-muted fw-semibold me-1">{{date('Y')}}&copy;</span>
                                    <a href="{{url('/')}}" target="_blank" class="text-muted text-hover-primary">PT MUBA GROUP</a>
                                </div>
                                <!--end::Copyright-->
                            </div>
                            <!--end::Footer container-->
                        </div>
                        <!--end::Footer-->
                    </div>
                    <!--end:::Main-->
                </div>
                <!--end::Wrapper-->
            </div>
            <!--end::Page-->
        </div>
        <!--end::App-->
        <!--begin::Scrolltop-->
        <div id="kt_scrolltop" class="scrolltop" data-kt-scrolltop="true">
            <i class="ki-outline ki-arrow-up"></i>
        </div>
        <!--end::Scrolltop-->
        <!--begin::Modals-->
        @stack('modal')
        <!--end::Modals-->
        <!--begin::Javascript-->
        <script>var hostUrl = "assets/";</script>
        <!--begin::Global Javascript Bundle(mandatory for all pages)-->
        <script src="{{asset('demo39/assets/plugins/global/plugins.bundle.js')}}"></script>
        <script src="{{asset('demo39/assets/js/scripts.bundle.js')}}"></script>
        <script src="{{asset('demo39/assets/plugins/custom/loadingOverlay/loadingoverlay.bundle.js')}}"></script>
        <script>
            Inputmask.extendAliases({
                'numeric': {
                    'groupSeparator': '.',
                    'radixPoint': ',',
                    'autoGroup': true,
                    'removeMaskOnSubmit': true,
                    'rightAlign': true,
                    'autoUnmask': true,
                    'unmaskAsNumber': true,
                },
                'decimal': {
                    'groupSeparator': '.',
                    'radixPoint': ',',
                    'autoGroup': true,
                    'removeMaskOnSubmit': true,
                    'rightAlign': true,
                    'autoUnmask': true,
                    'unmaskAsNumber': true,
                }
            })

            $.ajaxSetup({
                headers:{
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'X-CTRL-ACTION': '{{ base64_encode(app('request')->route()->getAction()['controller'] ?? '') }}'
                }
            });

            const swal_confirm_delete = (deleteFunction, title, text) => {
                Swal.fire({
                    title: title,
                    text: "Are you sure?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes!",
                    cancelButtonText: "Cancel"
                }).then((result) => {
                    if(result.value){
                        deleteFunction()
                    }
                })
            }

            const swal_confirm_deleteConfirm = (deleteFunction, title, text) => {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Yes!",
                    cancelButtonText: "Cancel"
                }).then(function (result) {
                    if (result.value) {
                        deleteFunction();
                    }
                });
            }

            const AtrBlockUI = function(){
                return {
                    block: function(target, options){
                        $(target).LoadingOverlay('show');
                    },
                    unblock: function(target, options){
                        $(target).LoadingOverlay('hide', true);
                    }
                }
            }();
        </script>
        <!--end::Global Javascript Bundle-->
        <!--begin::Vendors Javascript(used for this page only)-->
        @yield('vendor-js')
        <!--end::Vendors Javascript-->
        <!--begin::Custom Javascript(used for this page only)-->
        @stack('js')
        <!--end::Custom Javascript-->
        <!--end::Javascript-->
    </body>
    <!--end::Body-->
</html>
