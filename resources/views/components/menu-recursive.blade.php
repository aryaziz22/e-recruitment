@php
    if(!isset($sub)){
        $sub = false;
    }
@endphp
@foreach ($menu as $i => $m)
    @if(!isset($m->visible) || (isset($m->visible) && in_array($m->visible, $permissionList)))
        @if(!empty($m->sub))
        <div class="menu-item muba-item {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'active' : ''}}" data-menu-item-toggle="accordion" data-menu-item-trigger="click">
            <div class="menu-link {{ $sub ? '' : 'gap-2.5' }} py-2 px-2.5 rounded-md border border-transparent menu-item-active:border-gray-200 menu-item-active:bg-light menu-link-hover:bg-light menu-link-hover:border-gray-200">
        @else
        <div class="menu-item muba-item {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'active' : ''}}">
            <a class="menu-link {{ $sub ? '' : 'gap-2.5' }} py-2 px-2.5 rounded-md border border-transparent menu-item-active:border-gray-200 menu-item-active:bg-light menu-link-hover:bg-light menu-link-hover:border-gray-200" href="{{ isset($m->url) ? url($m->url) : '#' }}">
        @endif
                @if (!empty($m->icon))
                <span class="menu-icon items-start text-lg text-gray-600 menu-item-active:text-gray-800 menu-item-here:text-gray-800 menu-item-show:text-gray-800 menu-link-hover:text-gray-800 dark:menu-item-active:text-gray-900 dark:menu-item-here:text-gray-900 dark:menu-item-show:text-gray-900 dark:menu-link-hover:text-gray-900">
                    <i class="{{$m->icon}}">
                    </i>
                </span>
                @endif
                <span class="menu-title text-sm text-gray-800 font-medium menu-item-here:text-gray-900 menu-item-show:text-gray-900 menu-link-hover:text-gray-900">
                    {{ $m->text }}
                </span>
                @if(!empty($m->sub))
                <span class="menu-arrow text-gray-600 menu-item-here:text-gray-800 menu-item-show:text-gray-800 menu-link-hover:text-gray-800">
                    <i class="ki-filled ki-down text-xs menu-item-show:hidden">
                    </i>
                    <i class="ki-filled ki-up text-xs hidden menu-item-show:inline-flex">
                    </i>
                </span>
                @endif
        @if(!empty($m->sub))
            </div>
            <div class="menu-accordion muba-accordion gap-px ps-7">
                <x-menu-recursive :menu="$m->sub" :sub="true" :permission-list="$permissionList" :left-menu-active="$leftMenuActive"></x-menu-recursive>
            </div>
        </div>
        @else
            </a>
        </div>
        @endif
    @endif
@endforeach
