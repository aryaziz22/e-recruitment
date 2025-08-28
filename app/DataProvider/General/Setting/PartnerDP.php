<?php

namespace App\DataProvider\General\Setting;

use App\Models\General\Partner;
use App\Models\General\PartnerBankLine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use DB;
use Yajra\DataTables\DataTables;

class PartnerDP
{
    public function route_web()
    {
        Route::group(['prefix' => 'dp/general/setting/partner', 'middleware' => 'auth'], function () {
            Route::get('all', [PartnerDP::class, 'all']);
            Route::get('is-customer', [PartnerDP::class, 'isCustomer']);
            Route::get('is-vendor', [PartnerDP::class, 'isVendor']);
            Route::get('vendor-bank', [PartnerDP::class, 'vendorBank']);
        });
    }

    public function all(Request $request)
    {
        $model = Partner::with('partnerType')->whereNull('deleted_at');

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
        $datatables
            ->editColumn('is_vendor', function ($model) {
                return $model->is_vendor ? 'Yes' : 'No';
            })
            ->editColumn('is_customer', function ($model) {
                return $model->is_customer ? 'Yes' : 'No';
            });
        return $datatables->make(true);
    }

    public function isCustomer(Request $request)
    {
        $model = Partner::where('is_customer', 1)->whereNull('deleted_at');

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function isVendor(Request $request)
    {
        $model = Partner::where('is_vendor', 1)->whereNull('deleted_at');

        $datatables = DataTables::of($model);
        return $datatables->make(true);
    }

    public function vendorBank(Request $request) {
        $data_filter = '';
        if ($request->filter) {
            foreach ($request->filter as $f => $filter) {
                if (empty($filter)) {
                    $data_filter = '';
                } else {
                    $data_filter = $filter;
                }
            }
        }
        $model = PartnerBankLine::with('Bank')->where([
                'g_partner_id' => $data_filter,
            ]);

        $datatables = DataTables::of($model)
            ->filterColumn('bank.name', function($query, $keyword) {
                $query->whereHas('bank', function ($q) use ($keyword) {
                    $q->where('name', 'ilike', "%{$keyword}%");
                });
            });
        return $datatables->make(true);
    }
}
