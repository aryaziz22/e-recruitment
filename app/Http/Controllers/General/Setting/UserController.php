<?php

namespace App\Http\Controllers\General\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\General\Setting\User\NewUserFormRequest;
use App\Http\Requests\General\Setting\User\UpdateUserFormRequest;
use App\Models\General\User;
use App\Services\General\Setting\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class UserController extends Controller
{
    public $pageUrl = 'general/setting/user';
    public $pageTitle = 'User';
    public $pageSubtitle = 'Manage Users.';
    public $leftMenuActive = 'general/setting/user';
    public $pageBreadcrumb = [
        'General',
        'Setting',
        ['User', 'general/setting/user']
    ];

    public function __construct(protected UserService $userService) {
        parent::__construct();
    }

    public function route_web() {
        Route::group(['prefix' => $this->pageUrl,'middleware' => 'auth'], function(){
            Route::get('/', [UserController::class, 'index']);
            Route::get('create', [UserController::class, 'create']);
            Route::post('create', [UserController::class, 'store']);
            Route::get('edit/{id}', [UserController::class, 'edit']);
            Route::post('edit/{id}', [UserController::class, 'update']);
            Route::get('{id}', [UserController::class, 'view']);
            Route::delete('{id}', [UserController::class, 'delete']);
        });
    }

    public function index() {
        return view('general.setting.user.index');
    }

    public function create() {
        $model = new User();
        return view('general.setting.user.form', compact('model'));
    }

    public function edit($id) {
        $model = (new User())->findUserByID($id);
        return view('general.setting.user.form', compact('model'));
    }

    public function view($id) {
        $model = (new User())->findUserByID($id);
        return view('general.setting.user.view', compact('model'));
    }

    public function store(NewUserFormRequest $request) : RedirectResponse {
        $model = $this->userService->store($request->validated());

        return redirect($this->pageUrl.'/'.$model->id);
    }
    
    public function update(UpdateUserFormRequest $request) : RedirectResponse {
        $model = $this->userService->update($request->validated());

        return redirect($this->pageUrl.'/'.$model->id);
    }

    public function delete($id) : JsonResponse {
        $this->userService->destroy($id);

        return response()->json('', 200);
    }
}
