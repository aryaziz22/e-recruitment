@php
    $menu = require resource_path() . '/views/layout/main-menu-left-list.php';
    $permissionList = auth()->user()->getAllPermissions()->pluck('name')->toArray();
    // PENAMBAHAN: Definisikan variabel $leftMenuActive di sini
    // Jika variabel ini sudah ada dari controller, baris ini bisa disesuaikan.
    // Jika tidak, kita bisa mengambilnya dari URL saat ini.
    $leftMenuActive = isset($leftMenuActive) ? $leftMenuActive : request()->path();
@endphp
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}"
    data-kt-drawer-overlay="true" data-kt-drawer-width="250px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
    <div class="app-sidebar-wrapper">
        <div id="kt_app_sidebar_wrapper" class="hover-scroll-y my-5 my-lg-2 mx-4"
            data-kt-scroll="true" data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_header" data-kt-scroll-wrappers="#kt_app_sidebar_wrapper"
            data-kt-scroll-offset="5px">
            <ul id="kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false"
                class="atr-menu app-sidebar-menu-primary menu menu-column menu-rounded menu-sub-indention menu-state-bullet-primary px-3 mb-5">
                {{-- PERBAIKAN: Kirim variabel $leftMenuActive ke file recursive --}}
                @include('layout.main-menu-left-recursive', ['menu' => $menu, 'leftMenuActive' => $leftMenuActive])
            </ul>
        </div>
    </div>
</div>
@push('js')
<script>
    function checkActiveMenu() {
        $('ul#kt_app_sidebar_menu').each(function () {
            var $ul = $(this);
            $ul.find('li').each(function (e) {
                if ($(this).hasClass('show')) {
                    $(this).parents('li').addClass('here show');
                }
            });

        });
    }
    checkActiveMenu();

    function removeMenuWithoutChild(){
        $('ul.atr-menu').each(function(){
            var $ul = $(this);
            if($ul.find('li').length == 0){
                $ul.closest('li').remove();
                removeMenuWithoutChild();
            }
        });
    }
    removeMenuWithoutChild();
</script>
@endpush
