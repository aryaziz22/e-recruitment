@php
    if(!isset($sub)){
        $sub = false;
    }
@endphp
@foreach($menu as $i=>$m)
    {{-- Cek jika item adalah sebuah 'heading' --}}
    @if (isset($m->type) && $m->type == 'heading')
    <li class="menu-item mt-4 mb-1">
        <div class="menu-content ps-2">
            <span class="menu-heading fw-semibold text-uppercase fs-8 text-gray-500" style="letter-spacing: 1px; font-size: 11px;">{{ $m->text }}</span>
        </div>
    </li>
    @else
    {{-- Cek visibilitas berdasarkan peran pengguna --}}
    @if ( !isset($m->visible) || (isset($m->visible) && $m->visible == '') || (isset($m->visible) && (auth()->user()->hasRole('admin') || in_array($m->visible, $permissionList))) )
    <!--begin:Menu item-->
    <li
        @if (!empty($m->sub))
        data-kt-menu-trigger="click"
        @endif
        class="menu-item {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'show' : ''}} {{!empty($m->sub) ? 'menu-accordion' : ''}}">
        <!--begin:Menu link-->
        @if (isset($m->url) && $m->url != '#')
        <a class="menu-link d-flex align-items-center px-3 py-2 rounded-2 {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'active bg-gray-100 fw-bold text-dark' : 'text-gray-700'}}" href="{{url($m->url)}}" style="gap: 10px;">
        @else
        <span class="menu-link d-flex align-items-center px-3 py-2 rounded-2 {{isset($m->url) && currentPage($m->url, $leftMenuActive) ? 'active bg-gray-100 fw-bold text-dark' : 'text-gray-700'}}" style="gap: 10px;">
        @endif
            {{-- LOGIKA IKON DAN BULLET --}}
            @if (!empty($m->icon))
            <span class="menu-icon me-2" style="width: 22px; display: flex; align-items: center; justify-content: center;">
                @if (strpos(trim($m->icon), '<svg') === 0)
                    {!! $m->icon !!}
                @else
                    <i class="{{$m->icon}} fs-5"></i>
                @endif
            </span>
            @elseif (!$sub)
            <span class="menu-bullet me-2">
                <span class="bullet {{empty($m->sub) ? 'bullet-dot' : ''}}"></span>
            </span>
            @endif
            <span class="menu-title small">{{$m->text}}</span>
            @if (!empty($m->sub))
            <span class="menu-arrow ms-auto"></span>
            @endif
        @if (isset($m->url) && $m->url != '#')
        </a>
        @else
        </span>
        @endif
        <!--end:Menu link-->
        @if (!empty($m->sub))
        <!--begin:Menu sub-->
        <ul class="atr-menu menu-sub menu-sub-accordion ms-2">
            {{-- Pastikan semua variabel yang dibutuhkan diteruskan --}}
            @include('layout.main-menu-left-recursive', ['menu' => $m->sub, 'sub' => true, 'leftMenuActive' => $leftMenuActive, 'permissionList' => $permissionList])
        </ul>
        <!--end:Menu sub-->
        @endif
    </li>
    <!--end:Menu item-->
    @endif
    @endif
@endforeach
