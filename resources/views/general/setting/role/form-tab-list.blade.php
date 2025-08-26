<div class="row">
    <div class="col-md-3" style="border-right: 1px solid #e8e8e9;max-height: 400px; overflow-y: auto">
        <ul class="nav flex-column nav-pills" id="role-list-{{str_replace(' ', '-', strtolower($m->menu_name))}}" role="tablist">
            @foreach($permission as $i => $m)
                <li class="nav-item">
                    <a class="nav-link {{$i == 0 ? 'active' : ''}}" data-bs-toggle="tab" href="#list-{{str_replace(' ', '-', strtolower($m->menu_name))}}" role="tab">{{$m->menu_name}}</a>
                </li>
            @endforeach
        </ul>
    </div>
    <div class="col-md-9">
        <div class="tab-content roleitem-tabcontent">
            @foreach($permission as $i => $m)
                <div class="tab-pane {{$i == 0 ? 'show active' : ''}}" id="list-{{str_replace(' ', '-', strtolower($m->menu_name))}}" role="tabpanel">
                    <div class="my-2">
                    <a href="#!" class="checkallsubitem" >Check All Item</a> / <a href="#!" class="uncheckallsubitem">Uncheck All Item</a>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            @foreach($m->permission as $i => $roleItem)
                                @if($i % 2 == 0)
                                    @component('b.form.checkbox', [
                                            'model' => $roleItem,
                                            'attr' => $roleItem->name,
                                            'name' => 'permissions[]',
                                            'label' => ucfirst($roleItem->action),
                                            'value' => $roleItem->name,
                                            'wrapper'=> ['col-md-12'],
                                            'class' => 'checkboxitem',
                                            'checked' => in_array($roleItem->name, $model->permissions->pluck('name')->toArray()),
                                        ])
                                    @endcomponent
                                @endif
                            @endforeach
                        </div>
                        <div class="col-md-6">
                            @foreach($m->permission as $i => $roleItem)
                                @if($i % 2 == 1)
                                    @component('b.form.checkbox', [
                                        'model' => $roleItem,
                                        'attr' => $roleItem->name,
                                        'name' => 'permissions[]',
                                        'label' => ucfirst($roleItem->action),
                                        'value' => $roleItem->name,
                                        'wrapper'=> ['col-md-12'],
                                        'class' => 'checkboxitem',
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
