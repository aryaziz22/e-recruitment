@extends('layout.main')
@section('subheader-menu')
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl),
        'class' => 'btn-secondary',
        'text'=>'<i class="fa fa-angle-left"></i> Back',
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl.'/edit').'/'.$model->id,
        'class' => 'btn-primary',
        'text'=>'<i class="fa fa-pencil-alt"></i> Edit',
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => 'javascript:void(0)',
        'class' => 'btn-danger',
        'text'=>'<i class="fa fa-trash"></i> Delete',
        'ext' => ['onclick' => 'del(\''.$model->id.'\')']
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl.'/create'),
        'class' => 'btn-success',
        'text'=>'<i class="fa fa-plus"></i> Create New',
    ])
    @endcomponent
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{$pageTitle}} - View: {{$model->name}}</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', ['errors' => $errors])
                @endcomponent
            @endif

            <form id="form" method="POST" action="{{url()->current()}}" data-parsley-validate>
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'name',
                            'required' => true,
                            'readonly' => true,
                            'ext' => [
                                'autocomplete' => 'false',
                            ]
                        ])
                        @endcomponent

                        @component('b.form.textarea', [
                            'model' => $model,
                            'attr' => 'description',
                            'readonly' => true,
                            'ext' => [
                                'data-kt-autosize' => 'true'
                            ]
                        ])
                        @endcomponent
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-12" id="role-item-section">
                        <ul class="nav nav-tabs" id="role-tab" role="tablist">
                            @foreach($permission as $i => $m)
                                <li class="nav-item">
                                    <a class="nav-link {{$i == 0 ? 'active' : ''}}" data-bs-toggle="tab" href="#tab-{{str_replace(' ', '-', strtolower($m->parent_menu))}}" role="tab">{{$m->parent_menu}}</a>
                                </li>
                            @endforeach
                        </ul>
                        <div class="card border-top-0 shadow-none rounded-0">
                            <div class="card-body">
                                <div class="tab-content role-tabcontent">
                                    @foreach($permission as $i => $m)
                                        <div class="tab-pane {{$i == 0 ? 'show active' : ''}}" id="tab-{{str_replace(' ', '-', strtolower($m->parent_menu))}}" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-3" style="border-right: 1px solid #e8e8e9;max-height: 400px; overflow-y: auto">
                                                    <ul class="nav flex-column nav-pills" id="role-list-{{str_replace(' ', '-', strtolower($m->menu_name))}}" role="tablist">
                                                        @foreach($m->child as $j => $p)
                                                            <li class="nav-item">
                                                                <a class="nav-link {{$j == 0 ? 'active' : ''}}" data-bs-toggle="tab" href="#list-{{str_replace(' ', '-', strtolower($p->menu_name))}}" role="tab">{{$p->menu_name}}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                                <div class="col-md-9">
                                                    <div class="tab-content roleitem-tabcontent">
                                                        @foreach($m->child as $j => $p)
                                                            <div class="tab-pane {{$j == 0 ? 'show active' : ''}}" id="list-{{str_replace(' ', '-', strtolower($p->menu_name))}}" role="tabpanel">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        @foreach($p->permission as $index => $roleItem)
                                                                            @if($index % 2 == 0)
                                                                                @component('b.form.checkbox', [
                                                                                        'model' => $roleItem,
                                                                                        'attr' => $roleItem->name,
                                                                                        'name' => 'permissions[]',
                                                                                        'label' => ucfirst($roleItem->action),
                                                                                        'value' => $roleItem->name,
                                                                                        'wrapper'=> ['col-md-12'],
                                                                                        'class' => 'checkboxitem',
                                                                                        'disabled' => true,
                                                                                        'checked' => in_array($roleItem->name, $model->permissions->pluck('name')->toArray()),
                                                                                    ])
                                                                                @endcomponent
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        @foreach($p->permission as $index => $roleItem)
                                                                            @if($index % 2 == 1)
                                                                                @component('b.form.checkbox', [
                                                                                    'model' => $roleItem,
                                                                                    'attr' => $roleItem->name,
                                                                                    'name' => 'permissions[]',
                                                                                    'label' => ucfirst($roleItem->action),
                                                                                    'value' => $roleItem->name,
                                                                                    'wrapper'=> ['col-md-12'],
                                                                                    'class' => 'checkboxitem',
                                                                                    'disabled' => true,
                                                                                    'checked' => in_array($roleItem->name, $model->permissions->pluck('name')->toArray()),
                                                                                ])
                                                                                @endcomponent
                                                                            @endif
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
            </form>
        </div>
    </div>
@endsection
@push('js')
<script>
    const del = (id) => {
        swal_confirm_delete(function(){
            AtrBlockUI.block('body');
            $.ajax({
                url: `{{url($pageUrl)}}/${id}`,
                method: 'DELETE',
                success: function(){
                    toastr.success('Data berhasil dihapus.');
                    window.location = '{{url($pageUrl)}}';
                },
                error: function (response) {
                    Swal.fire('',response.responseJSON.message,'error');
                },
                complete: function () {
                    AtrBlockUI.unblock('body')
                }
            })
        });
    }
</script>
@endpush
