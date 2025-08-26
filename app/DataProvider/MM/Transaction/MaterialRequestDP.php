<?php

namespace App\DataProvider\MM\Transaction;

use App\Http\Controllers\Utils\ApprovalUtil;
use App\Models\General\Module;
use App\Models\MM\ItemType;
use App\Models\MM\MaterialRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Yajra\DataTables\DataTables;

class MaterialRequestDP
{
    public function route_web() {
        Route::group(['prefix' => 'dp/mm/transaction/material-request', 'middleware' => 'auth'], function () {
            Route::get('all', [MaterialRequestDP::class, 'all']);
            Route::get('add-mr', [MaterialRequestDP::class, 'addMr']);
        });
    }

    public function all(Request $request){
        $model = MaterialRequest::select(
            'mm_material_requests.id',
            'mm_material_requests.document_no',
            'mm_material_requests.document_date',
            'mm_material_requests.type',
            'mm_material_requests.description',
            'mm_material_requests.doc_status',
            'mm_material_requests.g_partner_id',
            'mm_material_requests.g_branch_id',
            'mm_material_requests.created_by',
            'mm_material_requests.g_company_id',
        )->with('partner', 'branch', 'materialRequestLine', 'company')
        ->orderBy('mm_material_requests.created_at', 'desc');

        if(auth()->user()->g_company_id != null){
            $model = $model->company();
        }

        $model = ApprovalUtil::getUserApprover(Module::getModuleID('material-request'), $model);

        if(isset($request->filter)){
            foreach ($request->filter as $key => $value) {
                if(is_array($value)){
                    $model = $model->whereIn($key, $value);
                } else {
                    $model = $model->where($key, $value);
                }
            }
        }

        $datatables = DataTables::of($model)
        ->editColumn('type', function ($model) {
            return $model->type == '0' ? 'Retail' : 'Order';
        })
        ->editColumn('document_date', function ($model) {
            return date('Y-m-d', strtotime($model->document_date));
        });

        $datatables = ApprovalUtil::approvalVisibility($datatables, Module::getModuleID('material-request'))->rawColumns(['doc_status']);

        return $datatables->make(true);
    }

    public function addMr(Request $request){
        $model = MaterialRequest::with('partner', 'branch', 'materialRequestLine')
                ->whereHas('materialRequestLine', function ($query) use ($request) {
                    if(isset($request->module) && $request->module == 'goods-issue'){
                        $query->whereRaw('qty - qty_gi > 0');
                    }else if(isset($request->module) && $request->module == 'purchase-requisition'){
                        $query->whereRaw('qty - qty_pr > 0');
                    } else{
                        $query->whereRaw('qty - qty_gi > 0 OR qty - qty_pr > 0');
                    }
                })
                ->where('doc_status', 'Completed')
                ->whereNull('deleted_at')
                ->orderBy('created_at', 'desc');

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

        $itemType = ItemType::where('type', 'GR')->first();

        $datatables = DataTables::of($model)
        ->editColumn('type', function ($model) {
            return $model->type == '0' ? 'Retail' : 'Order';
        })
        ->addColumn('item_type', function($model) use($itemType){
            return $itemType->getAttributes();
        })
        ->editColumn('document_date', function ($model) {
            return date('Y-m-d', strtotime($model->document_date));
        });
        return $datatables->make(true);
    }
}
