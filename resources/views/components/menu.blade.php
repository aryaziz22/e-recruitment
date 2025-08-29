@php
    $menu = require resource_path() . '/views/layouts/menu-list.php';
    $permissionList = ['user.index', ''];
@endphp
<div class="flex items-stretch grow shrink-0 justify-center my-5" id="sidebar_menu">
    <div class="scrollable-y-auto light:[--tw-scrollbar-thumb-color:var(--tw-content-scrollbar-color)] grow" data-scrollable="true" data-scrollable-dependencies="#sidebar_header, #sidebar_footer" data-scrollable-height="auto" data-scrollable-offset="0px" data-scrollable-wrappers="#sidebar_menu">
        <div class="menu flex flex-col w-full gap-1.5 px-3.5" data-menu="true" data-menu-accordion-expand-all="false" id="sidebar_primary_menu">
            <x-menu-recursive :menu="$menu" :permission-list="$permissionList" :left-menu-active="$leftMenuActive"></x-menu-recursive>
        </div>
    </div>
</div>
<script>
    function checkActiveMenu(){
        var menu = document.getElementsByClassName('muba-item');
        for(var i = 0; i<menu.length; i++){
            const element = menu[i];
            if(element.classList.contains('active')){
                let parent = element.closest(['[data-menu-item-toggle="accordion"]']);
                parent.classList.add('show')
                parent.closest('.menu-accordion').closest('[data-menu-item-toggle="accordion"]').classList.add('show');
            }
        }
    }

    checkActiveMenu();

    function removeMenuWithoutChild(){
        var menu = document.getElementsByClassName('muba-accordion');
        for(var i = 0; i < menu.length; i++){
            const element = menu[i];
            if(element.children.length == 0){
                element.closest('[data-menu-item-toggle="accordion"]').remove();
                removeMenuWithoutChild()
            }
        }
    }

    removeMenuWithoutChild()
</script>
