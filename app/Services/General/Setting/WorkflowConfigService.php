<?php

namespace App\Services\General\Setting;

use App\Models\General\Setting\Approval;
use App\Models\General\Setting\ApprovalLine;
use App\Models\General\Setting\ApprovalLineDetail;
use App\Models\General\Setting\ApprovalLineDetailMulti;
use App\Models\General\Setting\ApprovalLineParam;
use App\Models\General\Setting\ApprovalLineParamMulti;
use Illuminate\Support\Facades\DB;

class WorkflowConfigService
{
    public function store(array $request) {
        DB::beginTransaction();
        try {
            $model = Approval::create($request);

            if(isset($request['approvalLine'])){
                $approvalLine_array = [];
                foreach ($request['approvalLine'] as $key => $value) {
                    $value['g_approval_id'] = $model->id;
                    $approvalLine = ApprovalLine::create($value);
                    if(isset($request['approvalLineParam'][$key])){
                        $approvalLineParam_array = [];
                        foreach($request['approvalLineParam'][$key] as $index => $item){
                            $item['g_approval_line_id'] = $approvalLine->id;
                            $item['g_approval_id'] = $model->id;
                            $approvalLineParam = ApprovalLineParam::create($item);

                            if(isset($request['multi-param'][$key][$index])){
                                $approvalLineParamMulti_array = [];
                                for ($j=0; $j < count($request['multi-param'][$key][$index]['value']); $j++) {
                                    $element['value'] = $request['multi-param'][$key][$index]['value'][$j];
                                    $element['value_name'] = $request['multi-param'][$key][$index]['value_name'][$j];
                                    $element['g_approval_id'] = $model->id;
                                    $element['g_approval_line_id'] = $approvalLine->id;
                                    $element['g_approval_line_param_id'] = $approvalLineParam->id;
                                    $element['line_no'] = ($j+1);
                                    $approvalLineParamMulti = ApprovalLineParamMulti::create($element);

                                    $approvalLineParamMulti_array[] = $approvalLineParamMulti;
                                }
                                $approvalLineParam->multi = $approvalLineParamMulti_array;
                            }

                            $approvalLineParam_array[] = $approvalLineParam;
                        }

                        $approvalLine->param = $approvalLineParam_array;
                    }

                    if(isset($request['approvalLineDetail'][$key])){
                        $approvalLineDetail_array = [];
                        foreach($request['approvalLineDetail'][$key] as $index => $item){
                            $item['g_approval_line_id'] = $approvalLine->id;
                            $item['g_approval_id'] = $model->id;
                            $approvalLineDetail = ApprovalLineDetail::create($item);

                            if(isset($request['multi'][$key][$index])){
                                $approvalLineDetailMulti_array = [];
                                for ($j=0; $j < count($request['multi'][$key][$index]['value']); $j++) {
                                    $element['value'] = $request['multi'][$key][$index]['value'][$j];
                                    $element['value_name'] = $request['multi'][$key][$index]['value_name'][$j];
                                    $element['g_approval_id'] = $model->id;
                                    $element['g_approval_line_id'] = $approvalLine->id;
                                    $element['g_approval_line_detail_id'] = $approvalLineDetail->id;
                                    $element['line_no'] = ($j+1);
                                    $approvalLineDetailMulti = ApprovalLineDetailMulti::create($element);

                                    $approvalLineDetailMulti_array[] = $approvalLineDetailMulti;
                                }
                                $approvalLineDetail->multi = $approvalLineDetailMulti_array;
                            }

                            $approvalLineDetail_array[] = $approvalLineDetail;
                        }

                        $approvalLine->detail = $approvalLineDetail_array;
                    }

                    $approvalLine_array[] = $approvalLine;
                }
                $model->line = $approvalLine_array;
            }

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(array $request) {
        DB::beginTransaction();
        try {
            $model = (new Approval)->findDataById($request['id']);
            if (empty($model)) {
                abort(404, 'Workflow Config not found');
            }
            $model->update($request);

            if(isset($request['deleteLine'])){
                ApprovalLineDetail::whereIn('id', $request['deleteLine'])->delete();
            }

            if(isset($request['deleteParam'])){
                ApprovalLineParam::whereIn('id', $request['deleteParam'])->delete();
            }

            if (isset($request['deleteTab'])) {
                ApprovalLineDetail::whereIn('g_approval_line_id', $request['deleteTab'])->delete();

                ApprovalLineParam::whereIn('g_approval_line_id', $request['deleteTab'])->delete();

                ApprovalLine::whereIn('id', $request['deleteTab'])->delete();
            }

            if(isset($request['approvalLine'])){
                $approvalLine_array = [];
                foreach ($request['approvalLine'] as $key => $value) {
                    $value['g_approval_id'] = $model->id;
                    $approvalLine = ApprovalLine::firstOrCreate($value);
                    if(isset($request['approvalLineParam'][$key])){
                        $approvalLineParam_array = [];
                        foreach($request['approvalLineParam'][$key] as $index => $item){
                            $item['g_approval_line_id'] = $approvalLine->id;
                            $item['g_approval_id'] = $model->id;
                            $approvalLineParam = ApprovalLineParam::firstOrCreate($item);

                            ApprovalLineParamMulti::where([
                                'g_approval_id' => $model->id,
                                'g_approval_line_id' => $approvalLine->id,
                                'g_approval_line_param_id' => $approvalLineParam->id,
                            ])->delete();

                            if(isset($request['multi-param'][$key][$index])){
                                $approvalLineParamMulti_array = [];
                                for ($j=0; $j < count($request['multi-param'][$key][$index]['value']); $j++) {
                                    $element['value'] = $request['multi-param'][$key][$index]['value'][$j];
                                    $element['value_name'] = $request['multi-param'][$key][$index]['value_name'][$j];
                                    $element['g_approval_id'] = $model->id;
                                    $element['g_approval_line_id'] = $approvalLine->id;
                                    $element['g_approval_line_param_id'] = $approvalLineParam->id;
                                    $element['line_no'] = ($j+1);
                                    $approvalLineParamMulti = ApprovalLineParamMulti::create($element);

                                    $approvalLineParamMulti_array[] = $approvalLineParamMulti;
                                }
                                $approvalLineParam->multi = $approvalLineParamMulti_array;
                            }

                            $approvalLineParam_array[] = $approvalLineParam;
                        }

                        $approvalLine->param = $approvalLineParam_array;
                    }

                    if(isset($request['approvalLineDetail'][$key])){
                        $approvalLineDetail_array = [];
                        foreach($request['approvalLineDetail'][$key] as $index => $item){
                            $item['g_approval_line_id'] = $approvalLine->id;
                            $item['g_approval_id'] = $model->id;
                            $approvalLineDetail = ApprovalLineDetail::firstOrCreate($item);

                            ApprovalLineDetailMulti::where([
                                'g_approval_id' => $model->id,
                                'g_approval_line_id' => $approvalLine->id,
                                'g_approval_line_detail_id' => $approvalLineDetail->id,
                            ])->delete();

                            if(isset($request['multi'][$key][$index])){
                                $approvalLineDetailMulti_array = [];
                                for ($j=0; $j < count($request['multi'][$key][$index]['value']); $j++) {
                                    $element['value'] = $request['multi'][$key][$index]['value'][$j];
                                    $element['value_name'] = $request['multi'][$key][$index]['value_name'][$j];
                                    $element['g_approval_id'] = $model->id;
                                    $element['g_approval_line_id'] = $approvalLine->id;
                                    $element['g_approval_line_detail_id'] = $approvalLineDetail->id;
                                    $element['line_no'] = ($j+1);
                                    $approvalLineDetailMulti = ApprovalLineDetailMulti::create($element);

                                    $approvalLineDetailMulti_array[] = $approvalLineDetailMulti;
                                }
                                $approvalLineDetail->multi = $approvalLineDetailMulti_array;
                            }

                            $approvalLineDetail_array[] = $approvalLineDetail;
                        }

                        $approvalLine->detail = $approvalLineDetail_array;
                    }

                    $approvalLine_array[] = $approvalLine;
                }
                $model->line = $approvalLine_array;
            }

            DB::commit();
            return $model;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function destroy($id) {
        DB::beginTransaction();
        try {
            $model = (new Approval())->findDataByID($id);

            if (empty($model)) {
                throw new \Exception('Workflow Config not found', 404);
            }

            $model->delete();

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            response()->json(['message' => $e->getMessage()], $e->getCode() == 404 ?: 500)->send();
            exit;
        }
    }
}
