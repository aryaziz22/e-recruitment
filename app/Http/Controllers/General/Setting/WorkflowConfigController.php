<?php

namespace App\Http\Controllers\General\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\General\Setting\WorkflowConfig\NewWorkflowConfigFormRequest;
use App\Http\Requests\General\Setting\WorkflowConfig\UpdateWorkflowConfigFormRequest;
use App\Models\General\Setting\Approval;
use App\Services\General\Setting\WorkflowConfigService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class WorkflowConfigController extends Controller
{
    public $pageUrl = 'general/setting/workflow-config';
    public $pageTitle = 'Workflow Config';
    public $leftMenuActive = 'general/setting/workflow-config';
    public $pageBreadcrumb = [
        'General',
        'Setting',
        ['Workflow Config', 'general/setting/workflow-config']
    ];

    public function __construct(protected WorkflowConfigService $workflowConfigService)
    {
        parent::__construct();
    }

    public function route_web()
    {
        Route::group(['prefix' => $this->pageUrl, 'middleware' => 'auth'], function () {
            Route::get('/', [WorkflowConfigController::class, 'index']);
            Route::get('create', [WorkflowConfigController::class, 'create']);
            Route::post('create', [WorkflowConfigController::class, 'store']);
            Route::get('edit/{id}', [WorkflowConfigController::class, 'edit']);
            Route::post('edit/{id}', [WorkflowConfigController::class, 'update']);
            Route::get('{id}', [WorkflowConfigController::class, 'view']);
            Route::delete('{id}', [WorkflowConfigController::class, 'delete']);
        });
    }

    public function index()
    {
        return view('general.setting.workflow-config.index');
    }

    public function create()
    {
        $model = new Approval();
        return view('general.setting.workflow-config.form', compact('model'));
    }

    public function edit($id)
    {
        $model = (new Approval())->findDataByID($id);
        return view('general.setting.workflow-config.form', compact('model'));
    }

    public function view($id)
    {
        $model = (new Approval())->findDataByID($id);
        return view('general.setting.workflow-config.view', compact('model'));
    }

    public function store(NewWorkflowConfigFormRequest $request): RedirectResponse
    {
        $model = $this->workflowConfigService->store($request->validated());

        return redirect($this->pageUrl . '/' . $model->id);
    }

    public function update(UpdateWorkflowConfigFormRequest $request): RedirectResponse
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
