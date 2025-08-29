<!DOCTYPE html>
<html class="h-full" data-theme="true" data-theme-mode="light" dir="ltr" lang="en">

<head>
    <base href="../../">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport" />
    <meta content="ERP - PT MUBA GROUP" name="description" />

    <title>ERP - PT MUBA GROUP</title>
    <link href="{{ asset('assets/media/app/apple-touch-icon.png') }}" rel="apple-touch-icon" sizes="180x180" />
    <link href="{{ asset('assets/media/app/favicon-32x32.png') }}" rel="icon" sizes="32x32" type="image/png" />
    <link href="{{ asset('assets/media/app/favicon-16x16.png') }}" rel="icon" sizes="16x16" type="image/png" />
    <link href="{{ asset('assets/media/images/favicon.ico') }}" rel="shortcut icon" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <link href="{{ asset('assets/vendors/apexcharts/apexcharts.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendors/keenicons/styles.bundle.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/vendors/select2/dist/css/select2.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/styles.css') }}" rel="stylesheet" />
    @yield('vendor-css')
    <style>
        /* css select2 */
        .select2-container .select2-selection--single {
            height: 40px;
            width: 101.2%;
            border: 1px solid #dbdfe9;
            border-radius: 5px;
            font-size: 13px;
            font-weight: 500;
        }

        .select2-container .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            padding-left: 12px;
        }

        .select2-container .select2-selection--single .select2-selection__arrow {
            height: 36px;
        }

        .select2-container--default .select2-results__option {
            /* font-family: Arial, sans-serif; */
            font-size: 14px;
            color: rgb(105, 105, 105);
        }

        .select2-container--default .select2-results__option--highlighted[aria-selected] {
            background-color: #007bff;
            color: #fff;
            font-weight: bold;
        }

        /* css sidebar submenu */
        .menu-accordion .menu-title {
            font-size: 13px;
            color: #4b5563;
            ;

        }

        .menu-item-active .menu-title,
        .menu-item-here .menu-title,
        .menu-item-show .menu-title,
        .menu-link-hover:hover .menu-title {
            color: #111827;
        }
    </style>
    @stack('styles')
</head>

<body
    class="antialiased flex h-full text-base text-gray-700 [--tw-page-bg:#F6F6F9] [--tw-page-bg-dark:var(--tw-coal-200)] [--tw-content-bg:var(--tw-light)] [--tw-content-bg-dark:var(--tw-coal-500)] [--tw-content-scrollbar-color:#e8e8e8] [--tw-header-height:60px] [--tw-sidebar-width:270px] bg-[--tw-page-bg] dark:bg-[--tw-page-bg-dark] lg:overflow-hidden">
    <script>
        const defaultThemeMode = 'light'; // light|dark|system
        let themeMode;

        if (document.documentElement) {
            if (localStorage.getItem('theme')) {
                themeMode = localStorage.getItem('theme');
            } else if (document.documentElement.hasAttribute('data-theme-mode')) {
                themeMode = document.documentElement.getAttribute('data-theme-mode');
            } else {
                themeMode = defaultThemeMode;
            }

            if (themeMode === 'system') {
                themeMode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            // document.documentElement.classList.add(themeMode);
        }
    </script>
    <div class="flex grow">
        <header
            class="flex lg:hidden items-center fixed z-10 top-0 start-0 end-0 shrink-0 bg-[--tw-page-bg] dark:bg-[--tw-page-bg-dark] h-[--tw-header-height]"
            id="header">
            <div class="container-fixed flex items-center justify-between flex-wrap gap-3">
                <a href="/">
                    <img class="dark:hidden min-h-[30px]" src="{{ asset('assets/media/app/mini-logo-gray.svg') }}" />
                    <img class="hidden dark:block min-h-[30px]"
                        src="{{ asset('assets/media/app/mini-logo-gray-dark.svg') }}" />
                </a>
                <button class="btn btn-icon btn-light btn-clear btn-sm -me-2" data-drawer-toggle="#sidebar">
                    <i class="ki-filled ki-menu">
                    </i>
                </button>
            </div>
        </header>
        <div class="fixed top-0 bottom-0 z-20 hidden lg:flex flex-col shrink-0 w-[--tw-sidebar-width] bg-[--tw-page-bg] dark:bg-[--tw-page-bg-dark]"
            data-drawer="true" data-drawer-class="drawer drawer-start flex top-0 bottom-0"
            data-drawer-enable="true|lg:false" id="sidebar">
            <div id="sidebar_header">
                <div class="flex items-center gap-2.5 px-3.5 h-[70px]">
                    <a href="/">
                        {{-- <img class="dark:hidden h-[42px]"
                            src="{{asset('assets/media/app/mini-logo-circle.svg')}}" />
                        <img class="hidden dark:inline-block h-[42px]"
                            src="{{asset('assets/media/app/mini-logo-circle-dark.svg')}}" /> --}}
                        <img class="dark:hidden h-[42px]" src="{{ asset('assets/media/images/logobataa.png') }}" />
                    </a>
                    <div class="menu menu-default grow" data-menu="true">
                        <div class="menu-item grow" data-menu-item-offset="0px, 15px"
                            data-menu-item-placement="bottom-start" data-menu-item-toggle="dropdown"
                            data-menu-item-trigger="hover">
                            <div class="menu-label text-gray-900 font-medium grow justify-between">
                                <span class="text-base font-medium text-gray-900 grow justify-start">
                                    PT MUBA GRUP
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <x-menu :left-menu-active="$leftMenuActive"></x-menu>
            <div class="flex flex-center justify-between shrink-0 ps-4 pe-3.5 mb-3.5" id="sidebar_footer">
                <div class="menu" data-menu="true">
                    <div class="menu-item" data-menu-item-offset="-10px, 15px" data-menu-item-placement="right-end"
                        data-menu-item-toggle="dropdown" data-menu-item-trigger="click|lg:click">
                        <div class="menu-toggle btn btn-icon rounded-full">
                            <img alt="" class="size-8 rounded-full justify-center border border-gray-500 shrink-0"
                                src="{{ asset('assets/media/avatars/gray/5.png') }}">
                            </img>
                        </div>
                        <div class="menu-dropdown menu-default light:border-gray-300 w-screen max-w-[250px]">
                            <div class="flex items-center justify-between px-5 py-1.5 gap-1.5">
                                <div class="flex items-center gap-2">
                                    <img alt="" class="size-9 rounded-full border-2 border-success"
                                        src="{{ asset('assets/media/avatars/300-2.png') }}">
                                    <div class="flex flex-col gap-1.5">
                                        <span class="text-sm text-gray-800 font-semibold leading-none">
                                            {{ Auth::user()->name }}
                                        </span>
                                        <a class="text-xs text-gray-600 hover:text-primary font-medium leading-none"
                                            href="html/demo6/account/home/get-started.html">
                                            {{ Auth::user()->email }}
                                        </a>
                                    </div>
                                    </img>
                                </div>
                            </div>
                            <div class="menu-separator">
                            </div>
                            <div class="flex flex-col">
                                <div class="menu-item">
                                    <a class="menu-link" href="html/demo6/account/home/user-profile.html">
                                        <span class="menu-icon">
                                            <i class="ki-filled ki-profile-circle">
                                            </i>
                                        </span>
                                        <span class="menu-title">
                                            My Profile
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <div class="menu-separator">
                            </div>
                            <div class="flex flex-col">
                                <div class="menu-item mb-0.5">
                                    <div class="menu-link">
                                        <span class="menu-icon">
                                            <i class="ki-filled ki-moon">
                                            </i>
                                        </span>
                                        <span class="menu-title">
                                            Dark Mode
                                        </span>
                                        <label class="switch switch-sm">
                                            <input data-theme-state="dark" data-theme-toggle="true" name="check"
                                                type="checkbox" value="1" />
                                        </label>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <div class="menu-item px-4 py-1.5">
                                        <a class="btn btn-sm btn-light justify-center" :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();">
                                            {{ __('Log Out') }}
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-1.5">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="btn btn-icon btn-icon-lg size-8 hover:bg-light hover:text-primary text-gray-600"
                            :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                            <i class="ki-filled ki-exit-right">
                            </i>
                        </a>
                    </form>
                </div>
            </div>
        </div>
        <div class="flex flex-col lg:flex-row grow pt-[--tw-header-height] lg:pt-0">
            <div
                class="flex flex-col grow items-stretch rounded-xl bg-[--tw-content-bg] dark:bg-[--tw-content-bg-dark] border border-gray-300 dark:border-gray-200 lg:ms-[--tw-sidebar-width] mt-0 lg:mt-[15px] m-[15px]">
                <div class="flex flex-col grow lg:scrollable-y-auto lg:[scrollbar-width:auto] lg:light:[--tw-scrollbar-thumb-color:var(--tw-content-scrollbar-color)] pt-5"
                    id="scrollable_content">
                    <main class="grow" role="content">
                        <div class="pb-5">
                            <div class="container-fixed flex items-center justify-between flex-wrap gap-3">
                                <div class="flex items-center flex-wrap gap-1 lg:gap-5">
                                    <h1 class="font-medium text-lg text-gray-900">{{ $pageTitle }}</h1>
                                </div>
                                <div class="flex items-center flex-wrap gap-1.5 lg:gap-3.5">
                                    <!-- <a class="btn btn-sm btn-light" href="html/demo6/account/home/get-started.html">
                                            <i class="ki-filled ki-exit-down !text-base">
                                            </i>
                                            Export
                                        </a> -->
                                </div>
                            </div>
                            <div class="container-fixed flex items-center justify-between flex-wrap gap-3 mt-2  ">
                                <div class="flex items-center gap-1 text-sm font-normal">
                                    <a class="text-gray-700 hover:text-primary" href="{{ url('/') }}">
                                        Home
                                    </a>
                                    @foreach ((array) $pageBreadcrumb as $i => $bc)
                                        @if ($i < count((array) $pageBreadcrumb) - 1)
                                            <span class="text-gray-400 text-sm">/</span>
                                        @endif
                                        @if (is_array($bc))
                                            <a class="{{ $i + 1 == count((array) $pageBreadcrumb) ? 'text-gray-900' : 'text-gray-700' }} hover:text-primary"
                                                href="{{ url($bc[1]) }}">
                                                {{ $bc[0] }}
                                            </a>
                                        @else
                                            <span
                                                class="{{ $i == count((array) $pageBreadcrumb) ? 'text-gray-900' : 'text-gray-700' }}">{{ $bc }}</span>
                                        @endif
                                    @endforeach

                                </div>
                            </div>
                        </div>
                        <div class="container-fixed">
                            {{ $slot }}
                        </div>
                    </main>
                    <footer class="footer">
                        <div class="container-fixed">
                            <div
                                class="flex flex-col md:flex-row justify-center md:justify-between items-center gap-3 py-5">
                                <div class="flex order-2 md:order-1 gap-2 font-normal text-2sm">
                                    <span class="text-gray-500">
                                        {{ date('Y') }}©
                                    </span>
                                    <a class="text-gray-600 hover:text-primary" href="/">
                                        PT MUBA GRUP
                                    </a>
                                </div>
                                <!-- <nav class="flex order-1 md:order-2 gap-4 font-normal text-2sm text-gray-600">
                                        <a class="hover:text-primary" href="https://keenthemes.com/metronic/tailwind/docs">
                                        Docs
                                        </a>
                                        <a class="hover:text-primary" href="https://1.envato.market/Vm7VRE">
                                        Purchase
                                        </a>
                                        <a class="hover:text-primary" href="https://keenthemes.com/metronic/tailwind/docs/getting-started/license">
                                        FAQ
                                        </a>
                                        <a class="hover:text-primary" href="https://devs.keenthemes.com">
                                        Support
                                        </a>
                                        <a class="hover:text-primary" href="https://keenthemes.com/metronic/tailwind/docs/getting-started/license">
                                        License
                                        </a>
                                    </nav> -->
                            </div>
                        </div>
                    </footer>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/js/core.bundle.js') }}"></script>
    <script src="{{ asset('assets/vendors/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/js/widgets/general.js') }}"></script>
    <script src="{{ asset('assets/vendors/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/select2/dist/js/select2.full.js') }}"></script>
    <script src="{{ asset('assets/vendors/inputmask/dist/inputmask.js') }}"></script>
    <script src="{{ asset('assets/vendors/inputmask/dist/bindings/inputmask.binding.js') }}"></script>
    <script src="{{ asset('assets/vendors/moment/min/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('assets/vendors/parsleyjs/dist/parsley.min.js') }}"></script>
    @yield('vendor-scripts')
    @stack('scripts')
</body>

</html>