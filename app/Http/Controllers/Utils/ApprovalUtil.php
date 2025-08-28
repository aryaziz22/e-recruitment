<?php

namespace App\Http\Controllers\Utils;

use App\Models\General\Module;
use App\Models\General\Setting\Approval;
use App\Models\General\Setting\ApprovalLog;
use App\Models\General\Setting\Approver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

class ApprovalUtil
{
    public function route_web()
    {
        Route::group(['prefix' => 'util/approval', 'middleware' => 'auth'], function () {
            Route::get('history', [ApprovalUtil::class, 'getApprovalHistory']);
            Route::get('list-approver', [ApprovalUtil::class, 'getApproverList']);
            // Route::post('sending-email', [ApprovalUtil::class, 'sendingEmail']);
            Route::get('regenerate', [ApprovalUtil::class, 'regenerateApprover']);
            // Route::post('delegate', [ApprovalUtil::class, 'delegateApprovers']);
            Route::get('check-sign/{encode}', [ApprovalUtil::class, 'checkSign']);
        });
    }

    public static function approvalVisibility($datatable, $docType = null, $id = 'id')
    {
        $datatable = $datatable
            ->rawColumns(['doc_status'])
            ->editColumn('doc_status', function ($data) use ($docType, $id) {
                $docstatus = $data->doc_status;
                if (isset($data->is_pending) && $data->is_pending == 1) $docstatus = $docstatus . ' - Pending';
                return $docstatus . '</br> <a href="#" class="rounded text-hover-warning btn btn-outline fw-bolder bg-gray-300 px-2 py-1 fs-8 text-primary doc-status-log-button" onclick="getApprovalHistory(\'' . $docType . '\', \'' . $data->{$id} . '\')">LOG</a>'
                    . ' <a href="#" class="rounded text-hover-warning btn btn-outline fw-bolder bg-gray-300 px-2 py-1 fs-8 text-primary doc-status-log-button" onclick="getApproverList(\'' . $docType . '\', \'' . $data->{$id} . '\')">Approvers</a>';
            })
            ->addColumn('editable', function ($data) {
                return ($data->doc_status == 'Draft' || $data->doc_status == 'Rejected') && ($data->created_by == auth()->user()->id || auth()->user()->can('superadmin'));
            })->addColumn('submitVisible', function ($data) {
                if (
                    isset($data->is_pending) && $data->is_pending == 1 && $data->doc_status !== 'Draft'
                    && $data->doc_status !== 'Completed' && $data->doc_status !== 'Void'
                )
                    return ($data->created_by == auth()->user()->id || auth()->user()->can('superadmin'));
                else return $data->doc_status == 'Draft' && ($data->created_by == auth()->user()->id || auth()->user()->can('superadmin'));
            })->addColumn('approveVisible', function ($data) {

                $check = ($data->doc_status == 'Submitted' || $data->doc_status == 'In Progress') && (auth()->user()->id == $data->user_id_approver ||
                    auth()->user()->can('superadmin') || auth()->user()->role->id == $data->role_id_approver);

                return $check;
            })->addColumn('rejectVisible', function ($data) {

                $check = ($data->doc_status == 'Submitted' || $data->doc_status == 'In Progress') && (auth()->user()->id == $data->user_id_approver ||
                    auth()->user()->can('superadmin') || auth()->user()->role->id == $data->role_id_approver);

                return $check;
            })->addColumn('voidVisible', function ($data) {
                $check =
                    $data->doc_status == 'Completed' && (auth()->user()->id == $data->user_id_voider ||
                        auth()->user()->can('superadmin'));

                return $check;
            });

        return $datatable;
    }

    public static function getUserApprover($doc_type, $model, $id = 'id')
    {
        $model = $model->leftJoin('g_approvers as approver', function ($q) use ($doc_type, $model, $id) {
            $q->on('approver.g_module_id', '=', DB::raw("'" . $doc_type . "'"));
            $q->on('approver.g_company_id', '=',  DB::raw($model->getModel()->getTable() . '.g_company_id'));
            $q->where('approver.doc_id', '=', DB::raw($model->getModel()->getTable() . '.' . $id));
            $q->where('approver.apv_level', '=',  DB::raw($model->getModel()->getTable() . '.apv_level + 1'));
        })->leftJoin(DB::raw('(select max(id) max_level, g_module_id, doc_id, g_company_id
                                from g_approval_logs pl where pl.doc_status = \'Completed\'
                                group by g_module_id, doc_status, doc_id, g_company_id) as voider_max'), function ($q) use ($doc_type, $model, $id) {
            $q->on('voider_max.g_module_id', '=', DB::raw("'" . $doc_type . "'"));
            $q->where('voider_max.doc_id', '=',  DB::raw($model->getModel()->getTable() . '.' . $id));
            $q->where('voider_max.g_company_id', '=',  DB::raw($model->getModel()->getTable() . '.g_company_id'));
        })->leftJoin('g_approval_logs as voider', function ($q) use ($doc_type, $model, $id) {
            $q->on('voider.id', '=', DB::raw('VOIDER_MAX.max_level'));
            $q->on('voider.g_module_id', '=', DB::raw("'" . $doc_type . "'"));
            $q->on('voider.doc_id', '=', DB::raw('VOIDER_MAX.doc_id'));
            $q->on('voider.g_company_id', '=', DB::raw('VOIDER_MAX.g_company_id'));
        })->leftJoin('g_users as buser', function ($q) use ($doc_type, $model, $id) {
            $q->on('buser.id', '=', DB::raw('approver.g_user_id'));
            $q->on('buser.g_company_id', '=', DB::raw($model->getModel()->getTable() . '.g_company_id'));
        })->selectRaw('approver.g_user_id as user_id_approver, approver.g_role_id as role_id_approver,
            coalesce(voider.g_user_id, '.$model->getModel()->getTable().'.created_by) as user_id_voider,
         approver.max_level as max_level_approval, buser.name approver_name ');
        return $model;
    }

    public function getApproverList(Request $request) : JsonResponse
    {
        $model = Approver::with(['user:id,name,g_employee_id,username, email'])
            ->with(['user.employee:id,full_name'])
            ->with(['role:id,name'])
            ->with(['module:name'])
            ->where([
                'g_module_id' => $request->doc_type,
                'doc_id' => $request->id,
            ])->orderBy('apv_level', 'asc');

        if(auth()->user()->g_company_id != null){
            $model = $model->where('g_company_id', auth()->user()->g_company_id);
        }

        $model = $model->get();

        $apvLog = DB::select('
        select a.* from g_approval_logs a
        join (select max(time) as max_time, doc_id, g_module_id from g_approval_logs a2 group by doc_id, g_module_id) b on b.max_time = a.time
            and b.doc_id = a.doc_id and b.g_module_id = a.g_module_id
            where a.doc_id = \'' . $request->id . '\' and a.g_module_id = \'' . $request->doc_type . '\'
        ')[0] ?? 0;

        $response = [];

        foreach ($model as $m) {
            $timeToApprove = false;
            if (($apvLog->doc_status == 'Submitted' || $apvLog->doc_status == 'In Progress') && $apvLog->apv_level + 1 == $m->apv_level) {
                $timeToApprove = true;
            }
            $new = [
                'no' => $m->apv_level,
                'user' => $m->user->employee->full_name ?? $m->user->name ?? '',
                'user_id' => $m->user_id,
                'doc_id' => $m->doc_id,
                'g_module_id' => $m->g_module_id,
                'module' => $m->module ? $m->module->description : '',
                'role' => isset($m->role) ? $m->role->name : '-',
                'time_to_approve' => $timeToApprove,
            ];
            $response[] = $new;
        }

        return response()->json($response);
    }

    public function getApprovalHistory(Request $request) : JsonResponse
    {
        $model = ApprovalLog::where([
            'g_module_id' => $request->doc_type,
            'doc_id' => $request->id,
        ])->orderBy('time', 'asc');

        if(auth()->user()->g_company_id != null){
            $model = $model->where('g_company_id', auth()->user()->g_company_id);
        }

        if (isset($request->note) && $request->note != '') {
            $model->where('note', $request->note);
        }


        if (isset($request->nip)) {
            $model = $model->orderBy('time', 'desc')->get();
        } else {
            $model = $model->orderBy('time', 'asc')->get();
        }

        $response = [];

        foreach ($model as $m) {
            $new = [
                'role' => isset($m->role) ? $m->role->name : '-',
                'user' => $m->user ? $m->user->name : '-',
                'time' => $m->time,
                'doc_status' => $m->doc_status,
                'note' => !empty($m->note) ? $m->note : '-',
            ];
            $response[] = $new;
        }

        return response()->json($response);
    }

    public static function saveLog($module_id, $doc_id, $apv_level, $doc_status, $note = null)
    {
        $log = ApprovalLog::create([
            'g_module_id' => $module_id,
            'doc_id' => $doc_id,
            'g_role_id' => (auth()->user()->role ? auth()->user()->role->id : null),
            'g_user_id' => auth()->user()->id,
            'apv_level' => $apv_level,
            'doc_status' => $doc_status,
            'g_company_id' => auth()->user()->g_company_id,
            'note' => $note,
            'time' => now()
        ]);
        return $log;
    }

    public static function saveLogRunWorkflow($module_id, $model, $bypass, $mode, $note = null)
    {
        $log = self::saveLog($module_id, $model->id, ($model->apv_level + ($model->doc_status == 'Void' ? 0 : 1)), $model->doc_status, $note);
        // new ApprovalLog([
        //     'module_id' => $module_id,
        //     'doc_id' => $model->id,
        //     'unit_position_id' => (auth()->user()->employee ? auth()->user()->employee->ecnLine[0]->unit_position_id : null),
        //     'user_id' => auth()->user()->id,
        //     'apv_level' => $model->apv_level + ($model->doc_status == 'Void' ? 0 : 1),
        //     'doc_status' => $model->doc_status,
        //     'company_id' => auth()->user()->company_id,
        //     'note' => $note
        // ]);

        // $log->save();

        if ($mode == 'create' || $mode == 'update') {
            $retval = array();
            $retval['message'] = '';
            $retval['success'] = true;
            return $retval;
        } else return self::runWorkflow($module_id, $model, $bypass, $mode, $log);
    }

    public static function runWorkflow($module_id, $model, $bypass, $mode, $prevlog = null)
    {
        if (!isset($prevlog)) {
            $log = ApprovalLog::where([
                'g_company_id' => auth()->user()->g_company_id,
                'apv_level' => $model->apv_level,
                'g_module_id' => $module_id,
                'doc_id' => $model->id,
            ])->first();
        } else $log = $prevlog;

        if ($mode == 'submit') {
            Approver::where([
                'g_module_id' => $module_id,
                'doc_id' => $model->id,
                'g_company_id' => auth()->user()->g_company_id,
            ])->delete();

            ApprovalUtil::createApprover($module_id, $model);
        }

        $setCurrentApv = true;
        $apv = ApprovalUtil::getUserApproverMod($module_id, $model)->first();
        if ($mode == 'approve' && (auth()->user()->can('superadmin') || $bypass || $model->apv_level >= $apv->max_level_approval))
            $setCurrentApv = false;

        $user_id = null;
        if ($mode == 'reject') $user_id = $model->created_by;
        else {
            if ($mode == 'submit') $model->apv_level = 0;
            else if ($mode == 'void') $model->apv_level = -1;
            else if ($mode == 'approve') $model->apv_level++;
            $model->save();

            $nextApvUserId = Approver::where([
                'g_module_id' => $module_id,
                'doc_id' => $model->id,
                'apv_level' => $model->apv_level + 1,
                'g_company_id' => auth()->user()->g_company_id,
            ])->first();

            if (!empty($nextApvUserId)) {
                $user_id = $nextApvUserId->g_user_id;
            }
        }

        $retval = array();
        $retval['message'] = '';
        $retval['success'] = true;
        $retval['model'] = $model;
        if ($setCurrentApv && isset($user_id)) {
            $description = $model->description;
            $module = (new Module)->findDataByID($module_id);
            if ($module->name == 'payment-request') $description = '[' . $model->type . '] ' . $model->description;

            //$module = Module::where('id', $module_id);
            $url = self::getUrlDocument($module->name, $model->id);

            //if($mode !== 'reject' && $mode != 'void') (new EmailCtrl())->sendEmailApproval($model, $user_id, $currentapv->url);

            $retval['workflow_exist'] = true;
            $retval['next_approver'] = $user_id;
            $retval['url'] = $url;
            $retval['model'] = $model;
        } else $retval['workflow_exist'] = false;

        return $retval;
    }

    public static function createApprover($module_id, $model, $id = 'id')
    {
        $approval = Approval::where('g_module_id', $module_id)->company()->first();
        if (empty($approval)) {
            response()->json(['message' => 'No workflow setting for '.$model->document_no], 500)->send();
            exit;
        }

        Approver::where([
            'g_module_id' => $module_id,
            'doc_id' => $model->{$id},
            'g_company_id' => auth()->user()->g_company_id,
        ])
        ->where('apv_level', '>', $model->apv_level ?? 0)
        ->delete();

        $workflow = $approval->line->sortByDesc('order_no');

        $acceptedIndex = null;
        foreach ($workflow as $i => $wf) {
            if ($wf->param->first()) {
                $isMatch = false;
                foreach ($wf->param as $j => $param) {
                    $column = strtolower($param->column_name);
                    if($param->type == 'value'){
                        if($model->{$column} == $param->value){
                            $isMatch = true;
                        } else {
                            $isMatch = false;
                            break;
                        }
                    }

                    if($param->type == 'multivalue'){
                        $multi = $param->multi->pluck('value')->toArray();
                        if (in_array($model->{$column}, $multi)) {
                            $isMatch = true;
                        } else {
                            $isMatch = false;
                            break;
                        }
                    }
                }
                if ($isMatch) {
                    $acceptedIndex = $i;
                    break;
                }
            } else {
                $acceptedIndex = $i;
                break;
            }
        }

        if($acceptedIndex === null){
            response()->json(['message' => 'No workflow setting for '.$model->document_no], 500)->send();
            exit;
        }

        $listApprover = $workflow[$acceptedIndex]->detail;
        $maxLevel = $workflow[$acceptedIndex]->detail->count();

        foreach ($listApprover as $i => $line)
        {
            $approver = array();
            $approver['g_module_id'] = $module_id;
            $approver['doc_id'] = $model->{$id};
            $approver['apv_level'] = $i + 1;
            $approver['max_level'] = $maxLevel;
            $approver['g_company_id'] = auth()->user()->g_company_id;

            if($approver['apv_level'] <= $model->apv_level) continue;

            switch ($line->column_name)
            {
                case 'user':
                    if($line->type == 'multivalue'){
                        foreach($line->multi as $j => $multi){
                            $approver['g_user_id'] = $multi->value;
                            Approver::create($approver);
                        }
                        break;
                    }
                    $approver['g_user_id'] = $line->value;
                    $approver = Approver::create($approver);
                    break;
                case 'role':
                    if($line->type == 'multivalue'){
                        foreach($line->multi as $j => $multi){
                            $approver['g_role_id'] = $multi->value;
                            Approver::create($approver);
                        }
                        break;
                    }
                    $approver['g_role_id'] = $line->value;
                    $approver = Approver::create($approver);
                    break;

            }

            if($approver->apv_level == 1){
                // (new EmailCtrl())->sendEmailApproval($model, $approver->user_id, self::getUrlDocument($module_id, $approver->doc_id), null, $approver_external);
            }
        }
    }

    public static function createDocument($model, $module, $note = null)
    {
        if(auth()->user()->g_company_id == null){
            throw new \Exception("Sorry, you're not allowed to perform this action", 500);
        }

        $model->apv_level = null;
        $model->doc_status = 'Draft';
        $model->updated_by = auth()->user()->id;
        $model->save();

        return self::saveLogRunWorkflow($module, $model, false, 'create', $note);
    }

    public static function submitDocument($model, $module, $note = null)
    {
        if(auth()->user()->g_company_id == null){
            response()->json(['message' => "Sorry, you're not allowed to perform this action"], 500)->send();
            exit;
        }

        $model->apv_level = -1; //dibuat minus dulu soalnya ketika savelog, apv_level + 1. submit harusnya = 0
        $model->doc_status = 'Submitted';
        $model->updated_by = auth()->user()->id;
        $model->save();

        return self::saveLogRunWorkflow($module, $model, false, 'submit', $note);
    }

    public static function approveDocument($model, $module, $note, $bypass, $id = 'id', $rejectadmin = false)
    {
        if(auth()->user()->g_company_id == null){
            response()->json(['message' => "Sorry, you're not allowed to perform this action"], 500)->send();
            exit;
        }

        $resapv = ApprovalUtil::allowedApprove($model, $module, $bypass, $rejectadmin);
        if ($resapv) {
            $apv = ApprovalUtil::getUserApproverMod($module, $model)->first();
            if (!auth()->user()->can('superadmin') && $model->apv_level + 1 < $apv->max_level_approval && !$bypass) {
                $model->doc_status = 'In Progress';
            } else {
                $model->doc_status = 'Completed';
            }
            $model->save();

            return self::saveLogRunWorkflow($module, $model, $bypass, 'approve', $note);
        }
    }

    public static function rejectDocument($model, $module, $note, $bypass, $id = 'id', $rejectadmin = false)
    {
        if(auth()->user()->g_company_id == null){
            response()->json(['message' => "Sorry, you're not allowed to perform this action"], 500)->send();
            exit;
        }

        $resapv = ApprovalUtil::allowedApprove($model, $module, $bypass, $rejectadmin);
        if ($resapv) {
            $model->apv_level = 0;
            $model->doc_status = 'Rejected';
            $model->save();

            return self::saveLogRunWorkflow($module, $model, $bypass, 'reject', $note);
        }
    }

    public static function voidDocument($model, $module, $note, $bypass = false, $id = 'id')
    {
        if(auth()->user()->g_company_id == null){
            response()->json(['message' => "Sorry, you're not allowed to perform this action"], 500)->send();
            exit;
        }

        if (ApprovalUtil::allowedVoid($model, $module)) {
            $model->doc_status = 'Void';
            $model->save();

            return self::saveLogRunWorkflow($module, $model, $bypass, 'void', $note);
        }
    }

    public static function allowedApprove($model, $module, $bypass, $rejectadmin = false)
    {
        $apv = ApprovalUtil::getUserApproverMod($module, $model)->first();
        if ((!$bypass && !auth()->user()->can('superadmin') && auth()->user()->id != $apv->user_id_approver && auth()->user()->role->id != $apv->role_id_approver) ||
            ($rejectadmin && auth()->user()->can('superadmin') && auth()->user()->id != $apv->user_id_approver && auth()->user()->role->id != $apv->role_id_approver)
        ) {
            throw new \Exception("Sorry, you're not allowed to perform this action");
            // $res['allowed'] = false;
            // $res['message'] = "Sorry, you're not allowed to perform this action";
            // return $res;
        }

        return true;
    }

    public static function allowedVoid($model, $module)
    {
        $apv = ApprovalUtil::getUserApproverMod($module, $model, 'id', 1)->first();
        if (!auth()->user()->can('superadmin') && auth()->user()->id != $apv->user_id_voider){
            throw new \Exception("Sorry, you're not allowed to void this document");
        }
        else return true;
    }

    public static function getUserApproverMod($doc_type, $model, $id = 'id', $void = 0)
    {
        $user_id_create = $model->user_id_create ?? ($model->created_by ?? 0);

        $apv = Approver::where(['g_approvers.g_module_id' => $doc_type,
                                'g_approvers.doc_id' => $model->id,
                                'g_approvers.g_company_id' => auth()->user()->g_company_id,
                                'g_approvers.apv_level' => $model->apv_level+($model->doc_status == 'Completed' && $void == 1 ? 0 : 1)])
                        ->leftJoin(DB::raw('(select max(id) max_level, g_module_id, doc_id, g_company_id
                                from g_approval_logs pl where pl.doc_status = \'Completed\'
                                group by g_module_id, doc_status, doc_id, g_company_id) as voider_max'),
                            function ($q) use ($doc_type, $model, $id) {
                                $q->on('voider_max.g_module_id', '=', 'g_approvers.g_module_id');
                                $q->on('voider_max.g_company_id', '=', 'g_approvers.g_company_id');
                                $q->where('voider_max.doc_id', '=',  $model->id);
                        })->leftJoin('g_approval_logs as voider', function ($q) use ($doc_type, $model, $id) {
                            $q->on('voider.id', '=', DB::raw('VOIDER_MAX.max_level'));
                            $q->on('voider.g_company_id', '=', DB::raw('VOIDER_MAX.g_company_id'));
                        })->leftJoin('g_users as buser', function ($q) use ($doc_type, $model, $id) {
                            $q->on('buser.id', '=', DB::raw('g_approvers.g_user_id'));
                            $q->on('buser.g_company_id', '=', DB::raw('g_approvers.g_company_id'));
                        })->selectRaw("g_approvers.g_user_id as user_id_approver, g_approvers.g_role_id as role_id_approver,
                            coalesce(voider.g_user_id, '".$user_id_create."') as user_id_voider,
                            g_approvers.max_level as max_level_approval, buser.name approver_name ");
        return $apv;
    }

    public static function getUrlDocument($type, $id)
    {
        switch ($type) {
            case "material-request":
                return '/mm/material-request/' . $id;
            case "purchase-inquiry":
                return '/pur/purchase-inquiry/' . $id;
            case "outline-agreement":
                return '/pur/outline-agreement/' . $id;
            case "clearing-document":
                return '/acc/clearing-document/' . $id;
            case "purchase-requisition":
                return '/pur/purchase-requisition/' . $id;
            case "purchase-order":
                return '/pur/purchase-order/' . $id;
            case "purchase-order-return":
                return '/inv/purchase_order_retur/' . $id;
            case "goods-receipt":
                return '/inv/goods-receipt/' . $id;
            case "goods-issue":
                return '/inv/goods-issue/' . $id;
            case "goods-issue-dispose":
                return '/inv/goods-issue-dispose/' . $id;
            case "service-acceptance":
                return '/inv/service-acceptance/' . $id;
            case "material-return":
                return '/inv/material-return/' . $id;
            case "inventory-movement":
                return '/inv/inventory-movement/' . $id;
            case "stock-opname":
                return '/inv/stock-opname/' . $id;
            case "pranota":
                return '/inv/pranota/' . $id;
            case "billing":
                return '/acc/billing/' . $id;
            case "general-ledger":
                return '/acc/general-ledger/' . $id;
            case "incoming-dp":
                return '/acc/incoming-dp/' . $id;
            case "incoming-payment":
                return '/acc/incoming-payment/' . $id;
            case "payment":
                return '/acc/payment/' . $id;
            case "payment-request":
                return '/acc/payment-request/' . $id;
            case "petty-cash":
                return '/acc/petty-cash/' . $id;
            case "rkap":
                return '/acc/rkap/' . $id;
            case "budget-management":
                return '/acc/setting/budget-management/' . $id;
            case "asset-disposal":
                return '/ass/asset-disposal/' . $id;
            case "asset-relocation":
                return '/ass/asset-relocation/' . $id;
            case "asset-settlement":
                return '/ass/asset-settlement/' . $id;
            case "absent-form-ss":
                return '/hr/absent-form-ss/' . $id;
            case "change-shift":
                return '/hr/change-shift/' . $id;
            case "change-shift-all":
                return '/hr/setting/change-shift-all/' . $id;
            case "salary-form":
                return '/hr/salary-form/' . $id;
            case "ecn-form":
                return '/hr/ecn-form/' . $id;
            case "overtime-submission":
                return '/hr/overtime-submission/' . $id;
            case "overtime-report":
                return '/hr/overtime-report/' . $id;
            case "inventory":
                return '/inv/md/inventory/' . $id;
            case "wbs-milestone":
                return '/ps/wbs?reqProjectId=' . $id;
            case "ess-cico-correction":
                return '/hr/ess-cico-correction/' . $id;

            default:
                return null;
        }
    }
}
