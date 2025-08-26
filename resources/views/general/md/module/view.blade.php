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
            <h3 class="card-title">{{$pageTitle}} - View: {{$model->description}}</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', [
                    'errors' => $errors
                ])
                @endcomponent
            @endif
            <div class="row">
                <div class="col-md-6">
                    @component('b.form.input',[
                        'model' => $model,
                        'attr' => 'name',
                        'readonly' => true,
                        'required' => true,
                        ])
                    @endcomponent
                </div>

                <div class="col-md-6">
                    @component('b.form.input',[
                        'model' => $model,
                        'attr' => 'table_name',
                        'required' => true,
                        'readonly' => true,
                        ])
                    @endcomponent
                </div>

                <div class="col-md-6">
                    @component('b.form.textarea',[
                        'model' => $model,
                        'attr' => 'description',
                        'required' => true,
                        'readonly' => true,
                        'ext' => [
                            'data-kt-autosize' => 'true',
                        ],
                    ])
                    @endcomponent
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <table id="line-item" class="table table-bordered table-hover table-sm" style="margin-top: 1em">
                        <thead>
                            <tr style="word-wrap: break-word;">
                                <th>Name</th>
                                <th>Column Reference</th>
                                <th>Table Parameter</th>
                                <th>Column Parameter</th>
                                <th>Column Value Parameter</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->line as $i => $line)
                                <tr>
                                    <td>{{$line->name}}</td>
                                    <td>{{$line->column_reference}}</td>
                                    <td>{{$line->table_name}}</td>
                                    <td>{{$line->column_name}}</td>
                                    <td>{{$line->column_value}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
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
