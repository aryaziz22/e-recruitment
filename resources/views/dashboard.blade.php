@extends('layout.main')
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Dashboard</h3>
                </div>
                <div class="card-body">
                    {{auth()->user()->name}},
                    You're logged in!
                </div>
            </div>
        </div>
    </div>
@endsection
