@php
    if(!isset($size)){
        $size = 'md';
    }
    $varname = $varname ?? \App\Http\Controllers\Utils\ViewUtil::dashesToCamelCase($id ?? 'modal');
@endphp
<div class="modal" data-modal="false"
    @if (isset($backdrop))
    data-modal-backdrop-static="true"
    @endif
    id="{{ $id ?? '' }}">
    <div class="modal-content modal-center-y"
        @if ($size == 'lg')
            style="max-width: 1100px"
        @elseif ($size == 'md')
            style="max-width: 800px"
        @elseif ($size == 'sm')
            style="max-width: 400px"
        @endif
        >
        <div class="modal-header">
            <h3 class="modal-title">
                {{$title ?? ''}}
            </h3>
            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true">
                <i class="ki-outline ki-cross">
                </i>
            </button>
        </div>
        <div class="modal-body">
            {{$slot}}
        </div>
        @if (isset($footer))
        <div class="modal-footer justify-end">
            {!!$footer!!}
            @if(isset($button) && $button == true)
                <button type="button" class="save btn btn-primary">
                    Save
                </button>
            @endif
        </div>
        @endif
    </div>
</div>
@push('scripts')
    <script>
        // Modal toggle element
        const {{ $varname . 'Element' }} = document.querySelector('#{{$id}}');

        // Configuration options(optional)
        const {{ $varname . 'Options' }} = {
            backdropStatic: true,
            persistent: true
        };

        // Initialize object
        const {{ $varname }} = new KTModal({{ $varname . 'Element' }}, {{ $varname . 'Options' }});
    </script>
@endpush
