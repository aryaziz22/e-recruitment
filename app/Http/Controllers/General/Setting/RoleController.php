<?php

namespace App\Http\Controllers\General\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\General\Setting\Role\NewRoleFormRequest;
use App\Http\Requests\General\Setting\Role\UpdateRoleFormRequest;
use App\Models\General\Permission;
use App\Models\General\Role;
use App\Services\General\Setting\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class RoleController extends Controller
{
    public $pageUrl = 'general/setting/role';
    public $pageTitle = 'Role';
    public $leftMenuActive = 'general/setting/role';
    public $pageBreadcrumb = [
        'General',
        'Setting',
        ['Role', 'general/setting/role']
    ];

    public function __construct(protected RoleService $workflowConfigService)
    {
        parent::__construct();
    }

    public function route_web()
    {
        Route::group(['prefix' => $this->pageUrl, 'middleware' => 'auth'], function () {
            Route::get('/', [RoleController::class, 'index']);
            Route::get('create', [RoleController::class, 'create']);
            Route::post('create', [RoleController::class, 'store']);
            Route::get('edit/{id}', [RoleController::class, 'edit']);
            Route::post('edit/{id}', [RoleController::class, 'update']);
            Route::get('{id}', [RoleController::class, 'view']);
            Route::delete('{id}', [RoleController::class, 'delete']);
        });
    }

    public function index()
    {
        return view('general.setting.role.index');
    }

    public function create()
    {
        $model = new Role();
        $permission = Permission::menu();
        return view('general.setting.role.form', compact('model', 'permission'));
    }

    public function edit($id)
    {
        $model = (new Role())->findDataByID($id);
        $permission = Permission::menu();
        return view('general.setting.role.form', compact('model', 'permission'));
    }

    public function view($id)
    {
        $model = (new Role())->findDataByID($id);
        $permission = Permission::menu();
        return view('general.setting.role.view', compact('model', 'permission'));
    }

    public function store(NewRoleFormRequest $request): RedirectResponse
    {
        $model = $this->workflowConfigService->store($request->validated());

        return redirect($this->pageUrl . '/' . $model->id);
    }

    public function update(UpdateRoleFormRequest $request): RedirectResponse
    {
        $model = $this->workflowConfigService->update($request->validated());

        return redirect($this->pageUrl . '/' . $model->id);
    }

    public function delete($id): JsonResponse
    {
        $this->workflowConfigService->destroy($id);

        return response()->json('', 200);
    }
}
