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
                    <div class="py-3">
                        <a href="#!" class="checkallsub">Check All {{$m->parent_menu}}</a> / <a href="#!" class="uncheckallsub">Uncheck All {{$m->parent_menu}}</a>
                    </div>
                    @include('general.setting.role.form-tab-list', ['permission' => $m->child])
                </div>
            @endforeach
        </div>
    </div>
</div>
