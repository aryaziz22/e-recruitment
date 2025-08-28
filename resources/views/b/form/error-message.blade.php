<!--begin::Alert-->
<div class="alert alert-danger d-flex align-items-center p-5">
    <!--begin::Icon-->
    <i class="ki-duotone ki-shield-cross fs-2hx text-danger me-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
    <!--end::Icon-->

    <!--begin::Wrapper-->
    <div class="d-flex flex-column">
        @foreach ($errors->all() as $error)
        <!--begin::Content-->
        <span>{{$error}}</span>
        <!--end::Content-->
        @endforeach
    </div>
    <!--end::Wrapper-->
</div>
<!--end::Alert-->