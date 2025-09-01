@php
    $user = auth()->user();
    $menu = [];

    if ($user) {
        if ($user->hasRole('Pelamar')) {
            $menu = require resource_path('views/layout/main-menu-left-list-applicant.php');
        } else {
            $menu = require resource_path('views/layout/main-menu-left-list.php');
        }
    }

    $permissionList = $user && method_exists($user, 'getAllPermissions') ? $user->getAllPermissions()->pluck('name')->toArray() : [];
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
                {{-- Kirim semua variabel yang diperlukan ke file recursive --}}
                @include('layout.main-menu-left-recursive', ['menu' => $menu, 'leftMenuActive' => $leftMenuActive, 'permissionList' => $permissionList])
            </ul>
        </div>
    </div>
</div>
@push('js')
<script>
    // Fungsi ini menandai menu aktif dan parent-nya
    function checkActiveMenu() {
        $('ul#kt_app_sidebar_menu li.menu-item.show').parents('li.menu-item').addClass('here show');
    }

    // Fungsi ini menghapus menu item yang sub-menunya kosong
    function removeEmptyMenus() {
        while ($('ul.atr-menu:empty').length) {
            $('ul.atr-menu:empty').closest('li.menu-item').remove();
        }
    }

    // Panggil kedua fungsi setelah halaman dimuat
    $(document).ready(function() {
        checkActiveMenu();
        removeEmptyMenus();
    });
</script>
@endpush
