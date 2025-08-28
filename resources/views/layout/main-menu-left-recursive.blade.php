@php
    if(!isset($sub)){
        $sub = false;
    }
@endphp
@foreach($menu as $i=>$m)
    @if (!isset($m->visible) || (isset($m->visible) && (auth()->user()->isAdmin || in_array($m->visible, $permissionList))))
    <!--begin:Menu item-->
    <li
        @if (!empty($m->sub))
        data-kt-menu-trigger="click"
        @endif
        class="menu-item {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'show' : ''}} {{!empty($m->sub) ? 'menu-accordion' : ''}}">
        <!--begin:Menu link-->
        @if (isset($m->url) && $m->url != '#')
        <a class="menu-link {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'active' : ''}}" href="{{url($m->url)}}">
        @else
        <span class="menu-link {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'active' : ''}}">
        @endif
            @if (!empty($m->icon))
            <span class="menu-icon">
                <i class="{{$m->icon}} fs-2"></i>
            </span>
            @else
            <span class="menu-bullet">
                <span class="bullet {{empty($m->sub) ? 'bullet-dot' : ''}}"></span>
            </span>
            @endif
            <span class="menu-title">{{$m->text}}</span>
            @if (!empty($m->sub))
            <span class="menu-arrow"></span>
            @endif
        @if (isset($m->url) && $m->url != '#')
        </a>
        @else
        </span>
        @endif
        <!--end:Menu link-->
        @if (!empty($m->sub))
        <!--begin:Menu sub-->
        <ul class="atr-menu menu-sub menu-sub-accordion">
            @include('layout.main-menu-left-recursive', ['menu' => $m->sub, 'sub' => true])
        </ul>
        <!--end:Menu sub-->
        @endif
    </li>
    <!--end:Menu item-->
    @endif
@endforeach
