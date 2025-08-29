<?php

namespace App\Http\Controllers\General\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\General\Setting\RunningNumber\NewRunningNumberFormRequest;
use App\Http\Requests\General\Setting\RunningNumber\UpdateRunningNumberFormRequest;
use App\Models\General\RunningNumber;
use App\Services\General\Setting\RunningNumberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class RunningNumberController extends Controller
{
    public $pageUrl = 'general/setting/running-number';
    public $pageTitle = 'Running Number';
    public $leftMenuActive = 'general/setting/running-number';
    public $pageBreadcrumb = [
        'General',
        'Setting',
        ['Running Number', 'general/setting/running-number']
    ];

    public function __construct(protected RunningNumberService $runningNumberService)
    {
        parent::__construct();
    }

    public function route_web()
    {
        Route::group(['prefix' => $this->pageUrl, 'middleware' => 'auth'], function () {
            Route::get('/', [RunningNumberController::class, 'index']);
            Route::get('create', [RunningNumberController::class, 'create']);
            Route::post('create', [RunningNumberController::class, 'store']);
            Route::get('edit/{id}', [RunningNumberController::class, 'edit']);
            Route::post('edit/{id}', [RunningNumberController::class, 'update']);
            Route::get('{id}', [RunningNumberController::class, 'view']);
            Route::delete('{id}', [RunningNumberController::class, 'delete']);
        });
    }

    public function index()
    {
        return view('general.setting.running-number.index');
    }

    public function create()
    {
        $model = new RunningNumber();
        return view('general.setting.running-number.form', compact('model'));
    }

    public function edit($id)
    {
        $model = (new RunningNumber())->findDataByID($id);
        return view('general.setting.running-number.form', compact('model'));
    }

    public function view($id)
    {
        $model = (new RunningNumber())->findDataByID($id);
        return view('general.setting.running-number.view', compact('model'));
    }

    public function store(NewRunningNumberFormRequest $request): RedirectResponse
    {
        $model = $this->runningNumberService->store($request->validated());

        return redirect($this->pageUrl . '/' . $model->id);
    }

    public function update(UpdateRunningNumberFormRequest $request): RedirectResponse
    {
        $model = $this->runningNumberService->update($request->validated());

        return redirect($this->pageUrl . '/' . $model->id);
    }

    public function delete($id): JsonResponse
    {
        $this->runningNumberService->destroy($id);

        return response()->json('', 200);
    }
}
