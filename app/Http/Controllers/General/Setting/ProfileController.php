<?php

namespace App\Http\Controllers\General\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\General\Setting\Profile\CreateUpdateProfile;
use App\Models\General\Profile;
use App\Services\General\Setting\ProfileService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;

class ProfileController extends Controller
{
    
    public $pageUrl = 'general/setting/profile';
    public $pageTitle = 'Profile';
    public $leftMenuActive = 'general/setting/profile';
    public $pageBreadcrumb = [
        ['Profile', 'general/setting/profile']
    ];

    public function __construct(protected ProfileService $profile_service)
    {
        parent::__construct();
    }

    public function route_web()
    {
        Route::group(['prefix' => $this->pageUrl, 'middleware' => 'auth'], function () {
            Route::get('/', [ProfileController::class, 'index']);
            Route::post('/', [ProfileController::class, 'store'])->name('createProfile');
        });
        
    }
    
    public function index()
    {
        $model = (new Profile())->where('g_users_id', auth()->user()->id)->first();
        if(!isset($model)){
            $model = new Profile();
        }
        
        return view('general.setting.profile.index', compact('model'));
    }
    

    public function store(CreateUpdateProfile $request): RedirectResponse
    {
        $data = $request->validated();

        $model = $this->profile_service->store($data);

        return redirect($this->pageUrl);
    }
}
