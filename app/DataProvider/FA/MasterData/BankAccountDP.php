<?php

namespace App\DataProvider\FA\MasterData;

use App\Models\FA\Account;
use App\Models\FA\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class BankAccountDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/fa/masterdata/bank-account', 'middleware' => 'auth'], function () {
            Route::get('all', [BankAccountDP::class, 'all']);
            Route::get('bank-accounting', [BankAccountDP::class, 'bankAccounting']);
        });
    }

    public function all(Request $request){
        $model = BankAccount::with('bank','profit_center','account', 'clearingAccount')->whereNull('deleted_at');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        if(isset($request->filter)){
            foreach ($request->filter as $key => $value) {
                if(is_array($value)){
                    $model = $model->whereIn($key, $value);
                } else {
                    $model = $model->where($key, $value);
                }
            }
        }
        
        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function bankAccounting(Request $request){
        $bank = BankAccount::query();
        if(isset($request->filter)){
            foreach ($request->filter as $key => $value) {
                $bank = $bank->where('no_rekening', $value);
            }
        }

        $bank = $bank->first();

        $model = Account::query()->whereIn('id', [$bank->asset_account, $bank->clearing]);

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }
}
