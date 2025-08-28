@php
    if(!isset($sub)){
        $sub = false;
    }
@endphp
@foreach($menu as $i=>$m)
    {{-- Cek jika item adalah sebuah 'heading' --}}
    @if (isset($m->type) && $m->type == 'heading')
    <li class="menu-item pt-5">
        <div class="menu-content">
            <span class="menu-heading fw-bold text-uppercase fs-7">{{ $m->text }}</span>
        </div>
    </li>
    @else
    {{-- Jika bukan heading, gunakan kode asli untuk merender menu item --}}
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
            {{-- LOGIKA BARU UNTUK IKON DAN BULLET --}}
            @if (!empty($m->icon))
            <span class="menu-icon">
                {{-- Cek apakah ikon adalah string SVG atau nama kelas --}}
                @if (strpos(trim($m->icon), '<svg') === 0)
                    {!! $m->icon !!} {{-- Jika SVG, render kode HTML-nya langsung --}}
                @else
                    <i class="{{$m->icon}} fs-2"></i> {{-- Jika bukan, render sebagai ikon kelas --}}
                @endif
            </span>
            @elseif (!$sub) {{-- Hanya tampilkan bullet untuk item level atas yang tidak punya ikon --}}
            <span class="menu-bullet">
                <span class="bullet {{empty($m->sub) ? 'bullet-dot' : ''}}"></span>
            </span>
            @endif {{-- Untuk sub-menu yang tidak punya ikon, jangan render apa-apa --}}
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
    @endif
@endforeach
