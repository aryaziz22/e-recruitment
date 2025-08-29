<?php

namespace App\Http\Controllers\General\Md;

use App\Http\Controllers\Controller;
use App\Http\Requests\General\Md\Module\NewModuleFormRequest;
use App\Http\Requests\General\Md\Module\UpdateModuleFormRequest;
use App\Models\General\Module;
use App\Services\General\Md\ModuleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class ModuleController extends Controller
{
    public $pageUrl = 'general/md/module';
    public $pageTitle = 'Module';
    public $leftMenuActive = 'general/md/module';
    public $pageBreadcrumb = [
        'General',
        'Master Data',
        ['Module', 'general/md/module']
    ];

    public function __construct(protected ModuleService $moduleService)
    {
        parent::__construct();
    }

    public function route_web() {
        Route::group(['prefix' => $this->pageUrl, 'middleware' => 'auth'], function () {
            Route::get('/', [ModuleController::class, 'index']);
            Route::get('create', [ModuleController::class, 'create']);
            Route::post('create', [ModuleController::class, 'store']);
            Route::get('edit/{id}', [ModuleController::class, 'edit']);
            Route::post('edit/{id}', [ModuleController::class, 'update']);
            Route::get('{id}', [ModuleController::class, 'view']);
            Route::delete('{id}', [ModuleController::class, 'delete']);
        });
    }

    public function index()
    {
        return view('general.md.module.index');
    }

    public function create()
    {
        $model = new Module();
        return view('general.md.module.form', compact('model'));
    }

    public function edit($id)
    {
        $model = (new Module())->findDataByID($id);
        return view('general.md.module.form', compact('model'));
    }

    public function view($id)
    {

        $model = (new Module())->findDataByID($id);
        return view('general.md.module.view', compact('model'));
    }

    public function store(NewModuleFormRequest $request): RedirectResponse
    {
        $model = $this->moduleService->store($request->validated());

        return redirect($this->pageUrl . '/' . $model->id);
    }

    public function update(UpdateModuleFormRequest $request): RedirectResponse
    {
        $model = $this->moduleService->update($request->validated());

        return redirect($this->pageUrl . '/' . $model->id);
    }

    public function delete($id): JsonResponse
    {
        $this->moduleService->destroy($id);

        return response()->json('', 200);
    }
}
