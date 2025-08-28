@extends('layout.main')
@section('vendor-css')
    <link rel="stylesheet" href="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.css')}}">
@endsection
@section('vendor-js')
    <script src="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{$pageTitle}}</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', [
                    'errors' => $errors
                ])
                @endcomponent
            @endif
            <form action="{{url()->current()}}" id="form-mm_setting" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <h6>Costing Method</h6>
                        <div class="separator mb-5"></div>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.select', [
                            'model' => $model,
                            'attr' => 'cost_method',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'value' => ['','AVG','LIFO','FIFO'],
                            'options' => ['Choose an option','AVG','LIFO','FIFO'],
                            'required' => true,
                            'selected' => 'AVG',
                            'disabled' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.select', [
                            'model' => $model,
                            'attr' => 'cost_method_scope',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'value' => ['','1','2','3'],
                            'options' => ['Choose an option','Company / Material Code','Warehouse','Storage Location'],
                            'required' => true,
                            'selected' => '2',
                            'disabled' => true,
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h6>Material & Service</h6>
                        <div class="separator mb-5"></div>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.select', [
                            'model' => $model,
                            'attr' => 'map_matacc_to_category',
                            'wrapper' => ['col-md-4', 'col-md-8 align-self-center'],
                            'value' => ['0','1','2','3'],
                            'options' => ['Material','Material Category','Material Sub Category','Material Classification'],
                            'required' => true,
                            'selected' => '0',
                            'disabled' => true,
                        ])
                        @endcomponent

                        @component('b.form.checkbox', [
                            'model' => $model,
                            'attr' => 'valuation_override',
                            'wrapper' => ['col-md-8'],
                            'value' => 1,
                            'labelExt' => ['style' => 'font-size:12px;'],
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.select', [
                            'model' => $model,
                            'attr' => 'map_srvacc_to_category',
                            'wrapper' => ['col-md-4', 'col-md-8 align-self-center'],
                            'value' => ['0','1','2'],
                            'options' => ['Service','Service Category','Service Sub Category'],
                            'required' => true,
                            'selected' => '0',
                            'disabled' => true,
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-end">
                        @component('b.form.button', [
                            'text' => 'Save',
                            'class' => 'btn-success',
                            'type' => 'submit',
                            'id' => 'btn-submit'
                        ])
                        @endcomponent
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('modal')

@endpush
@push('js')
    <script>

    </script>
@endpush
