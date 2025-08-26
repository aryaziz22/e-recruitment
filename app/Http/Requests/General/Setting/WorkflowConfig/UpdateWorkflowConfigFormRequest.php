<?php

namespace App\Http\Requests\General\Setting\WorkflowConfig;

use App\Http\Requests\BaseFormRequest;
use Illuminate\Validation\Rule;

class UpdateWorkflowConfigFormRequest extends BaseFormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => 'required',
            'g_module_id' => ['required', Rule::unique('g_approvals')->ignore($this->id)->where(function($query){
                $query->where('g_company_id', auth()->user()->g_company_id)->where('g_module_id', $this->g_module_id)
                ->whereNull('deleted_at');
            })],
            'g_company_id' => 'required',
            'approvalLine.*.id' => 'nullable',
            'approvalLine.*.name' => 'required',
            'approvalLine.*.order_no' => 'required',
            'approvalLineDetail.*.*.id' => 'nullable',
            'approvalLineDetail.*.*.column_name' => 'required',
            'approvalLineDetail.*.*.type' => 'required',
            'approvalLineDetail.*.*.value' => 'required_if:approvalLineDetail.*.*.type,value',
            'approvalLineDetail.*.*.value_name' => 'required_if:approvalLineDetail.*.*.type,value',
            'approvalLineDetail.*.*.line_no' => 'required',
            'approvalLineParam.*.*.id' => 'nullable',
            'approvalLineParam.*.*.column_name' => 'nullable',
            'approvalLineParam.*.*.type' => 'nullable',
            'approvalLineParam.*.*.value' => 'required_if:approvalLineParam.*.*.type,value',
            'approvalLineParam.*.*.value_name' => 'required_if:approvalLineParam.*.*.type,value',
            'approvalLineParam.*.*.line_no' => 'nullable',
            'multi-param.*.*.value.*' => 'required_if:approvalLineParam.*.*.type,multivalue',
            'multi-param.*.*.value_name.*' => 'required_if:approvalLineParam.*.*.type,multivalue',
            'multi.*.*.value.*' => 'required_if:approvalLineDetail.*.*.type,multivalue',
            'multi.*.*.value_name.*' => 'required_if:approvalLineDetail.*.*.type,multivalue',
            'deleteParam' => 'nullable',
            'deleteLine' => 'nullable',
            'deleteTab' => 'nullable',
        ];
    }
}
