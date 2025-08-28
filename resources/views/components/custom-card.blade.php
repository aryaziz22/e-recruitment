@props([
    'title',
    'action' => null,
    'collapsible' => false,
    'collapseId' => null,
    'collapsed' => true,
])
<div class="custom-card">
    <div class="custom-card-header px-3 py-2 d-flex justify-content-between align-items-center">
        @if($collapsible && $collapseId)
            {{-- Title is a link to trigger collapse --}}
            <a class="fw-semibold fs-5 collapse-trigger @if($collapsed) collapsed @endif" data-bs-toggle="collapse" href="#{{ $collapseId }}" role="button" aria-expanded="{{ $collapsed ? 'false' : 'true' }}" aria-controls="{{ $collapseId }}">
                <i class="bi bi-chevron-up me-2 card-title-icon text-white"></i>
                <i class="bi bi-chevron-down me-2 card-title-icon text-white"></i>
                {!! $title !!}
            </a>
        @else
            {{-- Title is a static span --}}
            <span class="fw-semibold fs-5">{!! $title !!}</span>
        @endif
        
        @if(isset($action))
            <span>{!! $action !!}</span>
        @endif
    </div>

    {{-- REVISED BODY SECTION --}}
    @if($collapsible && $collapseId)
        {{-- For collapsible cards, the collapse div wraps the card body --}}
        <div class="collapse @if(!$collapsed) show @endif" id="{{ $collapseId }}">
            <div class="custom-card-body">
                {{ $slot }}
            </div>
        </div>
    @else
        {{-- For non-collapsible cards, the body is displayed directly --}}
        <div class="custom-card-body">
            {{ $slot }}
        </div>
    @endif
</div>
