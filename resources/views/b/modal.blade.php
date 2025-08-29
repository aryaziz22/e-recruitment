<div id="{{$id ?? ''}}" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg {{ $class ?? '' }}" role="document" style="max-width:{{$width ?? '80%'}};">
        <div class="modal-content" style="{{isset($height) ? 'min-height:860px' : ''}}">
            <div class="modal-header">
                <h5 class="modal-title">{{$title ?? ''}}</h5>
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
                <!--end::Close-->
            </div>
            <div class="modal-body">
                {{$slot}}
            </div>
            @if(isset($footer))
            <div class="modal-footer">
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
</div>
